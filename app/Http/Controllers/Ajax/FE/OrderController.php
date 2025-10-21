<?php

namespace App\Http\Controllers\Ajax\FE;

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

    public function viewDetailOrder(Request $request){
        $id = $request->input('id');
        $data = $this->orderRepository->getOrderById($id);
        
        if ($request->ajax()) {
            $html = view('frontend.customer.detail-order', compact(
                'data'
            ))->render();
            
            return response(['html'=>$html]);
        }
    }

}