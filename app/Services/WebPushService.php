<?php

namespace App\Services;

use App\Console\Commands\GenerateVapidKeysCommand;
use App\Models\PushSubscription;
use App\Models\User;
use Base64Url\Base64Url;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Jose\Component\Core\JWK;
use Minishlink\WebPush\ContentEncoding;
use Minishlink\WebPush\Encryption;
use Minishlink\WebPush\VAPID;
use RuntimeException;
use Throwable;

class WebPushService
{
    public function isConfigured(): bool
    {
        return filled(config('webpush.vapid.public_key'))
            && filled(config('webpush.vapid.private_key'));
    }

    public function publicKey(): ?string
    {
        $key = config('webpush.vapid.public_key');

        return is_string($key) && $key !== '' ? $key : null;
    }

    /**
     * Send a Web Push payload to all registered subscriptions for the given user.
     *
     * @return array{sent: int, failed: int, expired: int}
     */
    public function sendToUser(User $user, array $payload): array
    {
        $stats = ['sent' => 0, 'failed' => 0, 'expired' => 0];

        if (! $this->isConfigured()) {
            Log::warning('Web push skipped: VAPID keys are not configured.');

            return $stats;
        }

        $subscriptions = $user->pushSubscriptions()->get();

        if ($subscriptions->isEmpty()) {
            return $stats;
        }

        $encodedPayload = json_encode($payload, JSON_THROW_ON_ERROR);
        $vapid = VAPID::validate([
            'subject' => (string) config('webpush.vapid.subject', 'mailto:admin@voxpress.test'),
            'publicKey' => (string) config('webpush.vapid.public_key'),
            'privateKey' => (string) config('webpush.vapid.private_key'),
        ]);

        foreach ($subscriptions as $record) {
            try {
                $status = $this->deliver($record, $encodedPayload, $vapid);

                if ($status >= 200 && $status < 300) {
                    $stats['sent']++;

                    continue;
                }

                if ($status === 404 || $status === 410) {
                    $stats['expired']++;
                    $record->delete();

                    continue;
                }

                $stats['failed']++;
                Log::warning('Web push delivery rejected by push service.', [
                    'user_id' => $user->id,
                    'status' => $status,
                    'endpoint' => $record->endpoint,
                ]);
            } catch (Throwable $e) {
                $stats['failed']++;
                Log::warning('Web push delivery failed.', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $stats;
    }

    /**
     * @param  array{subject: string, publicKey: string, privateKey: string}  $vapid
     */
    private function deliver(PushSubscription $record, string $encodedPayload, array $vapid): int
    {
        $encoding = $record->content_encoding === 'aesgcm'
            ? ContentEncoding::aesgcm
            : ContentEncoding::aes128gcm;

        $padded = Encryption::padPayload($encodedPayload, Encryption::MAX_COMPATIBILITY_PAYLOAD_LENGTH, $encoding);
        $localJwk = $this->generateLocalP256Jwk();
        $salt = random_bytes(16);

        $encrypted = Encryption::deterministicEncrypt(
            $padded,
            $record->public_key,
            $record->auth_token,
            $encoding,
            [$localJwk],
            $salt
        );

        $contentHeader = Encryption::getContentCodingHeader(
            $encrypted['salt'],
            $encrypted['localPublicKey'],
            $encoding
        );
        $body = $contentHeader . $encrypted['cipherText'];

        $parsed = parse_url($record->endpoint);
        $audience = ($parsed['scheme'] ?? 'https') . '://' . ($parsed['host'] ?? '');
        if (isset($parsed['port'])) {
            $audience .= ':' . $parsed['port'];
        }

        $headers = VAPID::getVapidHeaders(
            $audience,
            $vapid['subject'],
            $vapid['publicKey'],
            $vapid['privateKey'],
            $encoding
        );

        $headers['TTL'] = '3600';
        $headers['Urgency'] = 'normal';
        $headers['Content-Encoding'] = $encoding->value;
        $headers['Content-Type'] = 'application/octet-stream';

        if ($encoding === ContentEncoding::aesgcm) {
            $headers['Encryption'] = 'salt=' . Base64Url::encode($encrypted['salt']);
            $dhHeader = 'dh=' . Base64Url::encode($encrypted['localPublicKey']);
            $headers['Crypto-Key'] = isset($headers['Crypto-Key'])
                ? $dhHeader . ';' . $headers['Crypto-Key']
                : $dhHeader;
        }

        $response = Http::timeout(10)
            ->withHeaders($headers)
            ->withBody($body, 'application/octet-stream')
            ->post($record->endpoint);

        return $response->status();
    }

    private function generateLocalP256Jwk(): JWK
    {
        $options = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];

        $configPath = GenerateVapidKeysCommand::findOpenSslConfig();
        if ($configPath !== null) {
            $options['config'] = $configPath;
        }

        $resource = openssl_pkey_new($options);
        if ($resource === false) {
            throw new RuntimeException('Unable to generate local EC P-256 key.');
        }

        $details = openssl_pkey_get_details($resource);
        if ($details === false || ! isset($details['ec']['x'], $details['ec']['y'], $details['ec']['d'])) {
            throw new RuntimeException('Unable to read local EC P-256 key details.');
        }

        return new JWK([
            'kty' => 'EC',
            'crv' => 'P-256',
            'x' => Base64Url::encode(str_pad((string) $details['ec']['x'], 32, "\0", STR_PAD_LEFT)),
            'y' => Base64Url::encode(str_pad((string) $details['ec']['y'], 32, "\0", STR_PAD_LEFT)),
            'd' => Base64Url::encode(str_pad((string) $details['ec']['d'], 32, "\0", STR_PAD_LEFT)),
        ]);
    }
}
