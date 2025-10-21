@extends('frontend.layout')

@section('content')
    <div class="account_wrapper">

        <div class="container">
            <div class="row">

                <div class="col-lg-12">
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

                    <div class="login-card">
                        <h3>Đăng Nhập</h3>
                        <form action="{{ route('fe.auth.customer.dologin') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="Nhập email">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu</label>
                                <input type="password" name="password" class="form-control" id="password"
                                    placeholder="Nhập mật khẩu">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label" for="remember">Ghi nhớ</label>
                                </div>
                                <a href="{{ route('fe.auth.customer.password.forgot') }}"
                                    class="text-decoration-none text-small">
                                    Quên mật khẩu?
                                </a>
                            </div>
                            <button type="submit" class="btn btn-custom w-100 text-white">Đăng nhập</button>
                        </form>
                        <div class="text-center mt-3 text-small">
                            Chưa có tài khoản? <a href="{{ route('fe.auth.customer.register') }}">Đăng ký</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
