@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">
                    Danh sách
                </h4>

                <div class="btn-group">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown"
                        data-bs-display="static" aria-expanded="true">
                        <i class="mdi mdi-cog-outline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-lg-end" data-bs-popper="static">
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="Coupon" data-value="1">
                                Xuất bản tất cả
                            </a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="Coupon" data-value="0">
                                Hủy xuất bản tất cả
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.coupon.filter')

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th scope="col" style="width:50px;text-align:center;">
                                    <input type="checkbox" name="checkAll" value="" class="form-check-input"
                                        id="checkAll">
                                </th>
                                <th scope="col" style="width:80px;text-align:center;">
                                    ID
                                </th>
                                <th>
                                    Tiêu đề
                                </th>
                                <th style="text-align: center;">
                                    Giá trị giảm
                                </th>
                                <th style="text-align: center;">
                                    Đơn tối thiểu
                                </th>
                                <th style="text-align: center;">
                                    Ngày bắt đầu
                                </th>
                                <th style="text-align: center;">
                                    Ngày kết thúc
                                </th>
                                <th class="w100center">
                                    Show
                                </th>
                                <th scope="col" class="w100center">
                                    Trạng thái
                                </th>
                                <th scope="col" class="w100center">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($data) && is_object($data))
                                @foreach ($data as $key => $item)
                                    @php
                                        $type = $item->type;
                                        switch ($type) {
                                            case 'order':
                                                $type = 'Đơn hàng';
                                                break;
                                            case 'shipping':
                                                $type = 'Phí vận chuyển';
                                                break;
                                            case 'special':
                                                $type = 'Đặc biệt';
                                                break;
                                        }

                                        $discount_type = $item->discount_type;
                                        switch ($discount_type) {
                                            case 'fixed':
                                                $discount_type = 'Số tiền - đ';
                                                break;
                                            case 'percent':
                                                $discount_type = 'Phần trăm - %';
                                                break;
                                        }

                                        $startDate = convertDateTime($item->startDate);
                                        $endDate = $item->endDate ? convertDateTime($item->endDate) : '';
                                        $status = '';
                                        if (
                                            //$item->neverEndDate === 'accept' &&
                                            $item->endDate != null &&
                                            strtotime($item->endDate) - strtotime(now()) <= 0
                                        ) {
                                            //$status = '<span>- Hết Hạn</span>';
                                            $status = 'background: #ffe0e0;';
                                        }
                                    @endphp

                                    <tr style="{!! $status !!}">
                                        <td style="width:50px;text-align:center;">
                                            <input type="checkbox" name="checkAll" value="{{ $item->id }}"
                                                class="input-checkbox checkBoxItem">
                                        </td>
                                        <td style="text-align: center;">
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            <div class="name_coupon">
                                                <span>{{ $item->name }} </span>

                                                {{-- {!! $status !!} --}}
                                            </div>

                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0px;">
                                                <div class="tieude_coupon">
                                                    Mã: <span>{{ $item->code }}</span>
                                                </div>
                                                <div class="tieude_coupon">
                                                    Loại mã: <span>{{ $type }}</span>
                                                </div>
                                                <div class="tieude_coupon">
                                                    Kiểu giảm: <span>{{ $discount_type }}</span>
                                                </div>
                                                <div class="tieude_coupon">
                                                    Số lượng còn:
                                                    <span>{{ $item->quantity - $item->quantity_used }}</span>
                                                </div>
                                            </div>

                                            @if ($item->is_free_shipping == 1)
                                                <div class="tieude_coupon" style="color: #f06548;">
                                                    Miễn phí vận chuyển
                                                </div>
                                            @endif

                                        </td>
                                        <td style="text-align: center;">
                                            {{ convert_price($item->discount, true) }}{{ $item->discount_type == 'fixed' ? 'đ' : '%' }}
                                            <br>
                                            @if ($item->discount_type == 'percent')
                                                Max: {{ convert_price($item->max_discount, true) }}đ
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            {{ convert_price($item->payment_limit, true) }}đ
                                        </td>
                                        <td style="text-align: center;">
                                            {{ $startDate }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ $item->neverEndDate === 'accept' ? 'Không giới hạn' : $endDate }}
                                        </td>

                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status" value="{{ $item->show }}"
                                                {{ $item->show == 1 ? 'checked' : '' }} data-field="show"
                                                data-model="Coupon" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status"
                                                value="{{ $item->publish }}"
                                                {{ $item->publish == 1 ? 'checked' : '' }} data-field="publish"
                                                data-model="Coupon" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td class="w100center">

                                            @if (Auth::user()->hasPermission('coupon.edit'))
                                                <a href="{{ route('coupon.edit', $item->id) }}" class="btn btn-info">
                                                    <i class="ri-edit-2-line"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->hasPermission('coupon.del'))
                                                <a href="{{ route('coupon.destroy', $item->id) }}"
                                                    class="btn btn-danger confirmationDelete">
                                                    <i class="ri-delete-bin-line"></i>
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                {{ $data->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
</div>
