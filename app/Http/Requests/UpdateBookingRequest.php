<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'table_id' => 'sometimes|required|exists:restaurant_tables,id',
            'customer_name' => 'sometimes|required|string|max:255',
            'customer_phone' => 'sometimes|required|string|max:20',
            'customer_email' => 'nullable|email',
            'booking_date' => 'sometimes|required|date|after_or_equal:today',
            'booking_time' => 'sometimes|required|date_format:H:i',
            'party_size' => 'sometimes|required|integer|min:1',
            'duration' => 'nullable|integer|min:30|max:480',
            'special_requests' => 'nullable|string|max:1000',
            'status' => 'sometimes|in:pending,confirmed,seated,completed,cancelled,no_show'
        ];
    }
}
