<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('studio:status', function () {
    $this->info('Studio is configured and ready.');
});
