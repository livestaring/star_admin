<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/3
 * Time: 13:44
 */

namespace app\v010\controller;

class Tests
{

    /**
     * 请求内容配置
     */
    function index()
    {
        $url = $_SERVER['HTTP_HOST'].'/v001/Messages/msgSend';
        $date['udid'] = '14';
        $date['token'] = '3fde96cc510fe5c875a3c8b15e27123409fae49d';
        $date['receive'] = '22';
        $date['title'] = '粉丝的祝福';
        $date['消息内容'] = '今天的直播表现真好，希望以后越来越好';
        echo $this->httpPost($url,$date);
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