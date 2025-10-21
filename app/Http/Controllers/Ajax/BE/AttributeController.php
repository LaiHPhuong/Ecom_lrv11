<?php

namespace App\Http\Controllers\Ajax\BE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

use App\Models\Language;

class AttributeController extends Controller
{
   protected $attributeRepository;
    protected $language;

    public function __construct(
        AttributeRepository $attributeRepository
    ){
        $this->attributeRepository = $attributeRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function getAttribute(Request $request)
    {
        $payload = $request->input();

        $attributes = $this->attributeRepository->searchAttribute(
            $payload['search'], $payload['option'], $this->defaultLanguageId
        );

        $attributeMapped = $attributes->map(function($attribute){
            return [
                'id' => $attribute->id,
                'text' => $attribute->name,
            ];
        })->all();

        return response()->json(array('items' => $attributeMapped));
    }

    public function loadAttribute(Request $request)
    {
        $payload['attribute'] = json_decode( base64_decode($request->input('attribute')),TRUE );
        $payload['attributeCategogyID'] = $request->input('attributeCategogyID');
        
        $attributeArray = $payload['attribute'][$payload['attributeCategogyID']];
        //dd($attributeArray);
        
        $attributes = [];
        if(count($attributeArray)){
            // lấy dữ liệu theo mảng ID
            $attributes = $this->attributeRepository->findAttributeByIdArray(
                $payload['attributeCategogyID'], $attributeArray, $this->defaultLanguageId
            );
        }

        //dd($attributes);

        $attributeMapped = [];
        if(count($attributes)){
            foreach($attributes as $key => $val){
                $attributeMapped[] = [
                    'id' => $val->id,
                    'text' => $val->name,
                ];
            }
        }
        //dd($attributeMapped);

        return response()->json(array('items' => $attributeMapped));

    }
}