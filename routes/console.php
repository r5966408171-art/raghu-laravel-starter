<?php

use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('app:about', function () {
    $this->comment('Raghu Laravel Starter is ready.');
})->purpose('Display application information');
