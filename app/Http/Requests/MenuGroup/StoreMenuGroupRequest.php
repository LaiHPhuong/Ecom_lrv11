<?php

namespace App\Http\Requests\MenuGroup;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuGroupRequest extends FormRequest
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
            'keyword' => 'required|unique:menu_groups',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập tiêu đề.",
            'name.string' => "Tiêu đề là dạng ký tự.",
            
            'keyword.required' => "Bạn chưa nhập từ khóa.",
            'keyword.unique' => "Từ khóa đã tồn tại. Hãy nhập từ khóa khác.",
        ];
    }
}