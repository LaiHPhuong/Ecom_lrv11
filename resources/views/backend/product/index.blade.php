@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="card-title mb-0 flex-grow-1">
                    <h4 class="">
                        Danh sách
                    </h4>
                </div>

                <div>
                    @if (isset($data) && is_object($data))
                        Có {{ $data->count() }} sản phẩm trong {{ $data->total() }} kết quả
                    @endif
                </div>

            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.product.filter')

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
                                <th style="width:50px;text-align:center;">
                                    Hình ảnh
                                </th>
                                <th scope="col" style="width:40%;">
                                    Tiêu đề
                                </th>

                                <th scope="col" style="width:130px;text-align:center;">
                                    Ngày đăng
                                </th>
                                <th scope="col" style="width:130px;text-align:center;">
                                    Cập nhật cuối
                                </th>

                                <th scope="col" class="w100center">
                                    Sắp xếp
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
                                        $price_html = getPriceIndex($item);
                                    @endphp
                                    @php
                                        $variant = '';
                                        if (count($item->M_product_variants)) {
                                            $variant = '<span style="color: #ff0000;">(*)</span>';
                                        }
                                    @endphp
                                    <tr class="">
                                        <td style="width:50px;text-align:center;">
                                            <input type="checkbox" name="checkAll" value="{{ $item->id }}"
                                                class="input-checkbox checkBoxItem">
                                        </td>
                                        <td style="text-align:center;">
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            <span>
                                                <img
                                                    src="{{ isset($item->image) ? $item->image : 'build/img/no_image.jpg' }}">
                                            </span>
                                        </td>
                                        <td>

                                            <div class="name_title">
                                                <a href="{{ route('product.edit', $item->id) }}" class="text-info">
                                                    {{ $item->name }} {!! $variant !!}
                                                </a>
                                            </div>

                                            <i style="display: block;margin-top: 5px;">
                                                <a href="{{ write_url($item->canonical, 'Product') }}" target="_blank">
                                                    Canonical: {{ $item->canonical }}
                                                </a>
                                            </i>

                                            <div class="box_category">
                                                <ul>
                                                    <li>
                                                        <span>Danh mục:</span>
                                                    </li>
                                                    @foreach ($item->M_products_category_product as $val)
                                                        <li>
                                                            <a href="{{ route('productcategory.edit', $val->id) }}">
                                                                {{ $val->name }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>

                                            <div class="box_price">
                                                <div class="th">Giá: </div>
                                                {!! $price_html !!}
                                            </div>
                                        </td>

                                        <td>
                                            {{ convertDateTime($item->created_at) }}
                                        </td>
                                        <td>
                                            {{ convertDateTime($item->updated_at) }}
                                        </td>

                                        <td class="w100center">
                                            <input type="number" class="form-control" name="order" min="0"
                                                value="{{ $item->order }}" data-id="{{ $item->id }}"
                                                data-model="Product">
                                        </td>
                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status"
                                                value="{{ $item->publish }}"
                                                {{ $item->publish == 1 ? 'checked' : '' }} data-field="publish"
                                                data-model="Product" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td class="w100center">

                                            @if (Auth::user()->hasPermission('product.edit'))
                                                <a href="{{ route('product.edit', $item->id) }}" class="btn btn-info">
                                                    <i class="ri-edit-2-line"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->hasPermission('product.del'))
                                                <a href="{{ route('product.destroy', $item->id) }}"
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

@php
    function getPriceIndex($product = null)
    {
        $price = (float) $product->price;
        $sale_price = (float) $product->sale_price;
        $has_variant = $product->M_product_variants->isNotEmpty();
        $link = $product->canonical;

        // Nếu sản phẩm có variant
        if ($has_variant) {
            // Giả sử $product->variant chứa danh sách biến thể (mảng hoặc object)
            // Ta sẽ tính giá nhỏ nhất & lớn nhất trong các biến thể
            $variant_prices = [];
            foreach ($product->M_product_variants as $v) {
                $variant_price = (float) $v->price;
                $variant_sale_price = (float) $v->sale_price;

                if ($variant_sale_price > 0 && $variant_sale_price < $variant_price) {
                    $variant_prices[] = $variant_sale_price;
                } else {
                    $variant_prices[] = $variant_price;
                }
            }

            $min_price = min($variant_prices);
            $max_price = max($variant_prices);

            if ($min_price == $max_price) {
                // Nếu giá tất cả variant giống nhau
                $price_html =
                    "<div class='product_price'><span>" .
                    convert_price($min_price, true) .
                    "đ</span></div>
                ";
            } else {
                // Có giá min–max
                $price_html =
                    "<div class='product_price'><span>" .
                    convert_price($min_price, true) .
                    'đ - ' .
                    convert_price($max_price, true) .
                    'đ</span></div>';
            }
        }
        // Nếu không có variant
        else {
            if ($sale_price > 0 && $sale_price < $price) {
                // Có giá khuyến mãi
                $price_html =
                    "<div class='product_price'><span>" .
                    convert_price($sale_price, true) .
                    "đ</span><span class='old_price'>" .
                    convert_price($price, true) .
                    'đ</span></div>';
            } elseif ($price == 0) {
                // Không có giá → Liên hệ
                $price_html = "
                    <div class='product_price'><span>Liên hệ</span></div>";
            } else {
                // Chỉ có giá thường
                $price_html = "<div class='product_price'><span>" . convert_price($price, true) . 'đ</span></div>';
            }
        }

        return $price_html;
    }
@endphp
