<?php
namespace App\Classes;

class Vnpay{

    public function __construct(){

    }

    public function payment($order){

        //dd($payload);
        $couponValue = $order->coupon_value ?? 0;
        
        //Config VNPAY
        $config_Vnpay = vnpayConfig();

        $vnp_Url = $config_Vnpay['vnp_Url'];
        $vnp_Returnurl = $config_Vnpay['vnp_Returnurl'];
        $vnp_TmnCode = $config_Vnpay['vnp_TmnCode']; //Mã website tại VNPAY 
        $vnp_HashSecret = $config_Vnpay['vnp_HashSecret']; //Chuỗi bí mật

        $vnp_TxnRef = $order->code; //Mã đơn hàng. Trong thực tế Merchant cần insert đơn hàng vào DB và gửi mã này sang VNPAY
        $vnp_OrderInfo = $order->description ?? 'Thanh toán đơn hàng #' . ($vnp_TxnRef ?? '') . ' qua VNPAY';
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = ($order->cart['cartTotal'] - $couponValue) * 100;
        $vnp_Locale = 'vn';
        
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
        
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
        
        
        //var_dump($inputData);

        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
        
        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
                $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);//  
                $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
            }
            $returnData = array(
                'errorCode' => 0,
                'message' => 'success',
                'url' => $vnp_Url
            );
            
            return $returnData;
        }



    }

?>