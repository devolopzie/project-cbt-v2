<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class LogPesanController extends Controller
{
    public function index()
    {
        // Fetch tickets with user data
        $tickets = Ticket::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.log_pesan.index', compact('tickets'));
    }
}
