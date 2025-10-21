@extends('frontend.layout')

@section('content')
    {{-- @if ($post != '') --}}
    @include('frontend.components.breadcrumb', [
        'modelLink' => 'PostCategory',
        'breadcrumb' => $breadcrumb,
    ])
    {{-- @endif --}}
    <div class="pagePost">

        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="shareDetail">
                        <div class="n_shareDetail">Chia sẻ</div>
                        <ul>
                            <li>
                                <a href="javascript:void(0)" class="rounded">
                                    <img src="{{ asset('frontend/img/sidebar_fb.svg') }}">
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" class="rounded">
                                    <img src="{{ asset('frontend/img/sidebar_ins.svg') }}">
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)" class="rounded">
                                    <img src="{{ asset('frontend/img/sidebar_x.svg') }}">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-10">

                    <div class="detailPost">
                        <h1>
                            {{ $data->name }}
                        </h1>
                        <div class="meta_detailPost">
                            <span>
                                <img src="{{ asset('frontend/img/date.svg') }}" alt="">
                                {{ convertDateTime($data->created_at, 'd/m/Y') }}
                            </span>
                            @if ($data->M_posts_category_post)
                                <span class="cat">
                                    <img src="{{ asset('frontend/img/cat.svg') }}" alt="">
                                    @foreach ($data->M_posts_category_post as $val)
                                        <a href="{{ write_url($val->canonical, 'PostCategory') }}">
                                            {{ $val->name }}
                                        </a>
                                    @endforeach
                                </span>
                            @endif
                            <span>
                                <img src="{{ asset('frontend/img/like.svg') }}" alt="">
                                6551 lượt xem
                            </span>
                        </div>
                        <div class="content_detailPost">
                            {!! $data->content !!}
                        </div>

                        <div class="end_detailPost d-none">
                            <img src="{{ asset('frontend/img/line_end_post.png') }}" alt="">
                        </div>
                    </div>


                    @if (!empty($data->related))
                        <div class="relatedDetailPost">

                            <h3 class="th_relatedDetailPost">
                                Bài viết liên quan
                            </h3>

                            <div class="gridRelatedPost">
                                @foreach ($data->related as $rela)
                                    <div class="listItemPost">
                                        <div class="img_listItemPost">
                                            <a href="{{ write_url($rela->canonical, 'Post') }}">
                                                <img src="{{ asset($rela->image ?? 'frontend/img/no-image.jpg') }}"
                                                    alt="{{ $rela->name }}">
                                            </a>
                                        </div>
                                        <div class="info_listItemPost">
                                            <h4>
                                                <a href="{{ write_url($rela->canonical, 'Post') }}">
                                                    {{ $rela->name }}
                                                </a>
                                            </h4>
                                            <div class="descr_listItemPost">
                                                {{ limit_words($rela->description ?? $rela->content, 20) }}
                                            </div>
                                            <div class="meta_listItemPost">
                                                <span>
                                                    <img src="{{ asset('frontend/img/date.svg') }}" alt="">
                                                    {{ convertDateTime($rela->created_at, 'd/m/Y') }}
                                                </span>
                                                @if ($rela->M_posts_category_post)
                                                    <span class="cat">
                                                        <img src="{{ asset('frontend/img/cat.svg') }}" alt="">
                                                        @foreach ($rela->M_posts_category_post as $val)
                                                            <a href="{{ write_url($val->canonical, 'PostCategory') }}">
                                                                {{ $val->name }}
                                                            </a>
                                                        @endforeach
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif


                </div>
            </div>
        </div>

    </div>
@endsection
