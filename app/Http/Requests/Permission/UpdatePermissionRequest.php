<?php

namespace App\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePermissionRequest extends FormRequest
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

            'permission' => 'required|string|unique:permissions,permission, ' . $this->id . '|max:191',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập tên quyền.",
            'name.string' => "Tên quyền là dạng ký tự.",

            'permission.required' => "Bạn chưa nhập đường dẫn.",
            'permission.unique' => "Đường dẫn đã tồn tại. Hãy nhập đường dẫn khác.",
            'permission.max' => "Độ dài đường dẫn tối đa 191 ký tự.",
        ];
    }
}