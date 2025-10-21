@php
    $res_attributeCategory = old('attributeCategory') ?? ($data->attributeCategory ?? []);
    $res_attribute = old('attribute') ?? ($data->groupedIdAttribute ?? []);
    $res_variant = old('variant') ?? ($data->variant ?? []);
@endphp

<div class="mb-3">

    <div class="titlehead_boxvariant">
        <h5>
            Sản phẩm có nhiều phiên bản
        </h5>
        <div>
            Cho phép bạn bán các phiên bản khác nhau của sản phẩm, ví dụ: quần, áo thì có <span>màu sắc, kích
                thước</span> khác nhau. <br>Mỗi phiên bản sẽ là 1 dòng trong mục danh sách phiên bản phía dưới.
        </div>
    </div>

    <div class="variant_checkbox">
        <input type="checkbox" value="1" name="accept" id="variantCheckbox"
            {{ old('accept') == 1 || count($res_attributeCategory) > 0 ? 'checked' : '' }}>
        <label for="variantCheckbox" class="turnOnVariant">
            Sản phẩm có nhiều biến thể. Ví dụ như khác nhau về màu sắc, kích thước, chất liệu...
        </label>
    </div>

    <div class="variant_wrapper {{ old('accept') == 1 || count($res_attributeCategory) > 0 ? '' : 'd-none' }}">

        <div class="variant_container">
            <div class="col_attribute">
                <div class="attribute_title">
                    Chọn thuộc tính
                </div>
            </div>

            <div class="col_attribute">
                <div class="attribute_title">
                    Chọn giá trị của thuộc tính(nhập 2 từ khóa để tìm kiếm)
                </div>
            </div>
        </div>

        <div class="variant_boby">

            {{-- giữ lại thông tin khi submit product không thành công --}}
            @if ($res_attributeCategory)
                {{-- {{ dd(old('attributeCategory')) }} --}}
                @foreach ($res_attributeCategory as $keyAttrCat => $valAttrCat)
                    <div class="variant_item">
                        <div class="attribute_category">
                            <select class="form-control choose_attribute niceSelect" name="attributeCategory[]">
                                <option data-display="Chọn nhóm thuộc tính" value="">Chọn nhóm thuộc tính</option>
                                @foreach ($attributeCategory as $key => $value)
                                    <option {{ $valAttrCat == $value->id ? 'selected' : '' }}
                                        value="{{ $value->id }}">
                                        {{ $value->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="attribute_value">
                            <select class="selectVariant variant_{{ $valAttrCat }} form-control"
                                name="attribute[{{ $valAttrCat }}][]" multiple
                                data-catid="{{ $valAttrCat }}"></select>
                        </div>
                        <button class="btn btn-danger remove_attribute"><i class="ri-delete-bin-line"></i></button>
                    </div>
                @endforeach
            @endif
            {{-- END giữ lại thông tin khi submit product không thành công --}}

        </div>

        <div class="variant_footer">
            <div class="add_variant">
                Thêm biến thể mới
            </div>
        </div>

    </div>

</div>

<div class="mb-3 boxlist_variant {{ old('accept') == 1 || count($res_variant) > 0 ? '' : 'd-none' }}">

    <div class="titlehead_boxvariant">
        <h5>
            Danh sách phiên bản
        </h5>
    </div>

    <div class="table-responsive">
        <table class="table table-striped variantTable">
            <thead>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

</div>
@php
    $attributeCategory_array = [];
    foreach ($attributeCategory as $key => $item) {
        $attributeCategory_array[] = [
            'id' => $item->id,
            'name' => $item->name,
        ];
    }
    //dd($attributeCategory_array);
@endphp
<script>
    // sử dung json trong js 'A còng'json
    var attributeCategory = @json($attributeCategory_array);

    // Lấy lại thuộc tính để gửi vào hàm giữ dữ liệu khi submit form
    var attribute =
        '{{ base64_encode(json_encode($res_attribute)) }}';

    // Lấy lại biến thể để gửi vào hàm giữ dữ liệu khi submit form
    var variant =
        '{{ base64_encode(json_encode($res_variant)) }}';
</script>

<div class="mb-3 box_uploadAvtColor">

    <div class="th_uploadAvtColor">
        <h5>
            Ảnh đại diện cho thuộc tính Màu sắc - color
        </h5>
    </div>

    <div class="td_uploadAvtColor">
        <ul>

        </ul>
    </div>

</div>

@php
    // Mảng mới
    $avtColor = [
        'id' => [],
        'image' => [],
        'name' => [],
    ];

    if ($data->avtColor) {
        foreach ($data->avtColor as $id => $colorData) {
            // Đổi tên $data thành $colorData
            $avtColor['id'][] = (string) $id;
            $avtColor['image'][] = $colorData['image']; // Dùng $colorData
            $avtColor['name'][] = $colorData['name']; // Dùng $colorData
        }
    }
@endphp

<script>
    // Lấy lại ảnh đại diện cho Màu sắc
    var avtColor = '{{ old('avtColor', $avtColor) ? base64_encode(json_encode(old('avtColor') ?? $avtColor)) : '' }}';
</script>

{{-- @if ($data->avtColor)
    {{ dd($avtColor) }}
@endif --}}
