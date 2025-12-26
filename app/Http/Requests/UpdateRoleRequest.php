<?php

namespace App\Http\Requests;

use App\Enums\RoleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateRoleRequest extends FormRequest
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
        $roleId = $this->route('role')->id;

        return [
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique('roles', 'name')->ignore($roleId),
            ],
            'type' => ['required', new Enum(RoleType::class)],
            'active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'نام نقش الزامی است.',
            'name.max' => 'نام نقش نباید بیشتر از 80 کاراکتر باشد.',
            'name.unique' => 'نقش با این نام قبلاً ثبت شده است.',
            'type.required' => 'نوع نقش الزامی است.',
            'type.Illuminate\Validation\Rules\Enum' => 'نوع نقش انتخاب شده معتبر نیست. لطفاً یکی از گزینه‌های موجود را انتخاب کنید.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'role name',
            'type' => 'role type',
            'active' => 'status',
        ];
    }
}
