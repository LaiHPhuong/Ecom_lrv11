@extends('frontend.layout')

@section('content')
    {{-- @if ($post != '') --}}
    @include('frontend.components.breadcrumb', [
        'modelLink' => 'ProductCategory',
        'breadcrumb' => $breadcrumb,
    ])
    {{-- @endif --}}

    <div class="product_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="productDetail_wrapper">
                        <div class="pdw_right">
                            <div id="gallery_Product">

                                <!-- ds hình ảnh -->
                                @php
                                    $album = json_decode($data->album);
                                @endphp
                                <div class="thumbnailProduct">
                                    @if ($data->image)
                                        <div class="thumbnail">
                                            <img src="{{ $data->image }}">
                                        </div>
                                    @endif
                                    @if (isset($album))
                                        @foreach ($album as $val)
                                            <div class="thumbnail">
                                                <img src="{{ $val }}">
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <div class="galleryProduct">
                                    @if ($data->image)
                                        <a class="fancybox-thumb" data-fancybox="fancyboxgalleryProduct"
                                            href="{{ $data->image }}" title="">
                                            <img src="{{ $data->image }}">
                                        </a>
                                    @endif
                                    @if (isset($album))
                                        @foreach ($album as $val)
                                            <a class="fancybox-thumb" data-fancybox="fancyboxgalleryProduct"
                                                href="{{ $val }}" title="">
                                                <img src="{{ $val }}">
                                            </a>
                                        @endforeach
                                    @endif
                                </div>

                            </div>

                            <!-- chia sẻ -->
                            {{-- @include('frontend.product.share') --}}
                        </div>

                        <div class="pdw_left">
                            <div class="detailProduct">
                                <h1 class="variant_name" data-name="{{ $data->name }}">
                                    {{ $data->name }}
                                </h1>

                                <span class="variant_stock"></span>

                                <div class="code_dtP">
                                    Mã sản phẩm: <span class="variant_sku">{{ $data->code }}</span>
                                </div>

                                <div class="price_dtP">
                                    {!! getPriceHTML_detail($data) !!}
                                </div>

                                <div class="promotion_dtP">
                                    <div class="head_promotion_dtP">
                                        <img src="{{ asset('frontend/img/icon-product-promotion.png') }}" width="22"
                                            height="22">
                                        KHUYẾN MÃI - ƯU ĐÃI
                                    </div>
                                    <div class="box_promotion_dtP">
                                        <ul>
                                            <li>Miễn phí giao hàng toàn quốc</li>
                                            <li>Đổi hàng miễn phí trong vòng 15 ngày</li>
                                            <li>Ưu đãi thành viên lên đến 15%</li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Chọn thuộc tính -->
                                @if (is_array($data->variant) && count($data->variant) > 0)
                                    @include('frontend.product.variant')
                                @else
                                    @if ($data->price != 0)
                                        <div class="action_dtP">
                                            <!-- Số lượng đặt hàng -->
                                            <div class="quantity_dtP">
                                                <input value="-" class="qty_btn minusQuantity" type="button">
                                                <input type="text" name="quantity" value="1" min="1"
                                                    pattern="[0-9]*" id="quantity" class="quantity">
                                                <input value="+" class="qty_btn plusQuantity" type="button">
                                            </div>

                                            <button class="addToCart add_cart" data-id="{{ $data->id }}">
                                                THÊM VÀO GIỎ
                                            </button>
                                        </div>

                                        <!-- Nút chức năng -->
                                        <button class="addToCart buy_now" data-id="{{ $data->id }}">
                                            MUA NGAY <br>
                                            <span>Giao hàng tận nơi hoặc nhận tại cửa hàng</span>
                                        </button>

                                        <div class="hotline_dtP">
                                            Gọi đặt mua
                                            <a href="tel: {{ $system['contact_phone'] }}">
                                                {{ $system['contact_phone'] }}
                                            </a> (8:00 - 21:00)
                                        </div>
                                    @endif
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Thông tin sản phẩm -->
                    <div class="content_dtP">
                        <div class="th_content_dtP">
                            Mô tả sản phẩm
                        </div>
                        @if ($data->content)
                            <div class="article_content">
                                <div class="__content">
                                    {!! $data->content !!}
                                </div>
                                <div class="bg_article"></div>
                                <a href="javascript:void(0)" class="btn_article__content jsArticle">
                                    <span> <i class="fa fa-plus-circle"></i> Xem thêm</span>
                                </a>
                            </div>
                        @else
                            <div class="article_content">
                                Nội dung đang cập nhật !
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-12">
                    @include('frontend.product.review.index', ['review' => $review])
                </div>
            </div>

        </div>
    </div>

@endsection
