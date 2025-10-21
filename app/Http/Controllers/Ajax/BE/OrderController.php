<?php

namespace App\Http\Controllers\Ajax\BE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\OrderRepositoryInterface as OrderRepository;
use App\Services\Interfaces\OrderServiceInterface as OrderService;

class OrderController extends Controller
{   
    protected $orderRepository;
    protected $orderService;

    public function __construct(
        OrderRepository $orderRepository,
        OrderService $orderService,
    ){
        $this->orderRepository = $orderRepository;
        $this->orderService = $orderService;
    }
    public function changeStatusOrder(Request $request)
    {
        $post = $request->input();

        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->updateStatusOrder($post);

        return response()->json(['flag'=>$flag]);
    }

    public function chart(Request $request){
        $chart = $this->orderService->ajaxOrderChart($request);

        return response()->json($chart);

    }

}