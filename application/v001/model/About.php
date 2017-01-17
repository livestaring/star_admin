<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/13
 * Time: 15:13
 */

namespace app\v001\model;


class About
{

    public function bulletin()
    {

    }

    public function version($type)
    {
        $version = db('Version');
        $where['v_type'] = $type;
        $versionDB = $version->where($where)->order('id desc')->find();
        return $versionDB;
    }

    public function feedback()
    {

    }
}