@extends('frontend.layout')

@section('content')
    {{-- @if ($post != '') --}}
    @include('frontend.components.breadcrumb', [
        'modelLink' => 'ProductCategory',
        'breadcrumb' => $breadcrumb,
    ])
    {{-- @endif --}}

    <div class="pageCatProduct">

        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="filterWraper">
                        <div class="headfilterWraper">
                            Tìm kiếm sản phẩm
                        </div>
                        @include('frontend.productcategory.filter', ['data' => $data])
                    </div>

                    <div class="pageListProduct">
                        <div class="head_pageCatProduct">
                            <h1>{{ $data->name }}</h1>

                            <div class="total_product">
                                @if (isset($data->products) && is_object($data->products))
                                    Hiển thị <span>{{ $data->products->count() }}</span> trong
                                    {{ $data->products->total() }}
                                    kết quả
                                @endif
                            </div>
                        </div>

                        @if (!empty($data->products))
                            <div id="itemProduct">
                                <div class="gridListProduct">
                                    @foreach ($data->products as $item)
                                        @include('frontend.components.productItem', ['product' => $item])
                                    @endforeach
                                </div>

                                @include('frontend.components.pagination', ['model' => $data->products])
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
