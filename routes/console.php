<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('voxpress:status', function () {
    $this->info('VoxPress Studio is configured and ready.');
});
