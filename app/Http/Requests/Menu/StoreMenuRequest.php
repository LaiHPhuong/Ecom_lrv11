<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuRequest extends FormRequest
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
            // bắt buộc có ít nhất 1 menu trong translations
            'translations' => 'required|array',

            // duyệt qua từng ngôn ngữ
            'translations.*' => 'required|array',

            // duyệt qua từng item trong ngôn ngữ
            'translations.*.*.name' => 'required|string',
            'translations.*.*.canonical' => 'required|string',
        ];
    }
    public function messages(): array
    {
        return [
            'translations.required' => "Bạn phải tạo ít nhất 1 menu.",
            'translations.*.*.name.required' => "Bạn phải điền tên cho từng menu.",
            'translations.*.*.name.string'   => "Tên menu phải là chuỗi.",
            'translations.*.*.canonical.required' => "Bạn phải điền đường dẫn cho từng menu.",
            'translations.*.*.canonical.string'   => "Đường dẫn menu phải là chuỗi.",
        ];
    }
}