<?php

namespace App\Http\Requests;

use App\Models\Atk;
use Illuminate\Foundation\Http\FormRequest;

class AddAtkStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        $atk = Atk::findOrFail($this->route('id'));

        return $this->user()?->can('update', $atk) ?? false;
    }

    public function rules(): array
    {
        return [
            'additional_stock' => ['required', 'integer', 'min:1'],
        ];
    }
}
