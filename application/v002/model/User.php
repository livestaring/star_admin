<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 高楼大厦平地起，代码还得字字敲
 */

namespace app\v002\model;

use think\Db;

class User
{
    public function mySubscribe($udId,$page)
    {
        $subscribe = Db::name('Subscribe');
        $where['s.s_udid'] = $udId;
        $where['s.s_status'] = 10;
        $where['s.s_type'] = 10;
        $data['list'] = $subscribe->field('ud.u_nickname,ud.u_avatar,ifnull(l.l_status, 0) as live,sl.s_udid,sl.s_name,sl.s_booked')->alias('s')
            ->join('UsersDetail ud','s.s_follow = ud.id')
            ->join('StarList sl','s.s_follow = sl.s_udid')
            ->join('Live l','l.l_status = 1 AND s.s_follow = l.l_udid','LEFT')
            ->where($where)
            ->order('s.id desc')
            ->page($page,20)->select();
        $num = $subscribe->alias('s')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function myBooked($udId,$page)
    {
        $subscribe = Db::name('Subscribe');
        $where['s.s_udid'] = $udId;
        $where['s.s_status'] = 10;
        $where['s.s_type'] = 20;
        $data['list'] = $subscribe->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,sl.s_price')->alias('s')
            ->join('LiveList ll','ll.id = s.s_follow')
            ->join('UsersDetail ud','ll.l_udid = ud.id')
            ->join('StarList sl','ll.l_udid = sl.s_udid')
            ->where($where)
            ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
            ->page($page,20)->select();
        $num = $subscribe->alias('s')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function balance($udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetailDb = $usersDetail->field('u_balance')->where('id',$udId)->find();
        $usersDetailDb['u_balance'] =$usersDetailDb['u_balance']/100;
        return $usersDetailDb;
    }

    public function subscribe($udId,$follow)
    {
        $subscribe = Db::name('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $follow;
        $where['s_type'] = 10;
        $Subscribe = $subscribe->where($where)->find();
        $status = 0;
        if($Subscribe){
            $status = $Subscribe['s_status'];
        }
        switch ($status){
            case 10:
                $msg['message'] = '您已取消关注';
                $msg['status'] = '20';
                $subscribe->where($where)->setField('s_status', 20);
                $starList = Db::name('StarList');
                $starList->where('s_udid',$follow)->setDec('s_booked');
                break;
            case 20:
                $msg['message'] = '关注成功';
                $msg['status'] = '10';
                $subscribe->where($where)->setField('s_status', 10);
                $starList = Db::name('StarList');
                $starList->where('s_udid',$follow)->setInc('s_booked');
                break;
            default:
                $msg['message'] = '关注成功';
                $msg['status'] = '10';
                $where['s_status'] = 10;
                $subscribe->insert($where);
                $starList = Db::name('StarList');
                $starList->where('s_udid',$follow)->setInc('s_booked');
                break;
        }
        $starListDb = $starList->where('s_udid',$follow)->find();
        if($status != 10){
            $message = new Message();
            $receives[]['udid'] =$follow;
            $message->msgSends($udId,$receives,10);
        }
        $msg['sid'] = $starListDb['s_udid'];
        $msg['number'] = $starListDb['s_booked'];
        $mySubscribe = $this->mySubscribe($udId,1);
        $msg['num'] = $mySubscribe['num'];
        return $msg;
    }

    public function prizes($udId,$page)
    {
    	$where['o_receive'] = $udId;
    	$where['o_type'] = 20;
        $obtain = Db::name('Obtain');
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_type,o.o_createtime,gl.g_name,gl.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('GiftList gl','o.o_money = gl.id')
            ->where($where)->page($page,20)
            ->order('o.o_createtime desc')->select();

        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        return $data;
    }

    public function packs($udId,$page)
    {
    	$where['o_receive'] = $udId;
    	$where['o_type'] = 10;
        $obtain = Db::name('Obtain');
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_money,o.o_type,o.o_createtime')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->where($where)->page($page,20)
            ->order('o.o_createtime desc')->select();
        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        $money = $obtain->where($where)->sum('o_money');
        if(!$money){
            $money = 0;
        }
        $data['obtain'] = $money;
        return $data;
    }

    public function obtain($udId,$page)
    {
        $prizes = $this->prizes($udId,$page);
        $packs = $this->packs($udId,$page);
        $list = array_merge($prizes['list'], $packs['list']);
        $model = new Model();
        $data['list'] = $model->listOrder($list,'o_createtime','desc');
        $data['num'] = count($data['list']);
        $data['page'] = $page;
        return $data;
    }

    public function edit($udId,$nickname,$sex,$province,$city,$region,$age,$path,$file)
    {
        $usersDetail = Db::name('UsersDetail');
        if(!empty($nickname)){
            $data['u_nickname'] = $nickname;
        }
        if(!empty($sex)){
            $data['u_sex'] = $sex;
        }
        if(!empty($age)){
            $data['u_age'] = $age;
        }
        if(!empty($province) && !empty($city) && !empty($region)){
            $data['u_province'] = $province;
            $data['u_city'] = $city;
            $data['u_region'] = $region;
        }
        if($path && $file){
            $model = new Model();
            $avatar = $usersDetail->field('u_avatar')->where('id',$udId)->find();
            $imgUrl = parse_url($avatar['u_avatar']);
            $hostUrl = parse_url(HTTP_WEB);
            if($imgUrl['host'] == $hostUrl['host']){
                $model->deleteImg($imgUrl['path']);
            }
            $model->moveImg($path,$file,1);
            $data['u_avatar'] = HTTP_WEB.DS.$path.$file;
        }
        if($usersDetail->where('id',$udId)->update($data)){
            $msg['message'] = '用户资料更新成功';
        }else{
            $msg['message'] = '用户资料更新失败';
        }
        return $msg;
    }
}