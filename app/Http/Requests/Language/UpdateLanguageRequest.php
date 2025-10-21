<?php

namespace App\Http\Requests\Language;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLanguageRequest extends FormRequest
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
            'code' => 'required|unique:languages,code, ' . $this->id,
            //'image' => 'required|image',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập tên ngôn ngữ.",
            'name.string' => "Tên ngôn ngữ là dạng ký tự.",

            'code.required' => "Bạn chưa nhập từ khóa của ngôn ngữ.",
            'code.unique' => "Từ khóa đã tồn tại.",

            // 'image.required' => "Bạn chưa cập nhập hình ảnh.",
            // 'image.image' => "Hình ảnh không đúng định dạng.",
        ];
    }
}