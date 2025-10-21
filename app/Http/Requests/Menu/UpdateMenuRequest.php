<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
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
            'menu_category_id' => 'required|gt:0',
            'menu.name' => 'required',
            
            'menu.name.*' => 'required|string', // Kiểm tra từng mục trong mảng
        ];
    }
    public function messages(): array
    {
        return [
            'menu_category_id.required' => "Bạn chưa chọn danh mục.",
            'menu_category_id.gt' => "Bạn chưa chọn danh mục.",
            'menu.name.required' => "Bạn phải tạo ít nhất 1 menu.",

            'menu.name.*.required' => "Bạn phải điền tên cho từng menu.",
            'menu.name.*.string' => "Tên menu phải là chuỗi.",
        ];
    }
}