<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the customer is authorized to make this request.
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
            'name' => 'required|string',
            'email' => 'required|string|email|unique:customers|max:191',
            'password' => 'required|string',
            're_password' => 'required|string|same:password'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập họ tên.",
            'name.string' => "Họ tên là dạng ký tự.",

            'email.required' => "Bạn chưa nhập email.",
            'email.string' => "Email không đúng dạng.",
            'email.email' => "Email chưa đúng định dạng VD: abc@gmail.com",
            'email.unique' => "Email đã tồn tại. Hãy nhập email khác.",
            'email.max' => "Độ dài email tối đa 191 ký tự.",

            'password.required' => "Bạn chưa nhập password.",

            're_password.required' => "Bạn chưa nhập lại password",
            're_password.same' => "Password không trùng khớp",
        ];
    }
}