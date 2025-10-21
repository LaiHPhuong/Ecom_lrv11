<li>
    <div class="info_Name">
        <span class="name">{{ $item->fullname }}</span>
        <span class="bought">
            <img src="{{ asset('frontend/img/icon-checkbuy.png') }}">
            Đã mua tại Cửa hàng
        </span>
    </div>
    <div class="info_Star">
        {{ printStars($item->score) }}
    </div>
    <div class="info_Descr">
        {{ strip_tags(html_entity_decode($item['description'])) }}
    </div>
    <div class="info_Img">
        @if ($item->album)
            @php
                $album = json_decode($item->album, true);
            @endphp
            @foreach ($album as $image)
                <img src="{{ $image }}" class="goToRSlideByAttID"
                    data-rtAtt="{{ generateUniqueId($item->id, $image) }}">
            @endforeach
        @endif

    </div>

    @if (isset($item->replies) && count($item->replies) > 0)
        <ul class="replies">
            @foreach ($item->replies as $val)
                @include('frontend.product.review.reply', ['val' => $val, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif

    <div class="info_Control">
        <div class="btn_like">
            <img src="{{ asset('frontend/img/icon-like.svg') }}"> Hữu ích
        </div>
        |
        <div class="btn_repply" data-idRepply="{{ $item->id }}">
            <img src="{{ asset('frontend/img/icon-repply.svg') }}"> Trả lời
        </div>
        |
        <div class="btn_datePublish">
            {{ demthoigian($item->created_at) }}
        </div>
    </div>
</li>
