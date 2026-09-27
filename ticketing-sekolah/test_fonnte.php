<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$res = \Illuminate\Support\Facades\Http::withHeaders([
    'Authorization' => env('FONNTE_TOKEN')
])->post('https://api.fonnte.com/send', [
    'target' => '081258332245',
    'message' => 'Test send from laravel'
]);

echo $res->body();
