<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $inventoryItemId = $this->route('inventoryItem')?->id ?? $this->input('id');

        return [
            'supplier_id' => 'nullable|exists:suppliers,id',
            'name' => 'sometimes|required|string|max:255',
            'sku' => 'sometimes|nullable|string|unique:inventory_items,sku,' . $inventoryItemId,
            'unit' => 'sometimes|required|string|max:50',
            'current_quantity' => 'sometimes|required|numeric|min:0',
            'reorder_level' => 'sometimes|required|numeric|min:0',
            'maximum_stock' => 'nullable|numeric|min:0',
            'unit_cost' => 'sometimes|required|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
        ];
    }
}
