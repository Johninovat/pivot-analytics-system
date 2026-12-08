<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    use HasFactory;
    protected $fillable = ['symbol', 'name', 'market_type', 'currency', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function calculations() { return $this->hasMany(Calculation::class); }
}
