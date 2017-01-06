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
    public function spPassword($password)
    {
        $prefix = config('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }
}