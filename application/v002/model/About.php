<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 自古逢秋多寂寞，尼玛我却干通宵
 */

namespace app\v002\model;

use think\Db;
use think\Request;

class About
{

    public function bulletin($page)
    {
        $bulletin = Db::name('Bulletin');
        $data['list'] = $bulletin->field('b_title,b_description,b_lasttime')
        					->where('b_type',10)->order('id desc')->page($page,20)->select();
        $num = $bulletin->where('b_type',10)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function version($type)
    {
        $version = Db::name('Version');
        $data = $version->field('v_description,v_number,v_digital,v_forcibly,v_link,v_createtime')
        			->where('v_type',$type)->order('id desc')->find();
        return $data;
    }

    public function feedback($udId,$title,$description,$type)
    {
        $bulletin = Db::name('Bulletin');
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
        $advertising = Db::name('Advertising');
        $where['a_digital'] = $digital;
        $where['a_type'] = $type;
        $data = $advertising->field('a_path,a_file')->where($where)->order('a_sort asc')->select();
        return $data;
    }

    public function upload($files)
    {
        $root = ROOT_PATH.IMG_LIVESTAR.VERSION_LIVESTAR.DS;
        $model = new Model();
        $request = Request::instance();
        $file =  $request->file('img');
        $paths = $root.'Default/'.$model->upPath();
        $info = $file->move($paths,$model->upName());
        if($info){
            $fileName = $info->getSaveName();
            $data['path'] = $model->upPath();
            $data['file'] = $fileName;
        }else{
            $data['code'] = 400;
            $data['error'] = $file->getError();
        }
        return $data;
    }

    public function search($udId,$content)
    {
        $starList = Db::name('StarList');
        $data['list'] = $starList->field('sl.s_udid as sid,sl.s_name,sl.s_booked,ud.u_avatar,ifnull(s.s_status, 20) as s_status')->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->join('Subscribe s','sl.s_udid = s.s_follow AND `s`.`s_udid` = '.$udId.' AND `s`.`s_type` = 10','LEFT')
             ->where('sl.s_name','like','%'.$content.'%')
            ->select();
        $data['num'] = count($data['list']);
        return $data;
    }

    public function grade($udid,$exp)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udid)->setInc('u_score',$exp);
    }
}
