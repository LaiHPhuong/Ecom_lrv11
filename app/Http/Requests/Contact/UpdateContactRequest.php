<?php

namespace App\Http\Requests\Contact;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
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
            'phone' => 'required|string|regex:/^[0-9]{10,15}$/',

            //'email' => 'required|string|email|unique:contacts,email, ' . $this->id . ' |max:191',
        ];
    }
    public function messages(): array
    {
        return [
            'fullname.required' => "Bạn chưa nhập họ tên.",
            'fullname.string' => "Họ tên là dạng ký tự.",

            'phone.required' => "Bạn chưa nhập số điện thoại.",
            'phone.string' => "Số điện thoại là dạng ký tự.",
            'phone.regex' => "Số điện thoại không đúng định dạng.",

            // 'email.required' => "Bạn chưa nhập email.",
            // 'email.string' => "Email không đúng dạng.",
            // 'email.email' => "Email chưa đúng định dạng VD: abc@gmail.com",
            // 'email.unique' => "Email đã tồn tại. Hãy nhập email khác.",
            // 'email.max' => "Độ dài email tối đa 191 ký tự.",
        ];
    }
}