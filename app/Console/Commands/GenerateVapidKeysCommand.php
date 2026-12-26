<?php

namespace App\Console\Commands;

use Base64Url\Base64Url;
use Illuminate\Console\Command;
use RuntimeException;

class GenerateVapidKeysCommand extends Command
{
    protected $signature = 'webpush:vapid {--show : Display the keys instead of writing them to .env}';

    protected $description = 'Generate VAPID keys for Web Push notifications';

    public function handle(): int
    {
        $keys = $this->generateVapidKeys();

        if ($this->option('show')) {
            $this->line("VAPID_PUBLIC_KEY={$keys['publicKey']}");
            $this->line("VAPID_PRIVATE_KEY={$keys['privateKey']}");

            return self::SUCCESS;
        }

        $envPath = base_path('.env');

        if (! is_file($envPath)) {
            $this->error('.env file not found.');

            return self::FAILURE;
        }

        $env = file_get_contents($envPath);

        if ($env === false) {
            $this->error('Unable to read .env file.');

            return self::FAILURE;
        }

        $env = $this->setEnvValue($env, 'VAPID_SUBJECT', (string) config('webpush.vapid.subject', 'mailto:admin@voxpress.test'));
        $env = $this->setEnvValue($env, 'VAPID_PUBLIC_KEY', $keys['publicKey']);
        $env = $this->setEnvValue($env, 'VAPID_PRIVATE_KEY', $keys['privateKey']);

        file_put_contents($envPath, $env);

        $this->info('VAPID keys generated and saved to .env.');

        return self::SUCCESS;
    }

    /**
     * @return array{publicKey: string, privateKey: string}
     */
    private function generateVapidKeys(): array
    {
        $options = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];

        $configPath = self::findOpenSslConfig();
        if ($configPath !== null) {
            $options['config'] = $configPath;
        }

        $resource = openssl_pkey_new($options);

        if ($resource === false) {
            throw new RuntimeException('Unable to generate EC P-256 VAPID keypair via OpenSSL.');
        }

        $details = openssl_pkey_get_details($resource);

        if ($details === false || ! isset($details['ec']['x'], $details['ec']['y'], $details['ec']['d'])) {
            throw new RuntimeException('Unable to extract EC P-256 key details.');
        }

        $x = str_pad((string) $details['ec']['x'], 32, "\0", STR_PAD_LEFT);
        $y = str_pad((string) $details['ec']['y'], 32, "\0", STR_PAD_LEFT);
        $d = str_pad((string) $details['ec']['d'], 32, "\0", STR_PAD_LEFT);

        return [
            'publicKey' => Base64Url::encode("\x04" . $x . $y),
            'privateKey' => Base64Url::encode($d),
        ];
    }

    public static function findOpenSslConfig(): ?string
    {
        $envConfig = getenv('OPENSSL_CONF');
        if (is_string($envConfig) && $envConfig !== '' && is_file($envConfig)) {
            return $envConfig;
        }

        $candidates = [
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'openssl.cnf',
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function setEnvValue(string $env, string $key, string $value): string
    {
        $pattern = "/^{$key}=.*$/m";
        $replacement = "{$key}=\"{$value}\"";

        if (preg_match($pattern, $env) === 1) {
            return (string) preg_replace($pattern, $replacement, $env);
        }

        $env = rtrim($env) . PHP_EOL;

        return $env . $replacement . PHP_EOL;
    }
}
