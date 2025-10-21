<?php
namespace App\Classes;

class Momo{

    public function __construct(){

    }
    
    public function execPostRequest($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data))
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        //execute post
        $result = curl_exec($ch);
        //close connection
        curl_close($ch);
        return $result;
    }

    public function payment($order){
        //dd($payload);
        $couponValue = $order->coupon_value ?? 0;

        //Config MOMO
        $config_momo = momoConfig();

        $endpoint = $config_momo['endpoint'];

        $partnerCode = $config_momo['partnerCode'];
        $accessKey = $config_momo['accessKey'];
        $secretKey = $config_momo['secretKey'];

        $redirectUrl = $config_momo['redirectUrl'];
        $ipnUrl = $config_momo['ipnUrl'];
        // Lưu ý: link notifyUrl không phải là dạng localhost

        $orderInfo = $order->description ?? 'Thanh toán đơn hàng #' . ($vnp_TxnRef ?? '') . ' qua MOMO';
        $amount = $order->cart['cartTotal'] - $couponValue;
        $orderId = $order->code;

        $extraData = "";

        $requestId = time() . "";
        $requestType = "payWithATM"; // payWithMethod

        //before sign HMAC SHA256 signature
        $rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
        $signature = hash_hmac("sha256", $rawHash, $secretKey);
            
        $data = array(
            'partnerCode' => $partnerCode,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature
        );
        $result = $this->execPostRequest($endpoint, json_encode($data));
        $jsonResult = json_decode($result, true);  // decode json

        $jsonResult['errorCode'] = 0;

        $jsonResult['url'] = $jsonResult['payUrl'];
        return $jsonResult;
        
    }

}
?>