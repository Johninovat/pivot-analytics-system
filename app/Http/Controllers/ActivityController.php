<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        $query = ActivityLog::query()->latest();

        $query->when(request('action'), fn ($q, $v) => $q->where('action', $v))
            ->when(request('date_from'), fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when(request('date_to'), fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when(request('search'), fn ($q, $v) => $q->where(function ($sub) use ($v) {
                $sub->where('description', 'like', "%{$v}%")
                    ->orWhere('action', 'like', "%{$v}%")
                    ->orWhere('ip_address', 'like', "%{$v}%");
            }));

        $activities = $query->paginate(20)->withQueryString();
        $actions = ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('activities.index', compact('activities', 'actions'));
    }
}
