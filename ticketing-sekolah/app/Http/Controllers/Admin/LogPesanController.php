<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogPesanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $channelFilter = $request->input('channel');

        $query = MessageLog::with(['ticket.department'])
            ->where('direction', 'inbound')
            ->when(!$user->isSuperAdmin() && $user->department, function ($q) use ($user) {
                $deptCode = $user->department->code;
                $q->where(function ($sub) use ($deptCode, $user) {
                    $sub->where('detected_department', $deptCode)
                        ->orWhereHas('ticket', fn ($tq) => $tq->where('department_id', $user->department_id));
                });
            })
            ->when($channelFilter, fn ($q) => $q->where('channel', $channelFilter))
            ->orderByDesc('created_at');

        $logs = $query->get();

        $totalLogs = $logs->count();
        $inboundLogs = $logs->where('direction', 'inbound');
        $geminiCount = $inboundLogs->where('ai_provider', 'gemini')->count();
        $fallbackCount = $inboundLogs->where('ai_provider', 'hybrid_fallback')->count();
        $avgResponseMs = $inboundLogs->whereNotNull('response_time_ms')->avg('response_time_ms');
        $avgResponseMs = $avgResponseMs ? (int) round($avgResponseMs) : 0;

        return view('admin.log_pesan.index', compact(
            'logs',
            'totalLogs',
            'geminiCount',
            'fallbackCount',
            'avgResponseMs',
            'channelFilter'
        ));
    }
}
