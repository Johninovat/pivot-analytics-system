<?php
namespace Database\Seeders;

use App\Models\Instrument;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['XAUUSD', 'Gold / US Dollar', 'Commodity', 'USD'],
            ['EURUSD', 'Euro / US Dollar', 'Forex', 'USD'],
            ['GBPUSD', 'British Pound / US Dollar', 'Forex', 'USD'],
            ['USDJPY', 'US Dollar / Japanese Yen', 'Forex', 'JPY'],
            ['BTCUSD', 'Bitcoin / US Dollar', 'Crypto', 'USD'],
            ['IHSG', 'Indeks Harga Saham Gabungan', 'Index', 'IDR'],
        ];

        foreach ($items as [$symbol, $name, $type, $currency]) {
            Instrument::updateOrCreate(['symbol' => $symbol], [
                'name' => $name,
                'market_type' => $type,
                'currency' => $currency,
                'description' => 'Data master awal untuk simulasi perhitungan.',
                'is_active' => true,
            ]);
        }
    }
}
