<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:project', function () {
    $this->comment('Idea Board is ready for development.');
})->purpose('Display a short project message');
