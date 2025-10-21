<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

use App\Models\System;
use App\Models\Language;

abstract class Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $this->setSystem();
        $this->setCurrentLanguageId();
        $this->setDefaultLanguageId();
    }

    public function setSystem()
    {
        $this->system = $this->convert_arraySystem(System::get(), 'keyword', 'content');
    }

    // Tạo lại mảng System
    private function convert_arraySystem($system = null, $keyword = '', $value = '')
    {
        $temp = [];
        if (is_array($system)) {
            foreach ($system as $key => $val) {
                $temp[$val[$keyword]] = $val[$value];
            }
        }
        if (is_object($system)) {
            foreach ($system as $key => $val) {
                $temp[$val->{$keyword}] = $val->{$value};
            }
        }

        return $temp;
    }

    // Thay đổi ngôn ngữ
    public function changeLanguageBe($code)
    {
        $language = Language::where('code', $code)
                       ->where('publish', 1)
                       ->first();

        if (!$language) {
            $language = Language::where('code', 'vi')->first();
        }

        session([
            'Be_app_locale' => $language->code,
            'Be_current_languageId' => $language->id
        ]);

        //App::setLocale($code);
        //App::getLocale();
        return redirect()->back();
    }

    // Từ locale trong SetBeLocale(Middleware) => Lấy id ngôn ngữ hiện tại gán vào toàn trang
    public function setCurrentLanguageId(){ 
        $locale = config('app.locale'); // vi en ja
        $language = Language::where('code', $locale)->first();
        $this->currentLanguageId = $language->id;
    }

    // Mặc định là tiếng việt trong bảng languages có id = 1
    public function setDefaultLanguageId(){
        $language = Language::where('code', env('APP_LOCALE'))->first();
        $this->defaultLanguageId = $language->id;
    }
}
