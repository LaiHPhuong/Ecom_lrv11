<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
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
            'translations.*.name' => 'nullable|string|max:255',

            //'name' => 'required|string',
            'post_category_id' => 'required|gt:0',
            'canonical' => 'required|string|unique:posts,canonical, ' . $this->id . ',id|max:191',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $translations = $this->input('translations', []);

            // Kiểm tra xem có ít nhất 1 name khác rỗng không
            $hasName = collect($translations)
                ->pluck('name')
                ->filter(fn($v) => !empty($v))
                ->isNotEmpty();

            if (!$hasName) {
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
            'translations.*.name.string' => "Tiêu đề phải là dạng ký tự.",
            'translations.*.name.max'    => "Độ dài tiêu đề tối đa 255 ký tự.",

            //'name.required' => "Bạn chưa nhập tiêu đề.",
            //'name.string' => "Tiêu đề là dạng ký tự.",

            'post_category_id.required' => "Bạn chưa chọn danh mục.",
            'post_category_id.gt' => "Bạn chưa chọn danh mục.",
            
            'canonical.required' => "Bạn chưa nhập đường dẫn.",
            'canonical.unique' => "Đường dẫn đã tồn tại. Hãy nhập đường dẫn khác.",
            'canonical.max' => "Độ dài đường dẫn tối đa 191 ký tự.",
        ];
    }
}