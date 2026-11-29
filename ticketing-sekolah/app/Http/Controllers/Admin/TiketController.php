<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $departmentFilter = $user->isSuperAdmin() ? $request->input('department_id') : null;
        $statusFilter = $request->input('status');

        $tickets = Ticket::forAdmin($user)
            ->with([
                'user',
                'department',
                'category',
                'sarprasDetail.location.parent',
                'lostFoundDetail',
                'kesiswaanDetail',
                'attachments',
            ])
            ->when($departmentFilter, fn ($q) => $q->where('department_id', $departmentFilter))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('created_at')
            ->get();

        $departments = Department::where('is_active', true)->orderBy('id')->get();

        return view('admin.tiket.index', compact('tickets', 'departments', 'departmentFilter', 'statusFilter'));
    }
}
