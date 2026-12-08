<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuotationStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Partner;
use App\Models\Project;
use App\Models\QuotationRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $canQuotations = $user->can('quotations.manage');
        $canMessages = $user->can('messages.manage');

        $stats = [
            'services' => Service::count(),
            'services_published' => Service::where('status', 'published')->count(),
            'projects' => Project::count(),
            'projects_published' => Project::where('status', 'published')->count(),
            'clients' => Client::where('is_published', true)->count(),
            'partners' => Partner::where('is_published', true)->count(),
            'placeholders' => Media::where('is_placeholder', true)->count(),
        ];

        if ($canMessages) {
            $stats['messages'] = ContactMessage::count();
            $stats['messages_unread'] = ContactMessage::whereNull('read_at')->count();
        }

        $byStatus = collect();
        if ($canQuotations) {
            $stats['quotations'] = QuotationRequest::count();
            $stats['quotations_new'] = QuotationRequest::where('status', QuotationStatus::Received)->count();
            $stats['quotations_open'] = QuotationRequest::whereIn('status', collect(QuotationStatus::cases())->filter->isOpen()->map->value)->count();
            $counts = QuotationRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
            $byStatus = collect(QuotationStatus::cases())->map(fn (QuotationStatus $s) => [
                'status' => $s, 'total' => (int) ($counts[$s->value] ?? 0),
            ]);
        }

        $months = $this->monthlySeries($canQuotations, $canMessages);

        return view('admin.dashboard', [
            'stats' => $stats,
            'canQuotations' => $canQuotations,
            'canMessages' => $canMessages,
            'months' => $months,
            'monthMax' => max(1, $months->max(fn ($m) => max($m['quotations'], $m['messages']))),
            'byStatus' => $byStatus,
            'statusTotal' => max(1, $byStatus->sum('total')),
            'recentQuotations' => $canQuotations ? QuotationRequest::with('service:id,title')->latest()->limit(6)->get() : collect(),
            'recentMessages' => $canMessages ? ContactMessage::latest()->limit(5)->get() : collect(),
            'activity' => $user->can('activity.view') ? ActivityLog::with('user:id,name')->latest('id')->limit(10)->get() : collect(),
        ]);
    }

    /** Pedidos de proposta e mensagens recebidos em cada um dos últimos 6 meses. */
    private function monthlySeries(bool $quotations, bool $messages): Collection
    {
        $start = Carbon::now()->startOfMonth()->subMonths(5);
        $count = function (string $model) use ($start) {
            return $model::where('created_at', '>=', $start)->get(['created_at'])
                ->countBy(fn ($row) => $row->created_at->format('Y-m'));
        };
        $q = $quotations ? $count(QuotationRequest::class) : collect();
        $m = $messages ? $count(ContactMessage::class) : collect();

        return collect(range(0, 5))->map(function ($i) use ($start, $q, $m) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');

            return [
                'label' => ucfirst($month->translatedFormat('M')),
                'full' => ucfirst($month->translatedFormat('F Y')),
                'quotations' => (int) ($q[$key] ?? 0),
                'messages' => (int) ($m[$key] ?? 0),
            ];
        });
    }
}
