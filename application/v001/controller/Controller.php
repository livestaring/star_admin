<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2016/12/12
 * Time: 14:25
 */

namespace app\v001\controller;

use app\v001\model\Model;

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
        $result = [
            'data' => $data,
            'code' => $code,
            'token' => $this->tokenProduce($token),
            'time' => $_SERVER['REQUEST_TIME'],
            'content'  => $content,
        ];
        echo json_encode($result);
    }

    /**
     * token生成
     */
    private function tokenProduce($name, $type = 'sha1')
    {
        if($name){
            $type  = is_callable($type) ? $type : 'md5';
            $token = call_user_func($type, $_SERVER['REQUEST_TIME_FLOAT']);
            cache('User-'.$name, $token, 15*24*60*60);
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
        if($name){
            cache('User-'.$name,null);
        }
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
        $code = rand(1000,9999);
        cache($phone.'-'.$code, $code,5*60);
        $result = "提醒您本次操作的验证码是：$code 有效期5分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线【Live Satr】";
        return $result;
    }
}