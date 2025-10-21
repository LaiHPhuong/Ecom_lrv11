<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'role' => 'required|array|min:1', // Kiểm tra rằng ít nhất có một vai trò được chọn
            'role.*' => 'gt:0', // Kiểm tra từng giá trị trong mảng phải lớn hơn 0
            'email' => 'required|string|email|unique:users|max:191',
            'password' => 'required|string',
            're_password' => 'required|string|same:password'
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

            'password.required' => "Bạn chưa nhập password.",

            're_password.required' => "Bạn chưa nhập lại password",
            're_password.same' => "Password không trùng khớp",
        ];
    }
}
