<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StorePivotRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return [
        'instrument_id'=>['nullable','exists:instruments,id'],
        'calculation_date'=>['required','date'],
        'open'=>['nullable','numeric'],
        'high'=>['required','numeric','gt:low'],
        'low'=>['required','numeric','lt:high'],
        'close'=>['required','numeric','gte:low','lte:high'],
        'notes'=>['nullable','string','max:1000'],
    ]; }
}
