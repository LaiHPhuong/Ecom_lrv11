@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<div class="row mar_pad_30">

    <div class="col-lg-12">

        <div class="ibox-content">

            <form action="{{ route('slide.destroy', $data->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('DELETE')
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

                <div class="row">

                    <div class="col-lg-8">

                        <div class="form-group">
                            <label>Họ tên</label>
                            <input type="text" name="name" placeholder="Họ tên"
                                value="{{ old('name', $data->name ?? '') }}" class="form-control" disabled>
                        </div>


                        <div style="margin-bottom: 15px;">
                            Bạn đang muốn xóa: {{ $data->name }} <br>
                            <span style="color: red">
                                Lưu ý: Không thể khôi phục sau khi xóa. Hãy chắc chắn bạn muốn thực hiện
                                chức năng này !
                            </span>
                        </div>

                        <button class="btn btn-danger" name="send">
                            <i class="fa fa-trash"></i> Xóa
                        </button>

                    </div>

                    <div class="col-lg-4">



                    </div>

                </div>

            </form>

        </div>
    </div>

</div>
