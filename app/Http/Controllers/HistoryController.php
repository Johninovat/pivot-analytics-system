<?php
namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Models\Instrument;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $query = Calculation::with('instrument')
            ->latest('calculation_date')
            ->latest('id');

        $query->when(request('type'), fn ($q, $v) => $q->where('calculation_type', $v))
            ->when(request('instrument_id'), fn ($q, $v) => $q->where('instrument_id', $v))
            ->when(request('date_from'), fn ($q, $v) => $q->whereDate('calculation_date', '>=', $v))
            ->when(request('date_to'), fn ($q, $v) => $q->whereDate('calculation_date', '<=', $v))
            ->when(request('search'), function ($q, $v) {
                $q->where(function ($sub) use ($v) {
                    $sub->where('notes', 'like', "%{$v}%")
                        ->orWhereHas('instrument', fn ($i) => $i
                            ->where('symbol', 'like', "%{$v}%")
                            ->orWhere('name', 'like', "%{$v}%"));
                });
            });

        $calculations = $query->paginate(12)->withQueryString();
        $instruments = Instrument::orderBy('symbol')->get();

        return view('history.index', compact('calculations', 'instruments'));
    }

    public function show(Calculation $calculation): View
    {
        $calculation->load('instrument');
        return view('history.show', compact('calculation'));
    }

    public function updateNotes(Request $request, Calculation $calculation): RedirectResponse
    {
        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $calculation->update(['notes' => $data['notes'] ?? null]);
        ActivityLogger::log('calculation.update', "Memperbarui catatan perhitungan #{$calculation->id}.");

        return back()->with('success', 'Catatan perhitungan berhasil diperbarui.');
    }

    public function destroy(Calculation $calculation): RedirectResponse
    {
        $id = $calculation->id;
        $calculation->delete();
        ActivityLogger::log('calculation.delete', "Menghapus histori perhitungan #{$id}.");

        return redirect()->route('history.index')->with('success', 'Histori berhasil dihapus.');
    }
}
