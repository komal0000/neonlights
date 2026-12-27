<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnquiryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['quote', 'contact'])],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('is_published', true)],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'message' => ['nullable', 'required_if:type,contact', 'string', 'max:3000'],
        ];
    }

    /** The form can be far down the page: go back to it, so the visitor sees what to correct. */
    protected function getRedirectUrl(): string
    {
        return strtok(parent::getRedirectUrl(), '#').'#ask';
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a phone number with at least 7 digits.',
            'message.required_if' => 'Write a short message so we know how to help.',
        ];
    }
}
