@extends('frontend.layout')

@section('content')
    <div class="boxbreadcrumb">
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


                        <span>
                            <i class="fa fa-angle-right"></i>
                        </span>

                        <div class="breadcrumb" itemscope="" itemprop="itemListElement"
                            itemtype="https://schema.org/ListItem">
                            <a href="{{ route('fecontact.index') }}" itemprop="item">
                                <span itemprop="name">
                                    Liên hệ
                                </span>
                            </a>
                            <meta itemprop="position" content="0}">
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="contact_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="th_pagecontact">
                        Thông tin liên hệ
                    </h1>
                </div>

                <div class="col-lg-6">
                    <ul class="info_pagecontact">
                        <li>
                            <b>{{ $system['homepage_company'] }}</b>
                        </li>
                        <li>
                            <b>Địa chỉ:</b> {{ $system['contact_address'] }}
                        </li>
                        <li>
                            <b>SĐT:</b> {{ $system['contact_phone'] }}
                        </li>
                        <li>
                            <b>Email:</b> {{ $system['contact_email'] }}
                        </li>
                        <li style="margin-top: 15px;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.772121472548!2d106.63212767457463!3d10.752038059644057!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752e812a3af115%3A0x4d8e49045cbe260!2zNDI1IMSQLiBOZ3V54buFbiBWxINuIEx1w7RuZywgUGjGsOG7nW5nIDEyLCBRdeG6rW4gNiwgSOG7kyBDaMOtIE1pbmggNzAwMDAwLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1723778565847!5m2!1svi!2s"
                                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <form action="{{ route('fecontact.store') }}" method="post">
                        @csrf
                        <!-- hiện tất cả lỗi validation trả về -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="form_pagecontact">
                            <div class="grid1_pagecontact">
                                <input class="form-control" type="text" name="fullname" placeholder="Họ và tên"
                                    value="">
                            </div>
                            <div class="grid2_pagecontact">
                                <input class="form-control" type="text" name="email" placeholder="Email"
                                    value="">
                                <input class="form-control" type="text" name="phone" placeholder="Số điện thoại"
                                    value="">
                            </div>
                            <div class="grid1_pagecontact">
                                <input class="form-control" type="text" name="address" placeholder="Địa chỉ"
                                    value="">
                            </div>

                            <div class="grid1_pagecontact">
                                <textarea class="form-control" rows="5" name="description" placeholder="Ghi chú thêm"></textarea>
                            </div>

                            <button type="submit" value="create" name="create" class="submitcontact">
                                Gửi liên hệ
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
