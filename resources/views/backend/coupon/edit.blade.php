@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<!-- hiện tất cả lỗi validation trả về -->
@if ($errors->any())
    <ul style="list-style: none;padding: 0;">
        @foreach ($errors->all() as $error)
            <li class="alert alert-danger" role="alert">
                {{ $error }}
            </li>
        @endforeach
    </ul>
@endif

<form action="{{ route('coupon.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card">
                <div class="card-body">

                    <div class="wrapper_headpromotion">
                        <h4>
                            Thông tin chung
                        </h4>
                    </div>

                    <div class="flex_coupon">
                        <div class="form-group">
                            <label>Tên phiếu<span style="color: red;">(*)</span></label>
                            <input class="form-control" type="text" placeholder="Tên chương trình" name="name"
                                value="{{ old('name', $data->name) }}">
                        </div>

                        <div class="form-group">
                            <label>Mã khuyến mãi<span style="color: red;">(*)</span></label>
                            <input class="form-control" type="text" placeholder="Mã khuyến mãi" name="code"
                                value="{{ old('code', $data->code) }}">
                        </div>
                    </div>

                    <div class="flex_coupon">
                        <div class="form-group">
                            <label>Loại mã</label>
                            <select class="form-select w-100" name="type">
                                <option value="order" @if (old('type', $data->type) == 'order') selected @endif>
                                    Đơn hàng
                                </option>
                                <option value="shipping" @if (old('type', $data->type) == 'shipping') selected @endif>
                                    Phí vận chuyển
                                </option>
                                <option value="special" @if (old('type', $data->type) == 'special') selected @endif>
                                    Đặc biệt
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kiểu giảm</label>
                            <select class="form-select w-100" name="discount_type">
                                <option value="fixed" @if (old('discount_type', $data->discount_type) == 'fixed') selected @endif>
                                    Giảm số tiền
                                </option>
                                <option value="percent" @if (old('discount_type', $data->discount_type) == 'percent') selected @endif>
                                    Giảm phần trăm (%)
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Giá trị giảm</label>
                            <input class="form-control int" type="text" name="discount"
                                value="{{ old('discount', number_format($data->discount, 0, ',', '.')) ?? 0 }}">
                        </div>

                        <div
                            class="form-group max_discount {{ old('discount_type', $data->discount_type) == 'percent' ? '' : 'd-none' }}">
                            <label>Giảm tối đa</label>
                            <input class="form-control int" type="text" name="max_discount"
                                value="{{ old('max_discount', number_format($data->max_discount, 0, ',', '.')) ?? 0 }}">
                        </div>
                    </div>

                    <div class="flex_coupon">
                        <div class="form-group">
                            <label>Số lượng mã</label>
                            <input class="form-control int" type="text" placeholder="Số lượng mã" name="quantity"
                                value="{{ old('quantity', $data->quantity) }}">
                        </div>

                        <div class="form-group">
                            <label>Giới hạn đơn hàng tối thiểu</label>
                            <input class="form-control int" type="text" placeholder="Giới hạn đơn hàng tối thiểu"
                                name="payment_limit"
                                value="{{ old('payment_limit', number_format($data->payment_limit, 0, ',', '.')) }}">
                        </div>

                        <div class="form-group">
                            <label for="is_free_shipping">Miễn phí vận chuyển</label>
                            <div>
                                <input type="checkbox" class="btn-check" id="btn-check-outlined" name="is_free_shipping"
                                    value="{{ old('is_free_shipping', $data->is_free_shipping) ?? 0 }}"
                                    id="is_free_shipping" @if (old('is_free_shipping', $data->is_free_shipping) == '1') checked="checked" @endif>
                                <label class="btn btn-outline-primary m-0" for="btn-check-outlined">
                                    Miễn phí vận chuyển
                                </label>
                            </div>
                        </div>
                    </div>



                    <div class="mb-3">
                        <label>Mô tả</label>
                        <textarea class="form-control" name="description" rows="4">{{ old('description', $data->description) }}</textarea>
                    </div>

                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @include('backend.coupon.description')
                </div>
            </div>
        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="wrapper_headpromotion">
                        <h4>
                            Thời gian áp dụng
                        </h4>
                    </div>

                    <div class="mb-3">
                        <label>Đã sử dụng</label>
                        <input class="form-control int" type="text" placeholder="Số lượng" name="quantity_used"
                            value="{{ old('quantity_used', $data->quantity_used) }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label>Ngày bắt đầu<span style="color: red;">(*)</span></label>
                        <div class="form_date">
                            <input class="form-control datepicker" type="text" placeholder="" name="startDate"
                                autocomplete="off"
                                value="{{ old('startDate', isset($data->startDate) ? convertDateTime($data->startDate) : null) }}">
                            <span><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Ngày kết thúc</label>
                        <div class="form_date">
                            <input class="form-control datepicker" type="text" placeholder="" name="endDate"
                                autocomplete="off"
                                value="{{ old('endDate', isset($data->endDate) ? convertDateTime($data->endDate) : null) }}"
                                @if (old('neverEndDate', $data->neverEndDate) == 'accept') disabled @endif>
                            <span><i class="fa fa-calendar"></i></span>
                        </div>

                        <div class="flex_checkbox">
                            <input type="checkbox" name="neverEndDate" value="accept" id="neverEndDate"
                                @if (old('neverEndDate', $data->neverEndDate) == 'accept') checked="checked" @endif>
                            <label for="neverEndDate">Không có ngày kết thúc</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Show</label>
                        <select class="form-select" name="show">
                            <option value="0" @if (old('show', $data->show) == '0') selected @endif>
                                Ẩn
                            </option>
                            <option value="1" @if (old('show', $data->show) == '1') selected @endif>
                                Hiện
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tình trạng</label>
                        <select class="form-select" name="publish">
                            <option @if (old('publish', $data->publish ?? '') == '1') selected @endif value="1">
                                Đã xuất bản
                            </option>
                            <option @if (old('publish', $data->publish ?? '') == '0') selected @endif value="0">
                                Chưa xuất bản
                            </option>
                        </select>
                    </div>

                    <button class="btn btn-success" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>

                </div>
            </div>
        </div>
    </div>
</form>
