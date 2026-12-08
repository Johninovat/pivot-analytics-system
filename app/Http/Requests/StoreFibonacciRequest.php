<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreFibonacciRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return [
        'instrument_id'=>['nullable','exists:instruments,id'],
        'calculation_date'=>['required','date'],
        'high'=>['required','numeric','gt:low'],
        'low'=>['required','numeric','lt:high'],
        'trend'=>['required',Rule::in(['uptrend','downtrend'])],
        'notes'=>['nullable','string','max:1000'],
    ]; }
}
