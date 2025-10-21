<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReviewRequest extends FormRequest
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
            //'product_id' => 'required|gt:0',
            'fullname' => 'required|string',
            'score' => 'required',

            //'phone' => 'required|string|regex:/^[0-9]{10,15}$/',
            //'email' => 'required|string|email|unique:reviews,email, ' . $this->id . ' |max:191',
        ];
    }
    public function messages(): array
    {
        return [
            //'product_id.required' => "Bạn chưa chọn đối tượng.",
            //'product_id.gt' => "Bạn chưa chọn đối tượng.",

            'fullname.required' => "Bạn chưa nhập họ tên.",
            'fullname.string' => "Họ tên là dạng ký tự.",

            'score.required' => "Bạn chưa nhập điểm đánh giá.",

            // 'phone.required' => "Bạn chưa nhập số điện thoại.",
            // 'phone.string' => "Số điện thoại là dạng ký tự.",
            // 'phone.regex' => "Số điện thoại không đúng định dạng.",

            // 'email.required' => "Bạn chưa nhập email.",
            // 'email.string' => "Email không đúng dạng.",
            // 'email.email' => "Email chưa đúng định dạng VD: abc@gmail.com",
            // 'email.unique' => "Email đã tồn tại. Hãy nhập email khác.",
            // 'email.max' => "Độ dài email tối đa 191 ký tự.",
        ];
    }
}