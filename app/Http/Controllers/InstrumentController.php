<?php
namespace App\Http\Controllers;

use App\Http\Requests\InstrumentRequest;
use App\Models\Instrument;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstrumentController extends Controller
{
    public function index(): View
    {
        $query = Instrument::query()->withCount('calculations');

        $query->when(request('search'), fn ($q, $v) => $q->where(function ($sub) use ($v) {
                $sub->where('symbol', 'like', "%{$v}%")
                    ->orWhere('name', 'like', "%{$v}%")
                    ->orWhere('currency', 'like', "%{$v}%");
            }))
            ->when(request('market_type'), fn ($q, $v) => $q->where('market_type', $v))
            ->when(request()->filled('status'), fn ($q) => $q->where('is_active', request('status') === 'active'));

        $instruments = $query->orderBy('market_type')->orderBy('symbol')->paginate(12)->withQueryString();

        return view('instruments.index', compact('instruments'));
    }

    public function create(): View
    {
        return view('instruments.create');
    }

    public function store(InstrumentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['symbol'] = strtoupper($data['symbol']);
        $data['currency'] = strtoupper($data['currency']);
        $data['is_active'] = $request->boolean('is_active');

        $instrument = Instrument::create($data);
        ActivityLogger::log('instrument.create', "Menambahkan instrumen {$instrument->symbol}.");

        return redirect()->route('instruments.index')->with('success', 'Instrumen berhasil ditambahkan.');
    }

    public function edit(Instrument $instrument): View
    {
        return view('instruments.edit', compact('instrument'));
    }

    public function update(InstrumentRequest $request, Instrument $instrument): RedirectResponse
    {
        $data = $request->validated();
        $data['symbol'] = strtoupper($data['symbol']);
        $data['currency'] = strtoupper($data['currency']);
        $data['is_active'] = $request->boolean('is_active');

        $instrument->update($data);
        ActivityLogger::log('instrument.update', "Memperbarui instrumen {$instrument->symbol}.");

        return redirect()->route('instruments.index')->with('success', 'Instrumen berhasil diperbarui.');
    }

    public function destroy(Instrument $instrument): RedirectResponse
    {
        if ($instrument->calculations()->exists()) {
            return back()->with('error', 'Instrumen memiliki histori perhitungan. Nonaktifkan instrumen daripada menghapusnya.');
        }

        $symbol = $instrument->symbol;
        $instrument->delete();
        ActivityLogger::log('instrument.delete', "Menghapus instrumen {$symbol}.");

        return back()->with('success', 'Instrumen berhasil dihapus.');
    }
}
