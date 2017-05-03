<?php
namespace wxpay;
/**
 * 
 * 微信支付API异常类
 * @author widyhu
 *
 */

use think\Exception;

class WxPayException{
	public function errorMessage()
	{
	    $exp = new Exception;
		return $exp->getMessage();
	}
}
