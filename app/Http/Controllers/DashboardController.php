<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Calculation;
use App\Models\Instrument;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $base = Calculation::query();
        $total = (clone $base)->count();
        $pivotCount = (clone $base)->where('calculation_type', 'pivot')->count();
        $fibCount = (clone $base)->where('calculation_type', 'fibonacci')->count();
        $thisMonth = (clone $base)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $recent = Calculation::with('instrument')
            ->latest('calculation_date')
            ->latest('id')
            ->limit(6)
            ->get();

        $activities = ActivityLog::latest()->limit(6)->get();

        $monthlyTrend = collect(range(5, 0))->map(function (int $monthsAgo) {
            $month = now()->copy()->subMonths($monthsAgo);
            return [
                'label' => $month->translatedFormat('M Y'),
                'pivot' => Calculation::where('calculation_type', 'pivot')
                    ->whereYear('calculation_date', $month->year)
                    ->whereMonth('calculation_date', $month->month)
                    ->count(),
                'fibonacci' => Calculation::where('calculation_type', 'fibonacci')
                    ->whereYear('calculation_date', $month->year)
                    ->whereMonth('calculation_date', $month->month)
                    ->count(),
            ];
        })->values();

        $instrumentUsage = Instrument::withCount('calculations')
            ->orderByDesc('calculations_count')
            ->limit(6)
            ->get()
            ->map(fn (Instrument $instrument) => [
                'label' => $instrument->symbol,
                'count' => $instrument->calculations_count,
            ])
            ->values();

        return view('dashboard.index', [
            'total' => $total,
            'pivotCount' => $pivotCount,
            'fibCount' => $fibCount,
            'thisMonth' => $thisMonth,
            'pivotPercent' => $total ? round($pivotCount / $total * 100) : 0,
            'fibPercent' => $total ? round($fibCount / $total * 100) : 0,
            'recent' => $recent,
            'activities' => $activities,
            'instrumentCount' => Instrument::where('is_active', true)->count(),
            'monthlyTrend' => $monthlyTrend,
            'instrumentUsage' => $instrumentUsage,
        ]);
    }
}
