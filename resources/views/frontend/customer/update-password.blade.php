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
                </div>

                <div class="col-lg-12">

                    <div class="formAccount" style="min-height:auto">
                        <div class="forgotPassword_container">
                            <form action="{{ route('fe.auth.customer.change.password', $email) }}" method="post">
                                @csrf
                                <h1>
                                    Thay đổi mật khẩu
                                </h1>
                                <p>
                                    Quản lý thông tin hồ sơ để bảo mật tài khoản
                                    <br>
                                    Nhập đầy đủ thông tin dể tiến hành thay đổi mật khẩu
                                </p>
                                <input type="password" class="input-text" name="password" placeholder="Mật khẩu">
                                <input type="password" class="input-text" name="re_password"
                                    placeholder="Nhập lại mật khẩu">

                                <button>Đổi mật khẩu</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
