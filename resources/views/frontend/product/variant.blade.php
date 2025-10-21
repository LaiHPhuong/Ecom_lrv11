{{-- <div>
    <pre>variantList = {{ json_encode($data->M_product_variants, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
</div>

<div>
    <pre>attributeMap = {{ json_encode($data->const_attributeMap, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
</div> --}}

<script>
    const variantList = @json($data->M_product_variants) ?? [];
    const attributeMap = @json($data->const_attributeMap) ?? [];
</script>

<div class="wrapper_attribute">
    @foreach ($data->optionAttributes as $attrCat)
        <div class="attribute" data-category-id="{{ $attrCat->id }}">
            <div class="attribute_item">{{ $attrCat->name }}: <span></span></div>
            <div class="attribute_value">

                @foreach ($attrCat->attributes as $attr)
                    <a href="javascript:void(0);"
                        class="choose_attribute {{ $attrCat->id == 1 ? 'choose_attribute_color' : '' }}"
                        data-attribute-id="{{ $attr->id }}" data-attribute-canonical="{{ $attr->canonical }}">
                        @if ($attrCat->id == 1)
                            <span class="d-none">{{ $attr->name }}</span>
                            <img src="{{ $attr->avtColor ?? $attr->image }}" alt="{{ $attr->name }}">
                        @else
                            <span>{{ $attr->name }}</span>
                        @endif
                    </a>
                @endforeach

            </div>
        </div>
    @endforeach
</div>

<div class="variant_action">
    <div class="action_dtP">
        <!-- Số lượng đặt hàng -->
        <div class="quantity_dtP">
            <input value="-" class="qty_btn minusQuantity" type="button">
            <input type="text" name="quantity" value="1" min="1" pattern="[0-9]*" id="quantity"
                class="quantity">
            <input value="+" class="qty_btn plusQuantity" type="button">
        </div>

        <button class="addToCart add_cart" data-id="{{ $data->id }}">
            THÊM VÀO GIỎ
        </button>
    </div>

    <!-- Nút chức năng -->
    <button class="addToCart buy_now" data-id="{{ $data->id }}">
        MUA NGAY <br>
        <span>Giao hàng tận nơi hoặc nhận tại cửa hàng</span>
    </button>

    <div class="hotline_dtP">
        Gọi đặt mua
        <a href="tel: {{ $system['contact_phone'] }}">
            {{ $system['contact_phone'] }}
        </a> (8:00 - 21:00)
    </div>
</div>
