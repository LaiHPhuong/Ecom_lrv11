<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'name' => 'required|string',
            'role' => 'required|array|min:1',
            'role.*' => 'gt:0',
            'email' => 'required|string|email|unique:users,email, ' . $this->id . ' |max:191',
            // 'password' => 'required|string',
            // 're_password' => 'required|string|same:password'

            //'password' => 'nullable|string',
            're_password' => 'same:password'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập họ tên.",
            'name.string' => "Họ tên là dạng ký tự.",

            'role.required' => "Bạn chưa chọn vai trò.",
            'role.gt' => "Bạn chưa chọn vai trò.",

            'email.required' => "Bạn chưa nhập email.",
            'email.string' => "Email không đúng dạng.",
            'email.email' => "Email chưa đúng định dạng VD: abc@gmail.com",
            'email.unique' => "Email đã tồn tại. Hãy nhập email khác.",
            'email.max' => "Độ dài email tối đa 191 ký tự.",

            //'password.required' => "Bạn chưa nhập password.",
            //'password.nullable' => "Password không bắt buộc.",

            //'re_password.required' => "Bạn chưa nhập lại password",
            //'re_password.nullable' => "Nhập lại password không bắt buộc.",
            're_password.same' => "Password không trùng khớp",
        ];
    }
}
