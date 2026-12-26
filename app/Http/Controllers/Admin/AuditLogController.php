<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $actionFilter = trim((string) $request->query('action', ''));

        $logs = OrderLog::query()
            ->with(['order:id,ticket_code', 'actor:id,name'])
            ->when($actionFilter !== '', fn ($q) => $q->where('action', $actionFilter))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        $actions = OrderLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.logs.index', compact('logs', 'actions', 'actionFilter'));
    }
}
