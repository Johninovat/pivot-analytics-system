<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'instrument_id', 'calculation_type', 'calculation_date',
        'open', 'high', 'low', 'close', 'trend', 'result', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'calculation_date' => 'date',
            'open' => 'decimal:6',
            'high' => 'decimal:6',
            'low' => 'decimal:6',
            'close' => 'decimal:6',
            'result' => 'array',
        ];
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
