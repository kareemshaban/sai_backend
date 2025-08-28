<?php

namespace App\Http\Requests\Api;

use App\Exceptions\ApiValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
            'delivery_type' => 'required|in:to_address,from_market',
            'address_id' => 'required_if:delivery_type,==,to_address',
            'total_price' => 'required',
            'part_price' => 'required',
            'products.*.product_id' => 'required',
            'products.*.total_price' => 'required',
            'products.*.quantity' => 'required',
            'products.*.quantity_option_id' => 'required',
        ];
    }

    public function messages(): array {

        return [

        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw (new ApiValidationException($this->validator));
    }
}
