@extends('frontend.layout')

@section('content')
    {{-- @if ($post != '') --}}
    @include('frontend.components.breadcrumb', [
        'modelLink' => 'PostCategory',
        'breadcrumb' => $breadcrumb,
    ])
    {{-- @endif --}}

    <div class="pageCatPost">

        <div class="container">

            <div class="row">
                <div class="col-md-4">

                    <div class="boxItemSidebar">
                        <h3>Tìm kiếm bài viết</h3>
                        <div class="formSearchPost">
                            <form action="{{ route('fepost.tim-kiem-bai-viet') }}" method="GET"
                                enctype="multipart/form-data">
                                <input type="text" name="keyword" placeholder="Nhập từ khóa..." class="form-control">
                                <button class="btn btn-primary">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    @if (!empty($allCatgory))
                        <div class="boxItemSidebar">
                            <h3>Chuyên mục</h3>
                            <div class="category_list">
                                <ul>
                                    @foreach ($allCatgory as $item)
                                        <li>
                                            <a href="{{ write_url($item->canonical, 'PostCategory') }}">
                                                <img src="{{ asset('frontend/img/sidebar_cat.svg') }}">
                                                {{ $item->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <div class="boxItemSidebar">
                        <h3>Theo dõi chúng tôi trên</h3>
                        <div class="listSocial_Sidebar">
                            <ul>
                                <li>
                                    <a href="" target="_blank">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/img/sidebar_fb.svg') }}">
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/img/sidebar_ins.svg') }}">
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/img/sidebar_tiktok.svg') }}">
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/img/sidebar_youtube.svg') }}">
                                        </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="" target="_blank">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/img/sidebar_x.svg') }}">
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">

                    <div class="pageListPost">
                        <div class="head_pageCatPost">
                            <h1>{{ $data->name }}</h1>
                        </div>

                        @if (!empty($data->post))
                            <div class="gridListPost">
                                @foreach ($data->post as $item)
                                    @include('frontend.components.postItem', ['post' => $item])
                                @endforeach
                            </div>

                            @include('frontend.components.pagination', ['model' => $data->post])
                        @else
                            <p>
                                Bài viết đang cập nhật, Vui lòng quay lại sau !
                            </p>
                        @endif
                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
