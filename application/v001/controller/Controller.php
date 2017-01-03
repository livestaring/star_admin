<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2016/12/12
 * Time: 14:25
 */

namespace app\v001\controller;

class Controller
{
    public function authentication($udId,$token){
        return true;
        $sToken = session($udId);
        if($sToken) {
            if (!empty($sToken[$token])) {
                return true;
            }else{
                $code = 400;
                $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                $content = input('post.');
            }
        }else{
            $code = 400;
            $types['message'] = '登录超时,请先重新登录';
            $content = input('post.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    public function returnApi(array $data = [], $code = 100, $token = '',$content = [])
    {
        $result = [
            'data' => $data,
            'code' => $code,
            'token' => $this->token($token),
            'time' => $_SERVER['REQUEST_TIME'],
            'content'  => $content,
        ];
        echo json_encode($result);
    }

    //token生成
    private function token($name, $type = 'sha1')
    {
        if($name){
            $token = request()->token($name, $type);
        }else{
            $token = NULL;
        }
        return $token;
    }

    public function spPassword($password)
    {
        $prefix = config('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }

    public function verificationCode($phone,$fun = "")
    {
        $code = rand(1000,9999);
        session("$phone.$code",$fun);
//        $result=rawurlencode("提醒您本次操作的验证码是：$code 有效期5分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线哦【Live Satr】");//get方法使用
        $result = "提醒您本次操作的验证码是：$code 有效期15分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线的【Live Satr】";
        return $result;
    }
}