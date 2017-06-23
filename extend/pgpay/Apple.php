<?php
namespace pgpay;

/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-5-31
 * Time: 16:04
 */

// 文档A
// http://baijunyao.com/article/106

//文档B
// http://www.thinkphp.cn/code/2157.html

//文档C
//http://blog.csdn.net/shaerdong/article/details/46639529
class Apple{

    //去苹果服务器二次验证代码
    public function receiptData($receipt, $isSandbox = false) {
        if ($isSandbox) {
            $endpoint = 'https://sandbox.itunes.apple.com/verifyReceipt';//沙箱地址
        } else {
            $endpoint = 'https://buy.itunes.apple.com/verifyReceipt';//真实运营地址
        }
        $postData = json_encode(['receipt-data' => $receipt]);
        post:

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);  //这两行一定要加，不加会报SSL 错误
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $response = curl_exec($ch);
        $errno    = curl_errno($ch);
        //$errmsg   = curl_error($ch);
        curl_close($ch);

        if ($errno != 0) {
            sleep(3);
            goto post;
        }else{
            $data = json_decode($response, true);
            if(intval($data['status'])===0){
                $result=[
                    'status'=>true,
                    'message'=>$data['receipt']['in_app'][0]
                ];
            }else{
                $result=[
                    'status'=>false,
                    'message'=>'购买失败,请稍后重试('.$data['status'].')'
                ];
            }
            return $result;
        }
    }


    /*返回数据参照样例
    array (
      'status' => 0,
      'environment' => 'Sandbox',
      'receipt' =>
      array (
        'receipt_type' => 'ProductionSandbox',
        'adam_id' => 0,
        'app_item_id' => 0,
        'bundle_id' => 'com.abcde.www',
        'application_version' => '0.0.9',
        'download_id' => 0,
        'version_external_identifier' => 0,
        'receipt_creation_date' => '2016-07-13 18:22:19 Etc/GMT',
        'receipt_creation_date_ms' => '1468434139000',
        'receipt_creation_date_pst' => '2016-07-13 11:22:19 America/Los_Angeles',
        'request_date' => '2016-07-13 18:22:22 Etc/GMT',
        'request_date_ms' => '1468434142143',
        'request_date_pst' => '2016-07-13 11:22:22 America/Los_Angeles',
        'original_purchase_date' => '2013-08-01 07:00:00 Etc/GMT',
        'original_purchase_date_ms' => '1375340400000',
        'original_purchase_date_pst' => '2013-08-01 00:00:00 America/Los_Angeles',
        'original_application_version' => '1.0',
        'in_app' =>
        array (
          0 =>
          array (
            'quantity' => '1',
            'product_id' => 'price_1',//去看$this->product里对应的价格，就是你的充值额
            'transaction_id' => '1000000223463280',
            'original_transaction_id' => '1000000223463280',
            'purchase_date' => '2016-07-13 18:22:19 Etc/GMT',
            'purchase_date_ms' => '1468434139000',
            'purchase_date_pst' => '2016-07-13 11:22:19 America/Los_Angeles',
            'original_purchase_date' => '2016-07-13 18:22:19 Etc/GMT',
            'original_purchase_date_ms' => '1468434139000',
            'original_purchase_date_pst' => '2016-07-13 11:22:19 America/Los_Angeles',
            'is_trial_period' => 'false',
          ),
        ),
      ),
    )
    */



}
