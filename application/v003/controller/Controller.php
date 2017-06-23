<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\controller;

use app\v003\model\Model;
use think\Log;

class Controller
{
    /**
     * 登录验证
     */
    public function authentication($udId,$token)
    {
        $sToken = cache('User-'.$udId);
        if($sToken) {
            if ($sToken === $token) {
                return true;
            }else{
                $code = 300;
                $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                $content = input('post.');
            }
        }else{
            $code = 300;
            $types['message'] = '登录超时,请先重新登录';
            $content = input('post.');
        }
        $this->returnApi($types,$code,false,$content);
        exit();
    }

    /**
     * 数据返回
     */
    public function returnApi($data = [], $code = 100, $token = '',$content = [])
    {
        if(empty($token) && $code == 200){
            $token = sha1(json_encode($data));
        }else{
            $token = $this->tokenProduce($token);
        }
        $result = [
            'data' => $data,
            'code' => $code,
            'token' => $token,
            'time' => $_SERVER['REQUEST_TIME'],
            'content'  => $content,
        ];
        Log::write(json_encode($result),'info');
        echo json_encode($result);
    }

    /**
     * token生成
     */
    private function tokenProduce($name, $type = 'sha1')
    {
        if($name){
            $model = new Model();
            $token = $model->tokenProduce($name,$type);
        }else{
            $token = NULL;
        }
        return $token;
    }

    /**
     * token销毁
     */
    public function tokenDestroy($name)
    {
        $model = new Model();
        $model->tokenDestroy($name);
    }

    /**
     * 密码生成
     */
    public function spPassword($password)
    {
        $model = new Model();
        $pass = $model->spPassword($password);
        return $pass;
    }

    /**
     * 验证码下发
     */
    public function verifyCode($phone)
    {
        $model = new Model();
        $code = $model->verifyCode($phone);
        $result = "提醒您本次操作的验证码是：$code 有效期15分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线【Live Satr】";
        return $result;
    }

    /**
     * @param  array $data 异步提交的数据
     */
    public function postData($data,$url)
    {
        $url=HTTP_LIVESTAR.VERSION_LIVESTAR.$url;
        $this->httpPost($url,$data);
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
            return $sContent;
        }
    }

    /**
     * 过滤表情
     */
    function filterEmoji($str)
    {
        $str = preg_replace_callback(
            '/./u',
            function (array $match) {
                return strlen($match[0]) >= 4 ? '' : $match[0];
            },
            $str);

        return $str;
    }
}