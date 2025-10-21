<?php

namespace App\Http\Requests\Slide;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSlideRequest extends FormRequest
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
            'keyword' => 'required|unique:slides,keyword, ' . $this->id . '|max:191',
            //'slide.image' => 'required',

            'translations.*.image' => 'nullable|array',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $translations = $this->input('translations', []);

            // Kiểm tra xem có ít nhất 1 name khác rỗng không
            $hasImage = collect($translations)
                ->pluck('image')
                ->filter(fn($v) => !empty($v))
                ->isNotEmpty();

            if (!$hasImage) {
                $validator->errors()->add(
                    'translations',
                    'Bạn phải nhập ít nhất 1 tiêu đề cho các ngôn ngữ.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => "Bạn chưa nhập tiêu đề.",
            'name.string' => "Tiêu đề là dạng ký tự.",
            
            'keyword.required' => "Bạn chưa nhập từ khóa.",
            'keyword.unique' => "Từ khóa đã tồn tại. Hãy nhập từ khóa khác.",
            'keyword.max' => "Độ dài đường dẫn tối đa 191 ký tự.",

            //'slide.image.required' => 'Bạn chưa chọn hình ảnh nào cho slide',

            'translations.*.image.array' => "Bạn chưa chọn hình ảnh nào cho slide",
        ];
    }
}