<?php

namespace App\Http\Controllers\Ajax\BE;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(){
        
    }
    public function changStatus(Request $request)
    {
        $post = $request->input();

        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->updateStatus($post);

        return response()->json(['flag'=>$flag]);
    }
    public function changeStatusAll(Request $request)
    {
        $post = $request->input();
        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->updateStatusAll($post);

        return response()->json(['flag'=>$flag]);
    }

	public function deleteAll(Request $request)
    {
        $post = $request->input();
        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->deleteAll($post);

        return response()->json(['flag'=>$flag]);
    }

    public function restoreAll(Request $request)
    {
        $post = $request->input();
        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->restoreAll($post);

        return response()->json(['flag'=>$flag]);
    }

    public function trashForceDeleteAll(Request $request)
    {
        $post = $request->input();
        //sử dụng model động
        $serviceInterfaceNamespace = 'App\Services\\'.$post['model'].'Service';
        if(class_exists($serviceInterfaceNamespace)){
            $serviceInstance = app($serviceInterfaceNamespace);
        }
        $flag = $serviceInstance->trashForceDeleteAll($post);

        return response()->json(['flag'=>$flag]);
    }

    public function getObjectApplyValue_Promotion(Request $request){
		$get = $request->input();
        
		switch ($get['value']){
			case 'staff_take_care_customer':
				$class = Model_Repository('User');

				//toArray đưa về mảng từ 1 Collection ban đầu
				$object = $class->all()->toArray();
			break;

			case 'customer_group':
				$class = Model_Repository('CustomerCategory');
				$object = $class->all()->toArray();
			break;

			case 'customer_gender':
				$object = __('backend_model')['gender'];
			break;

			case 'customer_birthday':
				$object = __('backend_model')['day'];
			break;
		}

		$temp = [];
		if(!is_null($object) && count($object)){
			foreach($object as $key => $val){
				$temp[] = [
					'id' => $val['id'],
					'text' => $val['name'],
				];
			}
		}
		return response()->json([
			'data' => $temp,
			'error' => false,
		]);
	}

}