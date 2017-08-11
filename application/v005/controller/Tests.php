<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/3
 * Time: 13:44
 */

namespace app\v005\controller;

use qlive\Lives;

class Tests extends Controller
{
    /**
     * 请求内容配置
     */
    function index()
    {
        $lives = new Lives();
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,null,1);
        dump($lists);
        if(!empty($lists) && is_array($lists)){
            $groups = null;
            foreach($lists as $k => $list){
                $lists = $lives->channelStat(strtotime(date('Y-m-d H:i'))+300,$list['channel_id'],1);
                dump($lists);
            }
        }
//        $url = HTTP_LIVESTAR.VERSION_LIVESTAR.'/stars/openplay';
//        $data['udid'] = '108';
//        $data['token'] = '87e6d37f51e00d0af023f1aab97de6e954229074';
//        echo $this->httpPost($url,$data);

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

    /**
     * GET 请求
     * @param string $url
     */

    private function httpGet($url){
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
}