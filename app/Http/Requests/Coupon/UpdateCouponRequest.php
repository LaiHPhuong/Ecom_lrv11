<?php

namespace App\Http\Requests\Coupon;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCouponRequest extends FormRequest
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
        $rules = [
            'name' => 'required',
            'code' => 'required|unique:coupons,code, ' . $this->id,

            'discount' => 'required',
            'payment_limit' => 'required',

            'startDate' => 'required|custom_date_format',
        ];

        $date = $this->only('startDate', 'endDate');
        if(!$this->input('neverEndDate')){
            $rules['endDate'] = 'required|custom_date_format|custom_after:startDate';
        }

        return $rules;

    }
    public function messages(): array
    {
        $messages =  [
            'name.required' => "Bạn chưa nhập tiêu đề.",
            'code.required' => "Bạn chưa nhập mã khuyến mãi.",
            'code.unique' => "Mã khuyến mãi đã tồn tại. Hãy nhập mã khuyến mãi khác.",

            'discount.required' => "Bạn chưa nhập số tiền được giảm.",
            'payment_limit.required' => "Bạn chưa nhập giới hạn tổng đơn hàng.",

            'startDate.required' => 'Bạn chưa nhập vào ngày bắt đầu khuyến mại',
            'startDate.custom_date_format' => 'Ngày bắt đầu khuyến mãi không đúng định dạng',
            'endDate.required' => 'Bạn chưa nhập vào ngày bắt đầu khuyến mại',
            'endDate.custom_date_format' => 'Ngày kết thúc khuyến mãi không đúng định dạng',
        ];

        if(!$this->input('neverEndDate')){
            $messages['endDate.required'] = 'Bạn chưa chọn ngày kết thúc của khuyến mại';
            $messages['endDate.custom_after'] = 'Ngày kết thúc khuyến mại phải lớn hơn ngày bắt đầu khuyến mại';
        }

        return $messages;
    }
}