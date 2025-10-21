<hr>

<h4 style="font-size: 1em;font-weight: bold;text-transform: uppercase;margin-bottom: 15px;color: #ff0000;">
    Thông tin thanh toán qua ví điện tử Momo
</h4>

<div class="grid_info">
    <div>
        <strong>Mã đơn hàng: </strong>
    </div>
    <div>
        {{ $_GET['orderId'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Số tiền: </strong>
    </div>
    <div>
        {{ convert_price($_GET['amount'], true) }}đ
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Mã GD Tại MoMo: </strong>
    </div>
    <div>
        {{ $_GET['partnerCode'] }}
    </div>
</div>

<div class="grid_info">
    <div>
        <strong>Kết quả: </strong>
    </div>
    <div>
        @if ($momo['m2signature'] == $momo['partnerSignature'])
            <span style='color:blue'>Giao dịch qua cổng Momo Thành công</span>
        @else
            <span style='color:red'>
                Giao dịch thanh toán online không thành công. Vui lòng liên hệ:
                {{ $system['contact_phone'] }}
            </span>
        @endif
    </div>
</div>
