<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/13
 * Time: 15:13
 * Content: 自古逢秋多寂寞，尼玛我却干通宵
 */

namespace app\v001\model;

class About
{

    public function bulletin()
    {
        $bulletin = db('Bulletin');
        $where['b_type'] = 10;
        $bulletinDB = $bulletin->where($where)->order('id desc')->find();
        return $bulletinDB;
    }

    public function version($type)
    {
        $version = db('Version');
        $where['v_type'] = $type;
        $versionDB = $version->where($where)->order('id desc')->find();
        return $versionDB;
    }

    public function feedback($udId,$title,$description,$type)
    {
        $bulletin = db('Bulletin');
        $where['b_udid'] = $udId;
        $where['b_title'] = $title;
        $where['b_description'] = $description;
        $where['b_type'] = $type;
        if(!$bulletin->where($where)->find()){
            $bulletin->insert($where);
            $msg['message'] = '反馈已提交。';
        }else{
            $msg['message'] = '请勿重复提交。';
            $msg['code'] = 400;
        }
        return $msg;
    }
		
    public function advertising()
    {
        $bulletin = db('Bulletin');
        $where['b_type'] = 10;
        $bulletinDB = $bulletin->where($where)->order('id desc')->find();
        return $bulletinDB;
    }
}