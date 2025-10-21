tôi có các bảng mô tả như vầy, hướng dẫn làm frontend đổ dữ liệu để chọn các option
vào sản phẩm, show các option,
- Màu sắc: 
	"Đỏ" - "Vàng"
- Size
	"Size S" - "Size M" 
... vân.. vân

Đặc biệt có check số lượng tồn kho của từng variant (quantity)

products
- id
- name
- description
- ...

attribute_categorys (các thuộc tính như Màu sắc, Size, Dung lượng...)
- id
- name (vd: "Màu sắc", "Size")

attributes (giá trị của từng thuộc tính)
- id
- attribute_category_id
- name (vd: "Đỏ", "L", "64GB")

product_variants (các biến thể thực tế)
- id
- product_id
- sku
- price
- sale_price
- quantity
- image
- ...

product_variants_attribute (mỗi giá trị thuộc tính của 1 biến thể)
- id
- product_variant_id
- attribute_id

$product->attributeCategory

Illuminate\Support\Collection {#822 ▼ // resources\views/backend/product/variant-update.blade.php
  #items: array:2 [▼
    0 => 3
    1 => 4
  ]
  #escapeWhenCastingToString: false
}

$product->attribute (mảng có key là attributeCategory value là attribute )

array:2 [▼ // resources\views/backend/product/variant-update.blade.php
  3 => array:2 [▼
    0 => 10
    1 => 11
  ]
  4 => array:2 [▼
    0 => 8
    1 => 8
  ]
]

$product->variant ( dữ liêu variant đã được dịch)
or
$product->M_product_variants

array:8 [▼ // resources\views/backend/product/variant-update.blade.php
  "price" => array:2 [▼
    0 => 1500000
    1 => 2000000
  ]
  "saleprice" => array:2 [▶]
  "quantity" => array:2 [▶]
  "sku" => array:2 [▶]
  "file" => array:2 [▶]
  "urlfile" => array:2 [▼
    0 => null
    1 => null
  ]
  "barcode" => array:2 [▼
    0 => ""
    1 => ""
  ]
  "album" => array:2 [▼
    0 => "/uploads/image/product/dh-ts-prx-white-1.jpg,/uploads/image/product/dh-ts-prx-white-2.jpg,/uploads/image/product/dh-ts-prx-white-3.jpg"
    1 => "/uploads/image/product/tissot_le_locle_powermatic_80_black.jpg"
  ]
]


✅ 1. Dữ liệu JSON từ backend
blade
Sao chép
Chỉnh sửa
<script>
const variantList = [
    {
        id: 1,
        attributes: [7, 10], // Đỏ + Size S
        sku: 'SP-001',
        price: 1500000,
        quantity: 10
    },
    {
        id: 2,
        attributes: [7, 11], // Đỏ + Size M
        sku: 'SP-002',
        price: 1550000,
        quantity: 0
    },
    {
        id: 3,
        attributes: [3, 10], // Vàng + Size S
        sku: 'SP-003',
        price: 1600000,
        quantity: 5
    },
    {
        id: 4,
        attributes: [3, 11], // Vàng + Size M
        sku: 'SP-004',
        price: 1650000,
        quantity: 3
    }
];

// Mapping attribute_id → attribute info
const attributeMap = {
    3: { id: 3, name: 'Vàng', category_id: 1 },
    7: { id: 7, name: 'Đỏ', category_id: 1 },
    10: { id: 10, name: 'Size S', category_id: 2 },
    11: { id: 11, name: 'Size M', category_id: 2 }
};
</script>


✅ 1. Tạo variantList từ $product->M_product_variants, thêm : attributes: [3, 11], // Vàng + Size M

✅ 2. Tạo attributeMap từ $product->attribute
    Bạn nói $product->attribute có dạng:

    [
        3 => [10, 11],  // category_id => [attribute_id]
        4 => [8, 9]     // ...
    ]

    có dạng:

    3: { id: 3, name: 'Vàng', category_id: 1 },
    7: { id: 7, name: 'Đỏ', category_id: 1 },

✅ 3. 