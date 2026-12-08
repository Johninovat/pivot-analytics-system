<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InstrumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('instrument')?->id;

        return [
            'symbol' => ['required', 'string', 'max:20', Rule::unique('instruments', 'symbol')->ignore($id)],
            'name' => ['required', 'string', 'max:100'],
            'market_type' => ['required', Rule::in(['Forex', 'Commodity', 'Index', 'Crypto', 'Stock'])],
            'currency' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
