<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $itemId = $this->route('item')->id;

        return [
            'category_id'   => ['sometimes', 'exists:categories,id'],
            'name'          => ['sometimes', 'string', 'max:150'],
            'code'          => ['sometimes', 'string', 'max:50', "unique:items,code,{$itemId}"],
            'unit'          => ['sometimes', 'string', 'max:30'],
            'stock_minimum' => ['sometimes', 'integer', 'min:0'],
            'stock_maximum' => ['nullable', 'integer', 'min:0'],
            'description'   => ['nullable', 'string'],
            'is_active'     => ['sometimes', 'boolean'],
        ];
    }
}
