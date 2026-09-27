<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Schema::disableForeignKeyConstraints();
DB::table('ticket_histories')->truncate();
DB::table('tickets')->truncate();
DB::table('users')->where('role', 'guru')->delete();
DB::table('wargas')->truncate();
Schema::enableForeignKeyConstraints();

echo "Dummy data wiped cleanly.";
