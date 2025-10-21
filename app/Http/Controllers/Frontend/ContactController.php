<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FEController;
use Illuminate\Http\Request;

use App\Services\Interfaces\ContactServiceInterface as ContactService;

use App\Http\Requests\Contact\StoreContactRequest;

class ContactController extends FEController
{
    protected $contactService;

    public function __construct(
        ContactService $contactService,

    )
    {
        $this->contactService = $contactService;

        // kế thừa FEController
        parent::__construct(
            
        );
    }

    public function index()
    {   
        $seo = [
            'meta_title' => 'Trang liên hệ',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("lien-he.html"),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            //'frontend/lhp-blockdevtool.js'
        ]);
        
        return view('frontend.contact.index',compact(
            'config',
            'system',
            'seo',
        ));
    }

    public function store(StoreContactRequest $request){
        if ($this->contactService->create($request, $this->system)) {
            return redirect()->route('fecontact.index')->with('success', 'Gửi liên hệ thành công.');
        } else {
            return redirect()->route('fecontact.index')->with('success', 'Gửi liên hệ không thành công.');
        }
    }

    public function config(){
        return [
            'css' => [
                'frontend/css/contact.css'
            ],
            'js' => [
                
            ]
        ];
    }


    
}