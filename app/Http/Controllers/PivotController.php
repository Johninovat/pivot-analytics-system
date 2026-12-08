<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePivotRequest;
use App\Models\Calculation;
use App\Models\Instrument;
use App\Services\ActivityLogger;
use App\Services\PivotCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PivotController extends Controller
{
    public function create(): View
    {
        $instruments = Instrument::where('is_active', true)->orderBy('symbol')->get();
        $activeTab = 'pivot';
        $fibonacciHistoryCount = Calculation::where('calculation_type', 'fibonacci')->count();

        return view('calculator.index', compact('instruments', 'activeTab', 'fibonacciHistoryCount'));
    }

    public function store(StorePivotRequest $request, PivotCalculatorService $calculator): RedirectResponse
    {
        $data = $request->validated();
        $result = $calculator->calculate((float) $data['high'], (float) $data['low'], (float) $data['close']);

        $calculation = Calculation::create([
            'instrument_id' => $data['instrument_id'] ?? null,
            'calculation_type' => 'pivot',
            'calculation_date' => $data['calculation_date'],
            'open' => $data['open'] ?? null,
            'high' => $data['high'],
            'low' => $data['low'],
            'close' => $data['close'],
            'trend' => null,
            'result' => $result,
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLogger::log('calculation.pivot', "Menyimpan perhitungan Pivot Point #{$calculation->id}.");

        return redirect()->route('history.show', $calculation)
            ->with('success', 'Perhitungan Pivot berhasil dan tersimpan ke database.');
    }
}
