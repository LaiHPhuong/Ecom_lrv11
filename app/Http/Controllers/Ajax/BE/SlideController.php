<?php

namespace App\Http\Controllers\Ajax\BE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\SlideServiceInterface as SlideService;

use Illuminate\Support\Str;

class SlideController extends Controller
{
    protected $slideService;
    protected $language;

    public function __construct(
        SlideService $slideService,
    ){
        $this->slideService = $slideService;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }



    public function orderSlideIndex(Request $request){
        $payload = $request->input('payload');

		$result = $this->slideService->orderSlideIndex($payload,$this->currentLanguageId);
    }

}