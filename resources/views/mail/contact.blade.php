<!DOCTYPE html>
<html>

<head>
    <style>
        .pagesuccess_wrapper {
            padding: 50px 0;
        }

        .width_pagesuccess {
            max-width: 800px;
            width: 100%;
            margin: auto;
        }

        .grid_info {
            display: flex;
            margin-bottom: 2px;
        }

        .grid_info div:nth-child(1) {
            width: 160px;
            margin-left: 10px
        }
    </style>
</head>

<body>
    <div class="pagesuccess_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="width_pagesuccess">

                        <div class="info_pagesuccess">
                            <div class="__th" style="text-align: center;">
                                Thông tin liên hệ từ website
                                <br>
                                ******
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Họ tên: </strong>
                                </div>
                                <div>
                                    {{ $data['insert']->fullname }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Số điện thoại: </strong>
                                </div>
                                <div>
                                    {{ $data['insert']->phone }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Email: </strong>
                                </div>
                                <div>
                                    {{ $data['insert']->email }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Địa chỉ: </strong>
                                </div>
                                <div>
                                    {{ $data['insert']->address }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Ghi chú: </strong>
                                </div>
                                <div>
                                    {{ $data['insert']->description }}
                                </div>
                            </div>

                        </div>

                        <div style="margin:0;padding:0;margin-bottom:20px;line-height:18px">
                            Mọi thắc mắc về đơn hàng, bạn vui lòng liên hệ trực tiếp với chúng tôi để được tư vấn.
                            <br>
                            Trân trọng cám ơn quý khách,
                            <br>
                            Ban Quản Trị Website
                        </div>

                        <div style="text-align:left;border-top:1px dotted #555">
                            <p style="margin:0;padding:10px 0 0 0;margin-bottom:10px;line-height:18px">
                                Copyright © <?php echo date('Y'); ?>. All Right Reserved.<br> Thành Phố Hồ Chí Minh<br>
                            </p>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
</body>

</html>
