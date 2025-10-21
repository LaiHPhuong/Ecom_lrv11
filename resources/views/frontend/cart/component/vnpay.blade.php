<hr>

<h4 style="font-size: 1em;font-weight: bold;text-transform: uppercase;margin-bottom: 15px;color: #ff0000;">
    Thông tin thanh toán qua ví điện tử VNPAY
</h4>

<div class="grid_info">
    <div>
        <strong>Mã đơn hàng: </strong>
    </div>
    <div>
        {{ $_GET['vnp_TxnRef'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Số tiền: </strong>
    </div>
    <div>
        {{ convert_price($_GET['vnp_Amount'] / 100, true) }}đ
    </div>
</div>

{{-- <div class="grid_info">
    <div>
        <strong>Nội dung thanh toán: </strong>
    </div>
    <div>
        {{ $_GET['vnp_OrderInfo'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Mã phản hồi (vnp_ResponseCode): </strong>
    </div>
    <div>
        {{ $_GET['vnp_ResponseCode'] }}
    </div>
</div> --}}

<div class="grid_info">
    <div>
        <strong>Mã GD Tại VNPAY: </strong>
    </div>
    <div>
        {{ $_GET['vnp_TransactionNo'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Mã Ngân hàng: </strong>
    </div>
    <div>
        {{ $_GET['vnp_BankCode'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Thời gian thanh toán: </strong>
    </div>
    <div>
        {{ convertDateTime($_GET['vnp_PayDate'], 'd/m/Y H:i', 'YmdHis') }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Kết quả: </strong>
    </div>
    <div>
        @if ($secureHash == $vnp_SecureHash)
            @if ($_GET['vnp_ResponseCode'] == '00')
                <span style='color:blue'>Giao dịch qua cổng VNPAY Thành công</span>
            @else
                <span style='color:red'>Giao dịch qua cổng VNPAY Không thành công</span>
            @endif
        @else
            <span style='color:red'>Chữ ký không hợp lệ</span>
        @endif
    </div>
</div>
