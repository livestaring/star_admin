<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/3
 * Time: 13:44
 */

namespace app\v003\controller;

class Tests extends Controller
{
    /**
     * 请求内容配置
     */
    function index()
    {
        $url = HTTP_LIVESTAR.VERSION_LIVESTAR.'/Homes/homeList';
        $data['udid'] = '11';
        $data['token'] = '3c391036518553b17ace7b89995af0d7804a7f34';
//        $data['channel'] = '14968039112946';
//        $data['type'] = '10';
//        $data['gid'] = '5';
        echo $this->httpPost($url,$data);

    }

    /**
     * POST请求
     */
    private function httpPost($url,$param,$post_file=false)
    {
        $oCurl = curl_init();
        if(stripos($url,"https://")!==FALSE){
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($oCurl, CURLOPT_SSLVERSION, 1);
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
            return $sContent;
        }
    }

}