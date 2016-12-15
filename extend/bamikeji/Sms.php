<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/13
 * Time: 18:07
 */

namespace bamikeji;

use bamikeji\Errorcode;

class Sms
{
    const SMSUID = '1236'; //账号
    const PASSWORD = '6fb643529d8aff2c9f86d1af722a0759'; //密码
	const API_BASE_URL_PREFIX = 'http://sms.bamikeji.com:8890/mtPort'; //以下API接口URL需要使用此前缀
	const MT_BINDIP_SEND = '/mt/bindip/send';//对方服务器绑定IP调用
    const MT_NORMAL_SEND = '/mt/normal/send';//未绑定IP调用
    const ACCOUNT_INFO = '/account/info';//余额查询
	public $errCode = 40001;
	public $errMsg = "no access";

    /**
	 * GET 请求
	 * @param string $url
	 */

	private function http_get($url){
    		$oCurl = curl_init();
    		if(stripos($url,"https://")!==FALSE){
        			curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
        			curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, FALSE);
        			curl_setopt($oCurl, CURLOPT_SSLVERSION, 1); //CURL_SSLVERSION_TLSv1
        		}
		curl_setopt($oCurl, CURLOPT_URL, $url);
		curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1 );
		$sContent = curl_exec($oCurl);
		$aStatus = curl_getinfo($oCurl);
		curl_close($oCurl);
		if(intval($aStatus["http_code"])==200){
        		return $sContent;
		}else{
        		return false;
		}
	}
	/**
	 * POST 请求
	 * @param string $url
	 * @param array $param
	 * @param boolean $post_file 是否文件上传
	 * @return string content
	 */
	private function http_post($url,$param,$post_file=false){
   		$oCurl = curl_init();
   		if(stripos($url,"https://")!==FALSE){
       			curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
       			curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, false);
       			curl_setopt($oCurl, CURLOPT_SSLVERSION, 1); //CURL_SSLVERSION_TLSv1
       		}
		if (is_string($param) || $post_file) {
       			$strPOST = $param;
       		} else {
       			$aPOST = array();
       			foreach($param as $key=>$val){
           				$aPOST[] = $key."=".urlencode($val);
           			}
			$strPOST =  join("&", $aPOST);
		}
		curl_setopt($oCurl, CURLOPT_URL, $url);
		curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1 );
		curl_setopt($oCurl, CURLOPT_POST,true);
		curl_setopt($oCurl, CURLOPT_POSTFIELDS,$strPOST);
		$sContent = curl_exec($oCurl);
		$aStatus = curl_getinfo($oCurl);
		curl_close($oCurl);
		if(intval($aStatus["http_code"])==200){
       			return $sContent;
		}else{
       			return false;
		}
	}

	/**
	 * 用户名密码
	 */

    public function checkAuth ()
    {
        $date = [
            'uid'=>self::SMSUID,
            'passwd'=>self::PASSWORD,
        ];
        return $date;
    }

    /**
     * 服务器绑定IP后调用
     */
    public function bindip_send($data)
    {
        if (!$this->checkAuth()) return false;

        $data =array_merge($this->checkAuth(),$data);
        $result = $this->http_post(self::API_BASE_URL_PREFIX . self::MT_BINDIP_SEND , $data);
        if ($result) {
            $json = json_decode($result, true);
            if ($json['code']) {
                $this->errCode = $json['code'];
                $this->errMsg  = $json['msg'];
                return false;
            }
            return $json;
        }
        return false;
    }

    //对方已绑定服务器IP。此接口不可用
    public function normal_send($data)
    {
        if (!$this->checkAuth()) return false;
        $data =array_merge($this->checkAuth(),$data);
        $result = $this->http_post(self::API_BASE_URL_PREFIX . self::MT_NORMAL_SEND , $data);
        if ($result) {
            $json = json_decode($result, true);
            dump($json);
            if ($json['code']) {
                $this->errCode = $json['code'];
                $this->errMsg  = $json['msg'];
                return false;
            }
            return $json;
        }
        return false;
    }

    //查询余额
    public function account_info()
    {
        if (!$this->checkAuth()) return false;

        $data =$this->checkAuth();
        $result = $this->http_post(self::API_BASE_URL_PREFIX . self::ACCOUNT_INFO , $data);
        if ($result) {
            $json = json_decode($result, true);
            if ($json['code']) {
                $this->errCode = $json['code'];
                $this->errMsg  = $json['msg'];
                return false;
            }

            return $json;
        }
        return false;
    }
}