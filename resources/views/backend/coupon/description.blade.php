<h4 class="mb-3">📝 Mô tả chi tiết các loại mã giảm giá</h4>

<div class="mb-4">
    <h5>🔹 1. Mã giảm giá <strong>Đơn hàng</strong> (<code>order</code>)</h5>
    <ul>
        <li>Áp dụng giảm giá cho <strong>toàn bộ đơn hàng</strong>, không bao gồm phí vận chuyển.</li>
        <li>Có thể giảm theo <strong>phần trăm (%)</strong> hoặc <strong>số tiền cố định</strong>.</li>
        <li>Có thể thiết lập giá trị đơn hàng tối thiểu để mã được áp dụng.</li>
    </ul>
    <p><strong>Ví dụ:</strong> Giảm <em>10%</em> cho đơn hàng từ <em>300.000đ</em> trở lên hoặc giảm <em>50.000đ</em>
        cho mọi đơn hàng.</p>
</div>

<div class="mb-4">
    <h5>🔹 2. Mã giảm giá <strong>Phí vận chuyển</strong> (<code>shipping</code>)</h5>
    <ul>
        <li>Áp dụng để giảm phí vận chuyển theo <strong>%</strong>, <strong>số tiền</strong> hoặc <strong>miễn phí
                ship</strong>.</li>
        <li>Có thể thiết lập đơn hàng tối thiểu để áp dụng mã.</li>
        <li>Nếu chọn <strong>miễn phí vận chuyển</strong>, bạn có thể để ô "Giảm giá" là <code>0</code>.</li>
    </ul>
    <p><strong>Ví dụ:</strong> Giảm <em>30% phí ship</em> cho đơn từ <em>200.000đ</em> hoặc <em>miễn phí ship</em> cho
        tất cả đơn hàng trong tháng 11.</p>
</div>

<div class="mb-4">
    <h5>🔹 3. Mã giảm giá <strong>Đặc biệt</strong> (<code>special</code>)</h5>
    <ul>
        <li>Dùng cho dịp như <strong>Black Friday</strong>, <strong>sinh nhật khách hàng</strong>, hoặc các <strong>ngày
                lễ</strong> khác.</li>
        <li>Có thể giảm giá đơn hàng, không bao gồm phí vận chuyển.</li>
        <li>Thường giới hạn thời gian hoặc nhóm khách hàng cụ thể.</li>
    </ul>
    <p><strong>Ví dụ:</strong> Giảm <em>100.000đ</em> chỉ trong ngày Black Friday, hoặc giảm <em>20%</em> cho khách hàng
        sinh nhật trong tháng.</p>
</div>

<h5 class="mt-4">🔎 Bảng so sánh nhanh</h5>
<div class="table-responsive">
    <table class="table table-bordered table-sm mt-2">
        <thead class="table-light">
            <tr>
                <th>Loại mã</th>
                <th>Giảm giá đơn</th>
                <th>Giảm phí ship</th>
                <th>Miễn phí ship</th>
                <th>Giới hạn ngày</th>
                <th>Dùng cho dịp đặc biệt</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Đơn hàng</strong></td>
                <td>✅</td>
                <td>❌</td>
                <td>❌</td>
                <td>✅</td>
                <td>❌</td>
            </tr>
            <tr>
                <td><strong>Phí vận chuyển</strong></td>
                <td>❌</td>
                <td>✅</td>
                <td>✅</td>
                <td>✅</td>
                <td>❌</td>
            </tr>
            <tr>
                <td><strong>Đặc biệt</strong></td>
                <td>✅</td>
                <td>✅</td>
                <td>✅</td>
                <td>✅</td>
                <td>✅</td>
            </tr>
        </tbody>
    </table>
</div>
