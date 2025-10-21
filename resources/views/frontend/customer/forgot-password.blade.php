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


                    <div class="forgotPassword_container">
                        <form action="{{ route('fe.auth.customer.password.verifyemail') }}" method="GET">
                            @csrf
                            <h1>
                                Quên mật khẩu
                            </h1>
                            <p>
                                Nhập địa chỉ email của bạn và mật khẩu của bạn sẽ được đặt lại và gửi qua email cho bạn.
                            </p>
                            <div class="mb-3">
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="Email"
                                    class="form-control" />
                            </div>
                            <button type="submit" class="btn btn-custom text-white">
                                Gửi mật khẩu mới
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
