<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/6
 * Time: 11:28
 */

namespace app\v001\model;

class Model
{

    public function tokenProduce($name, $type = 'sha1')
    {
        $type  = is_callable($type) ? $type : 'md5';
        $token = call_user_func($type, $_SERVER['REQUEST_TIME_FLOAT']);
        cache('User-'.$name, $token, 15*24*60*60);
        return $token;
    }

    public function tokenDestroy($name)
    {
        cache('User-'.$name,null);
    }

    public function spPassword($password)
    {
        $prefix = config('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }

    public function verifyCode($phone)
    {
        $code = rand(1000,9999);
        cache($phone.'-'.$code, $code,15*60);
        return $code;
    }
}