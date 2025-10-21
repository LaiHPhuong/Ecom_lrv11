@if ($review['reviewList']->isNotEmpty())
    @php
        // Lọc và đánh lại key
        $validImages = array_values(
            array_filter($review['imagesReivew'], function ($item) {
                return !empty($item['image']);
            }),
        );
    @endphp

    <!-- Đánh giá -->
    <div class="review_container">
        <div class="review_headding">
            Đánh giá {{ $data->name }}
        </div>

        <div class="review_statistic">
            <div class="review_averate">
                <div class="title_ra">Đánh giá trung bình</div>
                <div class="score_ra">{{ $review['totalScore'] }}/5</div>
                <div class="allstar_ra">

                </div>
                <div class="totalrate_ra">{{ $review['totalReview'] }} đánh giá</div>
            </div>
            <ul class="review_progress">
                @for ($i = 5; $i >= 1; $i--)
                    <li>
                        @php
                            $scoreKey = "score_$i";
                            $starPercent =
                                $review[$scoreKey] > 0 ? ($review[$scoreKey] / $review['totalScore']) * 100 : 0;
                        @endphp

                        <span class="t">{{ $i }} <i></i></span>
                        <div class="bgb">
                            <div class="bgb_in" style="width: {{ $starPercent }}%;"></div>
                        </div>
                        <span class="c">
                            <strong>{{ $review[$scoreKey] }}</strong> đánh giá
                        </span>
                    </li>
                @endfor
            </ul>
            <div class="review_btn">
                <div class="showInputRating">
                    Viết đánh giá
                </div>
            </div>
        </div>

        @if (isset($validImages) && !empty($validImages))
            @php
                // Lấy tối đa 5 ảnh đầu tiên
                $images = array_slice($validImages, 0, 5);
            @endphp

            <ul class="review_images">
                @foreach ($images as $key => $item)
                    @php
                        $count = $key + 1;
                    @endphp
                    <li class="PopupCommentImg @if ($count == 5) bgimg @endif"
                        data-count="{{ $count }}">
                        <img src="{{ $item['image'] }}" alt="">

                        @if ($count == 5 && count($validImages) > 5)
                            <p class="txt">Xem {{ count($validImages) }} ảnh từ khách hàng</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="review_filter">
            <div class="filter_left">
                <p class="filter_title">Lọc đánh giá</p>
                <ul class="filter_list" data-star="0" data-checked="0">
                    <li class="current">
                        Tất cả
                    </li>
                    <li>
                        5<i></i>
                    </li>
                    <li>
                        4<i></i>
                    </li>
                    <li>
                        3<i></i>
                    </li>
                    <li>
                        2<i></i>
                    </li>
                    <li>
                        1<i></i>
                    </li>
                </ul>

                <div class="filter_image" data-check="1">
                    <span class="tick_checkbox"></span>
                    <p>
                        Có hình ảnh
                        (<span id="nbcount">{{ $validImages ? count($validImages) : 0 }}</span>)
                    </p>
                </div>
            </div>
            <div class="filter_right">
                <div class="boxsort__click">
                    <p class="boxsort__click-show">
                        Xếp theo: <span>Mới nhất</span>
                    </p>
                    <ul class="boxsort__list" data-val="1">
                        <li data-val="1" class="active"><i></i>Mới nhất</li>
                        <li data-val="2" class=""><i></i>Đánh giá cao</li>
                        <li data-val="3"><i></i>Đánh giá thấp</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="review_boby">
            <div id="reviews">
                <ul class="review_list">
                    @foreach ($review['reviewList'] as $item)
                        @include('frontend.product.review.detail', ['item' => $item, 'level' => 0])
                    @endforeach
                </ul>
                @include('frontend.product.review.pagination', ['reviewList' => $review['reviewList']])
            </div>
        </div>
    </div>

    <!-- Popup xem hình ảnh đánh giá -->
    @if (isset($validImages) && !empty($validImages))
        <div class="opacity_reviewImages"></div>
        <div class="popup_reviewImages">
            <div class="prI_title">
                <div class="title_">
                    Đánh giá {{ $data->name }}
                </div>
                <span class="close_prI">
                    <img src="{{ asset('frontend/img/close_rate.svg') }}">
                </span>
            </div>
            <div class="prI_listImages">
                <div class="sliderImages_prI owl-carousel owl-theme">
                    @foreach ($validImages as $key => $item)
                        @php
                            $count = $key + 1;
                        @endphp
                        <div class="item_prI">
                            <div class="grid_">
                                <div class="img_">
                                    <img src="{{ $item['image'] }}" alt="">
                                </div>
                                <div class="info_">
                                    <div class="info_Name">
                                        <span class="name">{{ $item['name'] }}</span>
                                        <span class="bought">
                                            <img src="{{ asset('frontend/img/icon-checkbuy.png') }}">
                                            Đã mua tại Cửa hàng
                                        </span>
                                    </div>
                                    <div class="info_Star">
                                        {{ printStars($item['score']) }}
                                    </div>
                                    <div class="info_Descr">
                                        {{ strip_tags(html_entity_decode($item['description'])) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Popup xem tất cả hình ảnh đánh giá -->
        <div class="opacity_galleryImg"></div>
        <div class="popup_galleryImg">
            <div class="pgI_title">
                <div class="title_">
                    {{ count($validImages) }} ảnh từ khách hàng
                </div>
                <span class="close_pgI">
                    <img src="{{ asset('frontend/img/close_rate.svg') }}">
                </span>
            </div>

            <ul class="pgI_galleryImages">
                @foreach ($validImages as $key => $item)
                    @php
                        $count = $key + 1;
                    @endphp
                    <li class="PopupCommentImg rtAtt_{{ $item['idImage'] }}" data-count="{{ $count }}">
                        <div>
                            <img src="{{ $item['image'] }}" alt="">
                        </div>
                        <div class="gallery_rating">
                            {{ printStars($item['score']) }}
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@else
    <!-- Đánh giá chưa có-->
    <div class="wrapper_no_review">
        <div class="svg_star_no">
            <img src="{{ asset('frontend/img/star_no.svg') }}">
        </div>

        <div class="btn_star_no">
            <div class="summary_rate">
                <span>
                    Sản phẩm chưa có đánh giá, hãy trở thành người đầu <br>
                    tiên đánh giá sản phẩm này!
                </span>
            </div>

            <div class="showInputRating">
                Viết đánh giá
            </div>
        </div>
    </div>
@endif

<!-- Popup form đánh giá -->
<div class="opacity_formRate"></div>
<div class="popup_formRate">
    <div class="rating_title">
        <div class="title_">
            Viết đánh giá
        </div>
        <span class="close_rate">
            <img src="{{ asset('frontend/img/close_rate.svg') }}">
        </span>
    </div>

    <div class="rating_product">
        <div class="img">
            <img src="{{ $data->image }}">
        </div>
        <h3>
            {{ $data->name }}
        </h3>
    </div>

    <ul class="rating_star">
        <li data-val="1">
            <i class="icon_unstar"></i>
            <p data-val="1">Rất tệ</p>
        </li>
        <li data-val="2">
            <i class="icon_unstar"></i>
            <p data-val="2">Tệ</p>
        </li>
        <li data-val="3">
            <i class="icon_unstar"></i>
            <p data-val="3">Tạm ổn</p>
        </li>
        <li data-val="4">
            <i class="icon_unstar"></i>
            <p data-val="4" class="">Tốt</p>
        </li>
        <li data-val="5">
            <i class="icon_unstar"></i>
            <p data-val="5" class="">Rất tốt</p>
        </li>
    </ul>

    <form action="" method="post" enctype="multipart/form-data" id="rate_add_form" class="formRate">
        <div class="grid1_formRate">
            <textarea class="form-control" rows="3" name="description"
                placeholder="Chia sẻ cảm nhận về sản phẩm của bạn..."></textarea>
        </div>

        <div class="grid2_formRate">
            <input class="form-control" type="text" name="fullname" placeholder="Họ và tên">
            <input class="form-control" type="text" name="phone" placeholder="Số điện thoại">
        </div>

        <div class="wrapper_imageVideo">
            <span class="title_">
                Hình chụp thực tế sản phẩm
            </span>

            <div class="boxfile_">
                <label for="multiFiles" id="btn_uploadfile" class="btn_uploadfile">
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M13 25C19.6274 25 25 19.6274 25 13C25 6.37258 19.6274 1 13 1C6.37258 1 1 6.37258 1 13C1 19.6274 6.37258 25 13 25Z"
                            stroke="#175CD3" stroke-width="2" stroke-miterlimit="10"></path>
                        <path d="M8 13H18" stroke="#175CD3" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path d="M13 8V18" stroke="#175CD3" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </label>

                <div class="file_upload">

                </div>
            </div>

        </div>

        <input type="hidden" id="input_idproduct" name="product_id" value="{{ $data->id }}">
        <input type="hidden" id="input_star" name="score" value="">
        <input type="hidden" name="parent_id" value="0">

        <input type="file" multiple="multiple" data-max_length="3" accept="image/x-png, image/gif, image/jpeg"
            id="multiFiles" class="upload__inputfile" style="display: none;" />

        <div class="wrapper_submit">
            <span class="btn_closeRate">Hủy</span>
            <input type="submit" name="submit" class="btn_submitRate" value="Gửi đánh giá">
        </div>
    </form>
</div>

<!-- Popup form repply -->
<div class="opacity_formRepply"></div>
<div class="popup_formRepply">
    <div class="repply_title">
        <div class="title_">
            Trả lời <span></span>
        </div>
        <span class="close_repply">
            <img src="{{ asset('frontend/img/close_rate.svg') }}">
        </span>
    </div>

    <form action="" method="post" enctype="multipart/form-data" class="formRepply">
        <div class="grid1_formRepply">
            <textarea class="form-control" rows="3" name="description" placeholder="Viết bình luận của bạn"></textarea>
        </div>

        <div class="grid2_formRepply">
            <input class="form-control" type="text" name="fullname" placeholder="Họ và tên">
            <input class="form-control" type="text" name="phone" placeholder="Số điện thoại">
        </div>

        <input type="hidden" id="input_idproduct" name="product_id" value="{{ $data->id }}">
        <input type="hidden" name="idRepply" value="">

        <div class="wrapper_submit">
            <span class="btn_closeRepply close_repply">Hủy</span>
            <input type="submit" name="submit" class="btn_submitRepply" value="Gửi đánh giá">
        </div>
    </form>
</div>

<input type="hidden" id="product_id" value="{{ $data->id }}">
