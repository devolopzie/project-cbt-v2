<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$req = new \Illuminate\Http\Request(); 
$req->merge(['ticket_id' => '99']); 
$controller = app('App\Http\Controllers\Api\TicketWebhookController');
$res = $controller->complete($req);
echo $res->getContent();
