<div class="listItemPost">
    <div class="img_listItemPost">
        <a href="{{ write_url($post->canonical, 'Post') }}">
            <img src="{{ asset($post->image ?? 'frontend/img/no-image.jpg') }}" alt="{{ $post->name }}">
        </a>
    </div>
    <div class="info_listItemPost">
        @if ($post->M_posts_category_post)
            <div class="cat_listItemPost">
                <img src="{{ asset('frontend/img/cat.svg') }}" alt="">
                @foreach ($post->M_posts_category_post as $val)
                    <a href="{{ write_url($val->canonical, 'PostCategory') }}">
                        {{ $val->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <h4>
            <a href="{{ write_url($post->canonical, 'Post') }}">
                {{ $post->name }}
            </a>
        </h4>
        <div class="descr_listItemPost">
            {{ limit_words($post->description ?? $post->content, 20) }}
        </div>

        <div class="meta_listItemPost">
            <span>
                <img src="{{ asset('frontend/img/date.svg') }}" alt="">
                {{ convertDateTime($post->created_at, 'd/m/Y') }}
            </span>
            <span>
                <img src="{{ asset('frontend/img/like.svg') }}" alt="">
                6551 lượt xem
            </span>
        </div>
    </div>
</div>
