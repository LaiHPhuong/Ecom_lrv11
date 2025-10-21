<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Order;
use App\Services\Interfaces\OrderServiceInterface as OrderService;
use App\Repositories\Interfaces\OrderRepositoryInterface as OrderRepository;

use App\Http\Requests\Order\UpdateOrderRequest;

use App\Repositories\Interfaces\ProvinceRepositoryInterface as ProvinceRepository;

use App\Models\Language;

class OrderController extends Controller
{
    protected $orderService;
    protected $orderRepository;

    protected $provinceRepository;

    protected $language;

    public function __construct(
        OrderService $orderService,
        OrderRepository $orderRepository,

        ProvinceRepository $provinceRepository,
    )
    {
        $this->orderService = $orderService;
        $this->orderRepository = $orderRepository;
        $this->provinceRepository = $provinceRepository;
        
        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index(Request $request)
    {   
        //$this->authorize('modules','order.index');
        
        $data = $this->orderService->paginate($request);
        //dd($data);
        $config =  $this->config_CSS_JS();
        $config['seo'] =  config('define.backend_messages')['order']['index'];
        $template = 'backend.order.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function edit($id)
    {
        $this->authorize('modules','order.edit');
        $province = $this->provinceRepository->all(); // gọi danh sách thành phố
        $data = $this->orderRepository->getOrderById($id);

        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            'backend/lhp-location.js',
        ]);

        $config['seo'] =  config('define.backend_messages')['order']['index'];
        $template = 'backend.order.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'province',
            'data',
        ));
    }

    public function update($id, UpdateOrderRequest $request)
    {
        $this->authorize('modules','order.edit');
        
        if ($this->orderService->update($id, $request)) {
            return redirect()->route('order.edit', $id)->with('success', 'Cập nhật thành công.');
        } else {
            return redirect()->route('order.edit', $id)->with('error', 'Cập nhật không thành công.');
        }
    }

    public function delete($id)
    {
        $this->authorize('modules','order.del');
        
        $data = $this->orderRepository->getOrderById($id);
        
        $config = [
            'css' => [
                
            ],
            'js' => [
                
            ],
        ];
        $config['seo'] =  config('define.backend_messages')['order']['index'];
        $template = 'backend.order.delete';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function destroy($id)
    {
        $this->authorize('modules','order.del');
        
        if ($this->orderService->delete($id)) {
            return redirect()->route('order.index')->with('success', 'Xóa thành công.');
        }else{
            return redirect()->route('order.index')->with('error', 'Xóa không thành công.');
        }
    }

    public function print($id)
    {
        $this->authorize('modules','order.edit');
        $province = $this->provinceRepository->all(); // gọi danh sách thành phố
        $data = $this->orderRepository->getOrderById($id);

        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            'backend/lhp-location.js',
        ]);

        $config['seo'] =  config('define.backend_messages')['order']['index'];
        //thông tin chung
        $system = $this->system;
        return view('backend.order.print', compact(
            'system',
            'config',
            'province',
            'data',
        ));
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/sweetalert2/sweetalert2.min.css',
                'build/libs/switchery/switchery.css',

                'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css',
                'build/libs/daterangepicker/daterangepicker-bs3.css',
            ],
            'js' => [
                'build/libs/sweetalert2/sweetalert2.min.js',
                'build/libs/switchery/switchery.js',

                'build/libs/daterangepicker/moment.min.js',
                'build/libs/daterangepicker/daterangepicker.js',
                'backend/lhp-order.js',
            ],
            
        ];
    }
}