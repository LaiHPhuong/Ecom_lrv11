@if (session()->has('applied_coupon_codes'))
    @php
        $codes = array_column(session('applied_coupon_codes'), 'code'); // Lấy danh sách code
    @endphp

    <div class="text_selectedCoupon">
        Đã chọn {{ count($codes) }} mã giảm giá
    </div>
@else
    <div class="text_selectedCoupon">
        Chưa chọn mã giảm giá
    </div>
@endif

<button type="button" class="btn btn-warning addCoupon">Đồng ý</button>
