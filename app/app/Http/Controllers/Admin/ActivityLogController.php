<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'utilizador' => ['nullable', 'integer'],
            'accao' => ['nullable', 'string', 'max:30'],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date'],
        ]);

        $logs = ActivityLog::with('user:id,name')
            ->when($filters['utilizador'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filters['accao'] ?? null, fn ($q, $a) => $q->where('action', $a))
            ->when($filters['de'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($filters['ate'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest('id')
            ->paginate(40)
            ->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->pluck('name', 'id'),
            'actions' => ActivityLog::query()->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
