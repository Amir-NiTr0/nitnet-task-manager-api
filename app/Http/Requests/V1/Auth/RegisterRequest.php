<?php

namespace App\Http\Requests\V1\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => 'required|integer|exists:plans,id',
            'first_name' => 'required|string|between:2,100',
            'last_name' => 'required|string|between:2,200',
            'email' => 'required|string|email|max:100|unique:customers,email',
            'mobile' => 'required|string|regex:/^09[0-9]{9}$/|unique:customers,mobile',
            'password' => 'required|string|confirmed|min:8',
        ];
    }
}
