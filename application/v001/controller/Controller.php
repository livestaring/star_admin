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
    public function return_api($data = [], $code = 200, $token = '', $content = [])
    {
        $arr['data'] = $data;
        $arr['code'] = $code;
        $arr['token'] = $token;
        $arr['content'] = $content;
        return json_encode($arr);
    }

    public function sp_password($password){
        $prefix = Config::get('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }
}