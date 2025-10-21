@extends('frontend.layout')

@section('content')
    <div class="account_wrapper">

        <div class="container">
            <div class="row">

                <div class="col-lg-12">

                    <div class="register-card">


                        <h3>Đăng Ký</h3>
                        <form action="{{ route('fe.auth.customer.registerAccount') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Họ và tên</label>
                                <input type="text" class="form-control" id="fullname" placeholder="Nhập họ và tên"
                                    name="name" value="{{ old('name') }}">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="Nhập email"
                                    name="email" value="{{ old('email') }}">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu</label>
                                <input type="password" class="form-control" id="password" placeholder="Tạo mật khẩu"
                                    name="password">
                            </div>
                            <div class="mb-3">
                                <label for="confirm-password" class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" class="form-control" id="confirm-password"
                                    placeholder="Nhập lại mật khẩu" name="re_password">
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="agree">
                                <label class="form-check-label text-small" for="agree">
                                    Tôi đồng ý với <a href="#">Điều khoản & Chính sách</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-custom w-100 text-white">Đăng ký</button>
                        </form>

                        <!-- hiện tất cả lỗi validation trả về -->
                        @if ($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="text-center mt-3 text-small">
                            Đã có tài khoản? <a href="{{ route('fe.auth.customer.login') }}">Đăng nhập</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
