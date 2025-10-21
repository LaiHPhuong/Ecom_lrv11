@extends('frontend.layout')

@section('content')

    <div class="boxBreadcrumb_main">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="breadcrumb_main" itemscope="" itemtype="https://schema.org/BreadcrumbList">
                        <div class="breadcrumb" itemscope="" itemprop="itemListElement"
                            itemtype="https://schema.org/ListItem">
                            <a href="." itemprop="item">
                                <span itemprop="name">
                                    Trang chủ
                                </span>
                            </a>
                            <meta itemprop="position" content="1">
                        </div>

                        <div class="breadcrumb" itemscope="" itemprop="itemListElement"
                            itemtype="https://schema.org/ListItem">
                            <span class="dautron"></span>
                            <a href="{{ route('fepost.tim-kiem-bai-viet') }}" itemprop="item">
                                <span itemprop="name">
                                    Tìm kiếm bài viết
                                </span>
                            </a>
                            <meta itemprop="position" content="2">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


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
                            <h1>Tìm kiếm từ khóa: {{ request('keyword') }}</h1>
                        </div>

                        @if (!empty($data))
                            <div class="gridListPost">
                                @foreach ($data as $item)
                                    @include('frontend.components.postItem', ['post' => $item])
                                @endforeach
                            </div>

                            <div class="wrapper_pagination">
                                @include('frontend.components.pagination', ['model' => $data])
                            </div>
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
