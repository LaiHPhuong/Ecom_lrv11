<footer>
    <div class="footer_main" style="background-image:url({{ asset('frontend/img/bg-footer.jpg') }});">
        <div class="container">
            <div class="row">

                <div class="col-lg-5 col-md-6 col-sm-12 col-12">
                    <div class="title_ftm">
                        Giới thiệu
                    </div>
                    <div class="content_ftm">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                        labore
                        et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                        ut
                        aliquip ex ea commodo consequat.
                        <a href="" title="Giới thiệu" class="link_content_ftm">
                            Xem thêm <i class="fa fa-long-arrow-right"></i>
                        </a>
                    </div>
                    <div class="social_ftm">
                        <a href="" title="Facebook" target="_blank" class="facebook">
                            <img src="{{ asset('frontend/img/icon-fb.png') }}" />
                        </a>
                        <a href="" title="Viber" target="_blank" class="viber">
                            <img src="{{ asset('frontend/img/icon-viber.png') }}" />
                        </a>
                        <a href="" title="Zalo" target="_blank" class="zalo">
                            <img src="{{ asset('frontend/img/icon-zalo.png') }}" />
                        </a>
                        <a href="" title="Phone" class="phone">
                            <img src="{{ asset('frontend/img/icon-phone.png') }}" />
                        </a>
                        <a href="" title="Phone" class="phone-office">
                            <img src="{{ asset('frontend/img/icon-phone-office.png') }}" />
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="title_ftm">
                        Quy trình bán hàng
                    </div>
                    <ul class="menu1_ftm">
                        @if ($v_menu['footer'] != [])
                            {!! $v_menu['footer'] !!}
                        @endif
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="form_ftm">
                        <div class="slogan_form">
                            Đăng ký email để nhận những thông tin mới nhất về các khuyến mãi, tin tức, sự kiện
                        </div>

                        <form action="" method="POST" enctype="multipart/form-data" class="form_sssendmail">
                            @csrf

                            <input type="mail" name="mail" placeholder="Email của bạn" class="form-control">

                            <button type="submit" class="btnSend">Gửi</button>
                        </form>
                    </div>

                    <div class="messmail_ftm">
                        <a href="" target="_blank" class="message_ftm">
                            <i class="fa fa fa-commenting-o"></i> Messenger
                        </a>
                        <a href="" title="info@bikelife.com.vn" class="email_ftm">
                            <i class="fa fa-envelope-o"></i> Email
                        </a>
                    </div>
                    <div class="bocongthuon_ftm">
                        <a href="" target="_blank">
                            <img src="{{ asset('frontend/img/bct.png') }}" />
                        </a>
                    </div>
                    <div class="statistic_ftm">
                        <span class="text_statistic_ftm">
                            ONLINE: <span>47</span>
                        </span>
                        -
                        <span class="text_statistic_ftm">
                            VISITORS: <span>23,441,016</span>
                        </span>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <hr>
                </div>

                <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                    <div class="infocty_ftm">
                        <ul>
                            <li>
                                <strong>
                                    {{ $system['homepage_company'] }}
                                </strong>
                            </li>
                            <li>
                                Địa chỉ: {{ $system['contact_address'] }}
                            </li>
                            <li>
                                Phone: {{ $system['contact_phone'] }}
                            </li>
                            <li>
                                Email: {{ $system['contact_email'] }}
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                    <ul class="menu2_ftm">
                        @if ($v_menu['footer-2'] != [])
                            {!! $v_menu['footer-2'] !!}
                        @endif
                    </ul>
                    <div class="copyright_ftm">
                        © <?php echo date('Y'); ?> {{ $system['homepage_company'] }}. Developed by <a
                            title="Thiết Kế Website Chuyên Nghiệp" href="" target="_blank"
                            rel="nofollow">PPDEV</a>.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="back-to-top">
        <i class="fa fa-angle-up"></i>
    </div>
</footer>
