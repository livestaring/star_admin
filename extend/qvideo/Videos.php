<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/05/04
 * Time: 16:35
 */

namespace qvideo;

class Videos
{

    const SECRETID = 'AKIDtgYUGtVaisvoaU8CVt6tWzIfGl5TMuyr';
    const SECRETKEY = '';
    const SIGNATURE = '';
    const PAGE_NO = 1; //page_no
    const PAGE_SIZE = 20; //page_size
    const BID = 100; //count
    const LIST_STATUS = 1;//0表示断流，1表示开启，3表示关闭
    const SET_STATUS = 0;//0:关闭； 1:开启
    //文档地址
    //https://www.qcloud.com/document/product/267/6110
    const API_BASE_LIVE_URL_PREFIX = 'https://vod.api.qcloud.com/v2/index.php?';//
    const CONVERTVODFILE = 'ConvertVodFile'; //视频转码
    const CONVERTVIDEO = 'ConcatVideo'; //视频转码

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
        $date = [
            'Region' => 'bj',
            'Nonce' => rand(1000,9999),
            'SecretId' => self::SECRETID,
            'Signature' =>  self::SIGNATURE
        ];
        return $date;
    }

    /**签名
     * https://www.qcloud.com/document/api/377/4214
     * @param int $time 时间戳
     * @param int $status 状态
     * @param int $no 页码
     * @param int $size 每页数量
     * @return string $json 返回结果
     */
    public function convertVodFile($time)
    {
        if (!$this->checkAuth()) return false;
        $data = array(
            'Action' => self::CONVERTVODFILE,
            'Timestamp' => $time,
        );
        $data =array_merge($this->checkAuth(),$data);

        $result = $this->httpPost(self::API_BASE_LIVE_URL_PREFIX , $data);
        if ($result) {
            $json = json_decode($result, true);
            return $json;
        }
        return false;
    }


}