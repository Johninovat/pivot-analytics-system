<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreFibonacciRequest;
use App\Models\Calculation;
use App\Models\Instrument;
use App\Services\ActivityLogger;
use App\Services\FibonacciCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FibonacciController extends Controller
{
    public function create(): View
    {
        $instruments = Instrument::where('is_active', true)->orderBy('symbol')->get();
        $activeTab = 'fibonacci';
        $fibonacciHistoryCount = Calculation::where('calculation_type', 'fibonacci')->count();

        return view('calculator.index', compact('instruments', 'activeTab', 'fibonacciHistoryCount'));
    }

    public function store(StoreFibonacciRequest $request, FibonacciCalculatorService $calculator): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $result = $calculator->calculate((float) $data['high'], (float) $data['low'], $data['trend']);

        $calculation = Calculation::create([
            'instrument_id' => $data['instrument_id'] ?? null,
            'calculation_type' => 'fibonacci',
            'calculation_date' => $data['calculation_date'],
            'high' => $data['high'],
            'low' => $data['low'],
            'close' => null,
            'trend' => $data['trend'],
            'result' => $result,
            'notes' => $data['notes'] ?? null,
        ]);

        ActivityLogger::log('calculation.fibonacci', "Menyimpan perhitungan Fibonacci #{$calculation->id}.");

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Perhitungan Fibonacci berhasil dihitung dan tersimpan otomatis ke database.',
                'calculation_id' => $calculation->id,
                'history_url' => route('history.show', $calculation),
                'history_count' => Calculation::where('calculation_type', 'fibonacci')->count(),
                'result' => $result,
            ], 201);
        }

        return redirect()->route('history.show', $calculation)
            ->with('success', 'Perhitungan Fibonacci berhasil dan tersimpan ke database.');
    }
}
