<?php


// Cấu hình thanh toán VNPAY
if(!function_exists('vnpayConfig')){
    function vnpayConfig(array $attributeId = []){
        return [
            'vnp_Url' => 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html',
            'vnp_Returnurl' => write_url('vnpay_return'),
            'vnp_TmnCode' => 'E72HMNP1',
            'vnp_HashSecret' => 'LVVZLGKBJ7O7J1TPUIRC6SRSMQCZMH26',
            'vnp_apiUrl' => 'http://sandbox.vnpayment.vn/merchant_webapi/merchant.html',
            'apiUrl' => 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction'
        ];
    }
}

// Cấu hình thanh toán MOMO
if(!function_exists('momoConfig')){
    function momoConfig(array $attributeId = []){
        return [
            'endpoint' => 'https://test-payment.momo.vn/v2/gateway/api/create',
            'partnerCode' => 'MOMOBKUN20180529',
            'accessKey' => 'klm05TvNBzhg7h7j',
            'secretKey' => 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa',
            'redirectUrl' => write_url('momo_return'),
            'ipnUrl' => write_url('momo_ipn'),
        ];
    }
}


// Đệ quy làm lại mảng data có cấp cha con 
if (!function_exists('recursive_menu')) {
    function recursive_menu($data, $parentId = 0){
        $temp = [];
        if(!is_null($data) && count($data)){
            foreach($data as $key => $val){ 
                
                if($val->parent_id == $parentId){
                    $temp[] = [
                        'item' => $val,
                        'children' => recursive_menu($data, $val->id),
                    ];
                }
            }
        }
        return $temp;
    }
}

// ĐỆ QUY đổ html theo mảng
if (!function_exists('recursive_renderHtmlMenu')) {
    function recursive_renderHtmlMenu($data, $langId) {
        $html = "";
        if (count($data)) {
            foreach ($data as $val) {
                $itemId   = $val['item']->id;
                $itemName = $val['item']->name ?? '';
                $itemCanonical = $val['item']->canonical ?? '';
                $itemModel = $val['item']->model ?? '';

                $tempId = 'tmp_lang_'.$langId.'_id_'.$itemId;

                $html .= "<li class='dd-item' data-id='".$tempId."'>";

                $html .= "<div class='dd-handle'>";
                $html .= "<span class='_t'> ".$itemName." </span>";
                $html .= "</div>";

                $html .= '<div class="functionMenu">
                            <div class="edit_functionMenu" data-editing="false">
                                <i class="ri-pencil-line"></i>
                            </div>
                            <div class="del_functionMenu">
                                <i class="ri-delete-bin-line"></i>
                            </div>
                        </div>';

                // hidden inputs
                $html .= '<div class="d-none itemMenuData">
                            <input class="input_name" type="text" name="translations['.$langId.']['.$tempId.'][name]" value="'.$itemName.'">
                            <input class="input_canonical" type="text" name="translations['.$langId.']['.$tempId.'][canonical]" value="'.$itemCanonical.'">
                            <input class="input_model" type="text" name="translations['.$langId.']['.$tempId.'][model]" value="'.$itemModel.'">
                        </div>';

                if (count($val['children'])) {
                    $html .= "<ol class='dd-list'>";
                    $html .= recursive_renderHtmlMenu($val['children'], $langId);
                    $html .= "</ol>";
                }

                $html .= "</li>";
            }
        }
        return $html;
    }
}

// Đệ quy html frontend menu
if(!function_exists('frontend_recursive_menu')){
    function frontend_recursive_menu(array $data = [], int $parentId = 0, int $count = 1){
        $html = '';
        if(isset($data) && !is_null($data) && count($data)){
            
                foreach($data as $key => $val){
                    
                        $name = $val['item']->name;
                        $canonical = $val['item']->canonical;
                        $model = $val['item']->model;
                        $link = write_url($canonical, $model, true);
                        
                        $ulClass = ($count >= 1) ? 'menu_level__'.($count + 1) : '';
                        $html .= '<li class="'.(($count == 1 && count($val['children'])) ? 'children' : '').'">';
                            $html .= '<a href="'.(($name == 'Trang chủ') ? '.' : $link).'" title="'.$name.'">';
                                $html .= $name;

                                if(count($val['children'])){
                                    $html .= '<div class="icon_show"><i class="fa fa-angle-down"></i></div>';
                                }
                            $html .= '</a>';

                            if(count($val['children'])){
                                
                                $html .= '<ul class="submenu '.$ulClass.'">';
                                        $html .= frontend_recursive_menu($val['children'], $val['item']->parent_id,  $count + 1);
                                $html .= '</ul>';

                            }
                        $html .= '</li>';
                    
                }
                return $html;
        
        }
        return $data;
       
    }
}

// chuyển đổi giá $flag = true 300000 => 300.000 và ngược lại
if(!function_exists('convert_price')){
    function convert_price(mixed $price = '', $flag = false){
        if($price === null) return 0;
        return ($flag === false) ? str_replace('.','', $price) : number_format($price, 0, ',', '.');
    }
}

// chuyển đổi 2024-06-11 20:04:00 thành 11/06/2024 20:04 ++++ sử dụng convertDateTime($item->startDate)
if(!function_exists('convertDateTime')){
    function convertDateTime(string $date = '', string $format = 'd/m/Y H:i', string $inputDateFormat = 'Y-m-d H:i:s'){
       $carbonDate = \Carbon\Carbon::createFromFormat($inputDateFormat, $date);
       return $carbonDate->format($format);
    }
}

// Lấy giá ra frontend
if(!function_exists('getPriceHTML')){
    function getPriceHTML($product = null)
    {
        $price = (float)$product->price;
        $sale_price = (float)$product->sale_price;
        $has_variant = $product->M_product_variants->isNotEmpty();
        $link = $product->canonical;

        // Nếu sản phẩm có variant
        if ($has_variant) {
            // Giả sử $product->variant chứa danh sách biến thể (mảng hoặc object)
            // Ta sẽ tính giá nhỏ nhất & lớn nhất trong các biến thể
            $variant_prices = [];
            foreach ($product->M_product_variants as $v) {
                $variant_price = (float)$v->price;
                $variant_sale_price = (float)$v->sale_price;
                
                if ($variant_sale_price > 0 && $variant_sale_price < $variant_price) {
                    $variant_prices[] = $variant_sale_price;
                } else {
                    $variant_prices[] = $variant_price;
                }
            }

            $min_price = min($variant_prices);
            $max_price = max($variant_prices);

            if ($min_price == $max_price) {
                // Nếu giá tất cả variant giống nhau
                $price_html = "
                    <div class='product_price'>
                        <span>" . convert_price($min_price, true) . "đ</span>
                    </div>
                    <a href='" . write_url($link, 'Product') . "' class='variant'>
                        <i class='fa fa-eye'></i>
                    </a>
                ";
            } else {
                // Có giá min–max
                $price_html = "
                    <div class='product_price'>
                        <span>" . convert_price($min_price, true) . "đ - " . convert_price($max_price, true) . "đ</span>
                    </div>
                    <a href='" . write_url($link, 'Product') . "' class='variant'>
                        <i class='fa fa-eye'></i>
                    </a>
                ";
            }
        }
        // Nếu không có variant
        else {
            if ($sale_price > 0 && $sale_price < $price) {
                // Có giá khuyến mãi
                $price_html = "
                    <div class='product_price'>
                        <span>" . convert_price($sale_price, true) . "đ</span>
                        <span class='old_price'>" . convert_price($price, true) . "đ</span>
                    </div>
                    <button class='addToCart add_cart' data-id='".$product->id."'>
                        <i class='fa fa-cart-plus'></i> Thêm
                    </button>
                ";
            } elseif ($price == 0) {
                // Không có giá → Liên hệ
                $price_html = "
                    <div class='product_price'>
                        <span>Liên hệ</span>
                    </div>
                    <button class='contact' disabled>
                        <i class='fa fa-phone'></i>
                    </button>
                ";
            } else {
                // Chỉ có giá thường
                $price_html = "
                    <div class='product_price'>
                        <span>" . convert_price($price, true) . "đ</span>
                    </div>
                    <button class='addToCart add_cart' data-id='".$product->id."'>
                        <i class='fa fa-cart-plus'></i> Thêm
                    </button>
                ";
            }
        }

        return $price_html;
    }
}

// Lấy % giảm giá ra frontend
if (!function_exists('getPercentHTML')) {
    function getPercentHTML($product = null) 
    {
        $percent_html = '';
        $percent = 0;

        // Check có variant hay không
        $has_variant = $product->M_product_variants->isNotEmpty();

        if (!$has_variant) {
            $price = (float)$product->price;
            $sale_price = (float)$product->sale_price;

            // Điều kiện tính % giảm: phải có giá gốc > 0 và sale_price hợp lệ < price
            if ($price > 0 && $sale_price > 0 && $sale_price < $price) {
                $percent = round((($price - $sale_price) / $price) * 100);
                $percent_html = "
                    <div class='percent'>
                        Giảm ".$percent."%
                    </div>
                ";
            }
        }else{
            // Có biến thể → quét hết để lấy % giảm cao nhất
            foreach ($product->M_product_variants as $v) {
                $price = (float)$v->price;
                $sale_price = (float)$v->sale_price;
                if ($price > 0 && $sale_price > 0 && $sale_price < $price) {
                    $tmp_percent = (($price - $sale_price) / $price) * 100;
                    if ($tmp_percent > $percent) {
                        $percent = $tmp_percent;
                    }
                }
            }
            if ($percent > 0) {
                $percent_html = "
                    <div class='percent'>
                        Giảm đến ".round($percent)."%
                    </div>
                ";
            }
        }

        return $percent_html;
    }
}

// kiểm tra Đường dẫn để show ra frontend: Vd Menu
if(!function_exists('write_url')){
    function write_url($canonical = null, $model = null, bool $fullDomain = true,)
    {
        $canonical = ($canonical) ?? '';
        
        if(strpos($canonical, 'http') !== false){
            return $canonical;
        }elseif($model === 'PostCategory'){
            $fullUrl = (($fullDomain === true) ? config('app.url') : '').'chuyen-muc/'.$canonical;
        }elseif($model === 'Post'){
            $fullUrl = (($fullDomain === true) ? config('app.url') : '').$canonical.'.htm';
        }elseif($model === 'ProductCategory'){
            $fullUrl = (($fullDomain === true) ? config('app.url') : '').'danh-muc-san-pham/'.$canonical;
        }elseif($model === 'Product'){
            $fullUrl = (($fullDomain === true) ? config('app.url') : '').$canonical.'.html';
        }else{
            $fullUrl = (($fullDomain === true) ? config('app.url') : '').$canonical;
        }
        
        return $fullUrl;
    }
}

if(!function_exists('cut_string_and_decode')){
	function cut_string_and_decode($str = NULL, $n = 200)
    {
        // Giải mã các thực thể HTML
        $str = html_entity_decode($str);
        
        // Loại bỏ các thẻ HTML
        $str = strip_tags($str);
        
        // Kiểm tra nếu độ dài chuỗi nhỏ hơn giới hạn
        if(strlen($str) < $n) return $str;
        
        // Cắt chuỗi theo độ dài quy định
        $html = substr($str, 0, $n);
        
        // Đảm bảo không cắt đứt từ
        $html = substr($html, 0, strrpos($html, ' '));
        
        // Trả về chuỗi đã xử lý với dấu ba chấm nếu chuỗi bị cắt
        return $html.'...';
	}
}

// Cấu hình seo frontend
if(!function_exists('seo')){
    function seo($model = null, $modelLink = null){
        if($model){
            return [
                'meta_title' => ($model->meta_title) ?? $model->name,
                'meta_keyword' => ($model->meta_keyword) ?? '',
                'meta_description' => ($model->meta_description) ?? cut_string_and_decode($model->meta_description, 168),
                'meta_image' => $model->image,
                'canonical' => write_url($model->canonical, $modelLink, true),
            ];
        }else{
            return false;
        }
        
    }
}

// Lấy giá ra frontend
if(!function_exists('getPriceHTML_detail')){
    function getPriceHTML_detail($product = null){
        
        $check_variant = $product->variant;
        $price = $product->price;
        $sale_price = $product->sale_price;
        if (is_array($check_variant) && count($check_variant) > 0) {
            $price_html = "
                    <div class='sale_price â'>".convert_price($price, true)."đ</div>
                ";
        } else {
            
            if ($sale_price > 0 && $sale_price < $price) {
                $percent = (($price - $sale_price) / $price) * 100;

                $price_html = "
                    <div class='sale_price'>".convert_price($sale_price, true)."đ</div>
                    <div class='price'>
                        <span class='percentage_off'>-".round($percent)."%</span>
                         <span class='price_old'>".convert_price($price, true)."đ</span>
                    </div>
                ";
            } elseif ($price == 0) {
                $price_html = "<a href='' class='contact'>Liên hệ</a>";
            } else {
                $price_html = "
                    <div class='sale_price'>".convert_price($price, true)."đ</div>
                ";
            }
        }

       return $price_html;
    }
}
if(!function_exists('sortString')){
    function sortString($string = '')
    {
        $extract = explode(',', $string);
        $extract = array_map('trim', $extract);
        sort($extract, SORT_NUMERIC);
        $newArray = implode(',', $extract);
        return $newArray;
    }
}
if(!function_exists('sortAttributeId')){
    function sortAttributeId(array $attributeId = [])
    {
        //sort($attributeId, SORT_NUMERIC);
        $attributeId = implode(',', $attributeId);
        return $attributeId;
    }
}

// In số sao đánh giá
if(!function_exists('printStars')){
    function printStars($numStars = '')
    {
        $totalStars = 5;
        for ($i = 0; $i < $numStars; $i++) {
            echo '<i class="iconcmt_starbuy"></i>';
        }
        for ($i = $numStars; $i < $totalStars; $i++) {
            echo '<i class="iconcmt_unstarbuy"></i>';
        }
    }
}
// Hàm tạo ID duy nhất từ `id` và `image`
if(!function_exists('generateUniqueId')){
    function generateUniqueId(int $id, string $image)
    {
        // Kết hợp id và image thành một chuỗi
        $combined = $id . $image;
    
        // Sử dụng hàm SHA-1 để tạo băm của chuỗi kết hợp
        $hash = sha1($combined);
    
        // Chọn một phần của băm và chuyển đổi thành số
        // Ở đây, chúng ta chỉ lấy 8 ký tự đầu tiên và chuyển đổi từ hệ hex sang hệ thập phân
        $shortHash = substr($hash, 0, 8);
        $uniqueId = hexdec($shortHash);
        return $uniqueId;
    }
}
if(!function_exists('demthoigian')){
    function demthoigian($a)
    {
        $date1 = new DateTime($a);
        $date2 = new DateTime();
        $interval = $date1->diff($date2);
        if($interval->y > 0)
        {
            $ngay = $interval->y . " năm trước";
        }
        elseif($interval->m > 0)
        {
            $ngay = $interval->m . " tháng trước";
        }
        elseif($interval->d > 0)
        {
            $ngay = $interval->d . " ngày trước";
        }
        elseif($interval->h > 0)
        {
            $ngay = $interval->h . " giờ trước";
        }
        elseif($interval->i > 0)
        {
            $ngay = $interval->i . " phút trước";
        }
        elseif($interval->s > 0)
        {
            $ngay = $interval->s . " giây trước";
        }
        echo $ngay;
    }
}

if(!function_exists('limit_words')){
    function limit_words($string, $limit)
    {
        // Loại bỏ thẻ HTML và giải mã các thực thể HTML
        $string = strip_tags(html_entity_decode($string));

        // Chia văn bản thành mảng các từ
        $words = explode(' ', $string);

        // Nếu số lượng từ vượt quá giới hạn, cắt chuỗi và thêm dấu chấm lửng
        if (count($words) > $limit) {
            return implode(' ', array_slice($words, 0, $limit)) . '...';
        }

        // Nếu không, trả về chuỗi gốc
        return $string;
    }
}

if(!function_exists('convertStringName')){
    function convertStringName($filename)
    {
        // Danh sách các ký tự đặc biệt cần chuyển đổi
        $search = ['à', 'á', 'ả', 'ã', 'ạ', 'â', 'ầ', 'ấ', 'ẩ', 'ẫ', 'ậ', 'ă', 'ằ', 'ắ', 'ẳ', 'ẵ', 'ặ',
                'è', 'é', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ề', 'ế', 'ể', 'ễ', 'ệ',
                'ì', 'í', 'ỉ', 'ĩ', 'ị',
                'ò', 'ó', 'ỏ', 'õ', 'ọ', 'ô', 'ồ', 'ố', 'ổ', 'ỗ', 'ộ', 'ơ', 'ờ', 'ớ', 'ở', 'ỡ', 'ợ',
                'ù', 'ú', 'ủ', 'ũ', 'ụ', 'ư', 'ừ', 'ứ', 'ử', 'ữ', 'ự',
                'ỳ', 'ý', 'ỷ', 'ỹ', 'ỵ',
                'đ',
                'À', 'Á', 'Ả', 'Ã', 'Ạ', 'Â', 'Ầ', 'Ấ', 'Ẩ', 'Ẫ', 'Ậ', 'Ă', 'Ằ', 'Ắ', 'Ẳ', 'Ẵ', 'Ặ',
                'È', 'É', 'Ẻ', 'Ẽ', 'Ẹ', 'Ê', 'Ề', 'Ế', 'Ể', 'Ễ', 'Ệ',
                'Ì', 'Í', 'Ỉ', 'Ĩ', 'Ị',
                'Ò', 'Ó', 'Ỏ', 'Õ', 'Ọ', 'Ô', 'Ồ', 'Ố', 'Ổ', 'Ỗ', 'Ộ', 'Ơ', 'Ờ', 'Ớ', 'Ở', 'Ỡ', 'Ợ',
                'Ù', 'Ú', 'Ủ', 'Ũ', 'Ụ', 'Ư', 'Ừ', 'Ứ', 'Ử', 'Ữ', 'Ự',
                'Ỳ', 'Ý', 'Ỷ', 'Ỹ', 'Ỵ',
                'Đ'];

        // Danh sách các ký tự thay thế tương ứng
        $replace = ['a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
                    'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
                    'i', 'i', 'i', 'i', 'i',
                    'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
                    'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
                    'y', 'y', 'y', 'y', 'y',
                    'd',
                    'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A',
                    'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E',
                    'I', 'I', 'I', 'I', 'I',
                    'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O',
                    'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U',
                    'Y', 'Y', 'Y', 'Y', 'Y',
                    'D'];

        // Thay thế các ký tự đặc biệt thành ASCII
        $filename = str_replace($search, $replace, $filename);

        // Thay thế ký tự không phải chữ cái và số thành dấu gạch ngang
        $filename = preg_replace('/[^a-zA-Z0-9\s]/', '', $filename);

        // Thay thế khoảng trắng hoặc nhiều khoảng trắng liên tiếp bằng dấu gạch ngang
        $filename = preg_replace('/\s+/', '-', $filename);

        // Xóa các dấu gạch ngang đầu và cuối
        $filename = trim($filename, '-');

        // Chuyển đổi tất cả thành chữ thường
        $filename = strtolower($filename);

        return $filename;
    }
}

// biểu đồ
if(!function_exists('growth')){
    function growth($currentValue, $previousValue)
    {
        $divison = ($previousValue == 0) ? 1 : $previousValue;
        $grow =  ($currentValue - $previousValue) / $divison * 100;
        return number_format($grow, 1);
    }
}
if(!function_exists('growHtml')){
    function growHtml($grow)
    {
        if($grow > 0){
            return '<h5 class="text-success fs-14 mb-0">'.$grow.'% <i class="ri-arrow-right-up-line fs-13 align-middle"></i></h5>';
        }else{
            return '<h5 class="text-danger fs-14 mb-0">'.$grow.'% <i class="ri-arrow-right-down-line fs-13 align-middle"></i></h5>';
        }
    }
}

if(!function_exists('convertRevenueChartData')){
    function convertRevenueChartData($chartData, $data = 'monthly_revenue', $label = 'month' , $text = 'Tháng')
    {
        $newArray = [];
        if(!is_null($chartData) && count($chartData)){
            foreach($chartData as $key => $val){
                $newArray['data'][] = $val->{$data};
                $newArray['label'][] = $text.' '.$val->{$label};
            }
        }
        return $newArray;
    }
}

// Kiểm tra chuẩn SEO của bài viết
if(!function_exists('checkSEOpost')){
    function checkSEOpost($title, $content, $keywords = 'SEO')
    {
        // Kiểm tra đầu vào
        if (empty($title) || empty($content)) {
            return "Bài viết không có đủ thông tin để kiểm tra SEO.";
        }

        // 1. Kiểm tra tiêu đề có chứa từ khóa
        $score = 0;
        if (stripos($title, $keywords) !== false) {
            $score += 1; // Tiêu đề chứa từ khóa
        }

        // 2. Kiểm tra mô tả meta: Nếu không có mô tả meta, lấy 155 ký tự đầu tiên trong nội dung
        $meta_description = substr(strip_tags($content), 0, 155); // Mô tả meta tạm thời
        if (stripos($meta_description, $keywords) !== false) {
            $score += 1; // Mô tả meta chứa từ khóa
        }

        // 3. Kiểm tra mật độ từ khóa trong nội dung
        $keywordCount = substr_count(strtolower($content), strtolower($keywords));
        $contentLength = str_word_count($content); // Đếm số từ trong bài viết
        $keywordDensity = ($contentLength > 0) ? ($keywordCount / $contentLength * 100) : 0;

        if ($keywordDensity > 1 && $keywordDensity < 3) {
            $score += 1; // Mật độ từ khóa từ 1% đến 3%
        }

        // 4. Kiểm tra độ dài bài viết: Bài viết có ít nhất 300 từ
        if ($contentLength > 300) {
            $score += 1; // Độ dài bài viết > 300 từ
        }

        // 5. Kiểm tra có tiêu đề phụ (heading tags <h1>, <h2>, <h3>, ...): Có tiêu đề phụ giúp SEO tốt hơn
        if (preg_match('/<h[1-6]>.*?<\/h[1-6]>/', $content)) {
            $score += 1; // Bài viết có tiêu đề phụ
        }

        // 6. Kiểm tra có liên kết trong bài viết: Liên kết giúp SEO bài viết của bạn
        if (preg_match('/<a href=".*?">.*?<\/a>/', $content)) {
            $score += 1; // Bài viết có liên kết
        }

        // 7. Đánh giá mức độ SEO: Sử dụng số điểm đã tính toán
        if ($score >= 6) {
            $seo_status = "Tốt";
        } elseif ($score >= 4) {
            $seo_status = "Khá";
        } else {
            $seo_status = "Kém";
        }

        return $seo_status; // Trả về kết quả chuẩn SEO
    }
}