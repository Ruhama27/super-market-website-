<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShopFilterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'string', 'in:default,price_asc,price_desc,name_asc,newest'],
        ];
    }

    /**
     * Return normalized filter values for the catalogue query.
     *
     * @return array{q: string, category: string, min_price: ?float, max_price: ?float, sort: string}
     */
    public function filters(): array
    {
        $validated = $this->validated();

        $minPrice = isset($validated['min_price']) && $validated['min_price'] !== ''
            ? (float) $validated['min_price']
            : null;
        $maxPrice = isset($validated['max_price']) && $validated['max_price'] !== ''
            ? (float) $validated['max_price']
            : null;

        if ($minPrice !== null && $maxPrice !== null && $minPrice > $maxPrice) {
            [$minPrice, $maxPrice] = [$maxPrice, $minPrice];
        }

        return [
            'q' => trim((string) ($validated['q'] ?? '')),
            'category' => trim((string) ($validated['category'] ?? '')),
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'sort' => (string) ($validated['sort'] ?? 'default'),
        ];
    }
}
