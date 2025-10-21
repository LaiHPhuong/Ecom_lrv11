<?php

namespace App\Http\Requests\MenuGroup;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuGroupRequest extends FormRequest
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
            'keyword' => 'required|string|unique:menu_groups,keyword, ' . $this->id . ',id|max:191',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập tiêu đề.",
            'name.string' => "Tiêu đề là dạng ký tự.",
            
            'keyword.required' => "Bạn chưa nhập đường dẫn.",
            'keyword.unique' => "Đường dẫn đã tồn tại. Hãy nhập đường dẫn khác.",
            'keyword.max' => "Độ dài đường dẫn tối đa 191 ký tự.",
        ];
    }
}