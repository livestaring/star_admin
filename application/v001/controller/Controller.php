<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2016/12/12
 * Time: 14:25
 */

namespace app\v001\controller;


use think\Config;

class Controller
{
    public function return_api(array $data = [], $code = 100, $token = '',$content = [])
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

    public function sp_password($password)
    {
        $prefix = Config::get('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }


    public function verification_code($phone,$fun = "")
    {
        $code = rand(1000,9999);
        session("$phone.$code",$fun);
//        $result=rawurlencode("提醒您本次操作的验证码是：$code 有效期5分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线哦【Live Satr】");//get方法使用
        $result = "提醒您本次操作的验证码是：$code 有效期15分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线的【Live Satr】";
        return $result;
    }
}