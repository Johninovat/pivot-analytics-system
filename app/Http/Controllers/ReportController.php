<?php
namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Models\Instrument;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $query = $this->filteredQuery();
        $rows = (clone $query)->with('instrument')->latest('calculation_date')->limit(100)->get();
        $summary = [
            'total' => (clone $query)->count(),
            'pivot' => (clone $query)->where('calculation_type', 'pivot')->count(),
            'fibonacci' => (clone $query)->where('calculation_type', 'fibonacci')->count(),
            'instruments' => (clone $query)->whereNotNull('instrument_id')->distinct()->count('instrument_id'),
        ];

        return view('reports.index', [
            'rows' => $rows,
            'summary' => $summary,
            'instruments' => Instrument::orderBy('symbol')->get(),
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = $this->filteredQuery()->with('instrument')->latest('calculation_date')->get();
        $filename = 'laporan-perhitungan-'.now()->format('Ymd-His').'.csv';

        ActivityLogger::log('report.export', 'Mengekspor laporan perhitungan ke CSV.');

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal', 'Instrumen', 'Jenis', 'Open', 'High', 'Low', 'Close', 'Trend', 'Hasil', 'Catatan']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->calculation_date?->format('Y-m-d'),
                    $row->instrument?->symbol,
                    $row->calculation_type,
                    $row->open,
                    $row->high,
                    $row->low,
                    $row->close,
                    $row->trend,
                    json_encode($row->result, JSON_UNESCAPED_UNICODE),
                    $row->notes,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(): Builder
    {
        return Calculation::query()
            ->when(request('type'), fn ($q, $v) => $q->where('calculation_type', $v))
            ->when(request('instrument_id'), fn ($q, $v) => $q->where('instrument_id', $v))
            ->when(request('date_from'), fn ($q, $v) => $q->whereDate('calculation_date', '>=', $v))
            ->when(request('date_to'), fn ($q, $v) => $q->whereDate('calculation_date', '<=', $v));
    }
}
