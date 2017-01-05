<?php

/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/5
 * Time: 13:01
 */

namespace qmessaging;

class Messaging
{

    const APPID = '1253124583'; //appid(cmd)
    const BIZID = '5853'; //bizid您在腾讯云分配到的bizid
    const KEY = 'dbc01eada3f9d4eeb796ef6ee1bbfe8c';//推流防盗链Key
    const APIKEY = '6dc130c3f562646591398c51bff3399c';//API鉴权Key
    const PAGE_NO = 1; //page_no
    const PAGE_SIZE = 20; //page_size
    const LIST_STATUS = 1;//0表示断流，1表示开启，3表示关闭
    const SET_STATUS = 0;//0:关闭； 1:开启
    //文档地址
    //https://www.qcloud.com/document/product/267/6110
    const API_BASE_GET_URL_PREFIX = 'http://statcgi.video.qcloud.com/common_access?';//统计信息查询接口。GET方式请求
    const API_BASE_LIVE_URL_PREFIX = 'http://fcgi.video.qcloud.com/common_access?';//
    const LIVE_CHANNEL_GETCHANNELLIST = 'Live_Channel_GetChannelList'; //查询频道列表


    /**
     * GET 请求
     * @param string $url
     * @return string content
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

    /**
     * POST 请求
     * @param string $url
     * @param array $param
     * @param boolean $post_file 是否文件上传
     * @return string content
     */
    private function httpPost($url,$param,$post_file=false){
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

    public function checkAuth ()
    {
        if(self::APPID && self::APIKEY) return true;
    }
}