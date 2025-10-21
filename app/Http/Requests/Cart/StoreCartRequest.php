<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class StoreCartRequest extends FormRequest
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
            'fullname' => 'required|string',
            'phone' => 'required',
            'address' => 'required',
            'email' => 'required|string|email|max:191',

        ];
    }
    public function messages(): array
    {
        return [
            'fullname.required' => "Bạn chưa nhập họ tên.",
            'fullname.string' => "Họ tên là dạng ký tự.",

            'phone.required' => "Bạn chưa nhập số điện thoại.",
            'address.required' => "Bạn chưa nhập địa chỉ.",

            'email.required' => "Bạn chưa nhập email.",
            'email.string' => "Email không đúng dạng.",
            'email.email' => "Email chưa đúng định dạng VD: abc@gmail.com",
            'email.max' => "Độ dài email tối đa 191 ký tự.",
        ];
    }
}