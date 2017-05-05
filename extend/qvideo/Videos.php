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

    //个人 API 密钥
    const SECRETID = 'AKIDtgYUGtVaisvoaU8CVt6tWzIfGl5TMuyr';
    const SECRETKEY = 'uegcT9f09JNGyX0ITTJzUoMWXcYL0Ubg';
    /*
    //项目密钥
    const SECRETID = 'AKIDhcOhifyN2f9Ueh4JtIXr6KQM7jAQqgfT';
    const SECRETKEY = 'nPzFHFTYUWRBpaQfpcpxxmflyOGSo8Hd';
    */
    const SIGNATURE = '';
    //文档地址
    //https://www.qcloud.com/document/product/267/6110
    const API_BASE_LIVE_URL_PREFIX = 'https://vod.api.qcloud.com/v2/index.php?';//视频转码
    const CONVERTVODFILE = 'ConvertVodFile'; //视频转码
    const CONVERTVIDEO = 'ConcatVideo'; //视频拼接
    const GETVIDEOINFO = 'GetVideoInfo'; //获取视频信息
    const DESCRIBEVODPLAYINFO = 'DescribeVodPlayInfo'; //依照视频名称前缀获取视频信息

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
            'SecretId' => self::SECRETID,
            'Timestamp' => strtotime(date('Y-m-d H:i'))+300,
            'Nonce' => rand(1000,9999),
            'Region' => 'bj',
            'SignatureMethod' => 'HmacSHA256',
        ];
        return $date;
    }

    /**
     * 视频转码
     * @return string $json 返回结果
     */
    public function convertVodFile($fileId)
    {
        $data = array(
            'Action' => self::CONVERTVODFILE,
            'fileId' =>$fileId,
        );
        $data =array_merge($this->checkAuth(),$data);
        ksort($data);
        $str = 'POSTvod.api.qcloud.com/v2/index.php?'.http_build_query($data);
        $signature = base64_encode(hash_hmac('sha256', $str, self::SECRETKEY, true));
        $data2 = array(
            'Signature' => $signature,
        );
        $data =array_merge($data,$data2);
        $result = $this->httpPost(self::API_BASE_LIVE_URL_PREFIX , $data);
        if ($result) {
            $json = json_decode($result, true);
            dump($json);
        }
        return false;
    }


    /**
     * 获取视频信息V2
     * @return string $json 返回结果
     */
    public function getVideoInfo($fileId)
    {
        $data = array(
            'Action' => self::GETVIDEOINFO,
            'fileId' =>$fileId,
        );
        $data =array_merge($this->checkAuth(),$data);
        ksort($data);
        $str = 'POSTvod.api.qcloud.com/v2/index.php?'.http_build_query($data);
        $signature = base64_encode(hash_hmac('sha256', $str, self::SECRETKEY, true));
        $data2 = array(
            'Signature' => $signature,
        );
        $data =array_merge($data,$data2);
        $result = $this->httpPost(self::API_BASE_LIVE_URL_PREFIX , $data);
        if ($result) {
            $json = json_decode($result, true);
            dump($json);
        }
        return false;
    }

    /**
     * 获取视频信息V2
     * @return string $json 返回结果
     */
    public function describeVodPlayInfo($fileId)
    {
        $data = array(
            'Action' => self::DESCRIBEVODPLAYINFO,
            'fileId' =>$fileId,
        );
        $data =array_merge($this->checkAuth(),$data);
        ksort($data);
        $str = 'POSTvod.api.qcloud.com/v2/index.php?'.http_build_query($data);
        $signature = base64_encode(hash_hmac('sha256', $str, self::SECRETKEY, true));
        $data2 = array(
            'Signature' => $signature,
        );
        $data =array_merge($data,$data2);
        $result = $this->httpPost(self::API_BASE_LIVE_URL_PREFIX , $data);
        if ($result) {
            $json = json_decode($result, true);
            dump($json);
        }
        return false;
    }
}