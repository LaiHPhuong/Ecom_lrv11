@if (isset($product->name))

    @php
        $name = $product->name;
        $link = $product->canonical;
        $image = $product->image;

        $price_html = getPriceHTML($product);
        $percent_html = getPercentHTML($product);
    @endphp

    <div class="itemproduct">
        @if ($percent_html != '')
            {!! $percent_html !!}
        @endif
        <div class="img_itemproduct">
            <a href="{{ write_url($link, 'Product') }}">
                <img src="{{ $image ? $image : 'frontend/img/image-600x600.jpg' }}" alt="{{ $name }}">
            </a>
        </div>
        <div class="content_itemproduct">
            <h2>
                <a href="{{ write_url($link, 'Product') }}">
                    {{ $name }}
                </a>
            </h2>

            <div class="card_itemproduct">
                {!! $price_html !!}
            </div>

            @if ($product->getReviewCount()['totalReview'] != 0)
                <div class="review_itemproduct">
                    <div class="allstar" data-star="{{ $product->getReviewCount()['totalScore'] }}">
                        @php
                            $totalScore = $product->getReviewCount()['totalScore'];
                            $maxStars = 5; // Tối đa 5 sao

                            // Tính số sao đầy đủ
                            $fullStars = floor($totalScore);

                            // Kiểm tra nếu có sao nửa
                            $halfStar = $totalScore - $fullStars >= 0.5;

                            // Tính số sao trống
                            $emptyStars = $maxStars - $fullStars - ($halfStar ? 1 : 0);

                            // Thêm các sao đầy đủ
                            for ($i = 0; $i < $fullStars; $i++) {
                                echo '<i class="iconcmt_allstar" style="background-image: url(' .
                                    asset('frontend/img/icon_allstar.png') .
                                    ');"></i>';
                            }

                            // Thêm sao nửa nếu cần
                            if ($halfStar) {
                                echo '<i class="iconcmt_allhalfstar" style="background-image: url(' .
                                    asset('frontend/img/icon_allstar.png') .
                                    ');"></i>';
                            }

                            // Thêm sao trống
                            for ($j = 0; $j < $emptyStars; $j++) {
                                echo '<i class="iconcmt_allunstar" style="background-image: url(' .
                                    asset('frontend/img/icon_allstar.png') .
                                    ');"></i>';
                            }
                        @endphp
                    </div>
                    <span>({{ $product->getReviewCount()['totalReview'] }})</span>
                </div>
            @endif

        </div>
    </div>
@endif
