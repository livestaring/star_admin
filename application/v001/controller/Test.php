<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/3
 * Time: 13:44
 */

namespace app\v001\controller;

use qmessage\Message;

class Test
{
    function test(){
        $url = 'http://192.168.2.222:8080/v001/Messages/msgMy';
        $date['udid'] = 23;
        $date['token'] = '3a70deff3b7e2f8a95b2c22834ababeb473aa9d4';
//        $date['type'] = 2;
//        $date['channel'] = '15-586e0354';
//        $date['price'] = '7';
        echo $this->httpPost($url,$date);
    }

    public function im()
    {
        $api = new Message();
//        $list['a'] = $api->create_group(array('ChatRoom','22-587342c4','11'));
        $list['a'] = $api->usrsig('11');
        $list['b'] = $api->add_group_member(array('@TGS#3BGYPDLEI',(string)11,0));
//        $list['c'] = $api->add_group_member(array('@TGS#34KDTCLEL','12',1));
//        $list['d'] = $api->usrsig();
        dump($list);
    }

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
            return $sContent;
        }
    }

}