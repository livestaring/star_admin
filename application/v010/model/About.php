<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/1/13
 * Time: 15:13
 * Content: 自古逢秋多寂寞，尼玛我却干通宵
 */

namespace app\v010\model;

class About
{

    public function bulletin()
    {
        $bulletin = db('Bulletin');
        $bulletinDB = $bulletin->field('b_title,b_description,b_lasttime')
        					->where('b_type',10)->order('id desc')->find();
        return $bulletinDB;
    }

    public function version($type)
    {
        $version = db('Version');
        $versionDB = $version->field('v_description,v_number,v_digital,v_forcibly,v_link,v_createtime')
        			->where('v_type',$type)->order('id desc')->find();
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
		
    public function advertising($digital,$type)
    {
        $advertising = db('Advertising');
        $where['a_digital'] = $digital;
        $where['a_type'] = $type;
        $advertisingDb = $advertising->field('a_path,a_file')->where($where)->order('a_sort asc')->select();
        return $advertisingDb;
    }
}