<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'restaurant_name' => 'required|string|max:255',
            'restaurant_email' => 'required|email|unique:restaurant_applications,restaurant_email|unique:restaurants,email',
            'restaurant_phone' => 'required|string|max:20',
            'restaurant_address' => 'required|string',
            'restaurant_city' => 'required|string|max:100',
            'restaurant_state' => 'nullable|string|max:100',
            'restaurant_country' => 'required|string|max:100',
            'restaurant_postal_code' => 'nullable|string|max:20',
            'restaurant_description' => 'nullable|string',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:restaurant_applications,owner_email|unique:users,email',
            'owner_phone' => 'required|string|max:20',
            'business_license' => 'nullable|string',
            'additional_info' => 'nullable|string',
        ];
    }
}
