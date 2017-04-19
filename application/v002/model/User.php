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
        $where['su.s_udid'] = $udId;
        $where['su.s_status'] = 10;
        $where['su.s_type'] = 10;
        $data['list'] = $subscribe->field('ud.u_nickname,ud.u_avatar,sl.s_udid,sl.s_name,sl.s_booked')->alias('su')
            ->join('UsersDetail ud','su.s_follow = ud.id')
            ->join('StarList sl','su.s_follow = sl.s_udid')
            ->where($where)
            ->order('su.id desc')
            ->page($page,20)->select(false);
        $num = $subscribe->alias('su')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function myBooked($udId,$page)
    {
        $subscribe = Db::name('Subscribe');
        $where['su.s_udid'] = $udId;
        $where['su.s_status'] = 10;
        $where['su.s_type'] = 20;
        $data['list'] = $subscribe->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,sl.s_price')->alias('su')
            ->join('LiveList ll','ll.id = su.s_follow')
            ->join('UsersDetail ud','ll.l_udid = ud.id')
            ->join('StarList sl','ll.l_udid = sl.s_udid')
            ->where($where)
            ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
            ->page($page,20)->select();
        $num = $subscribe->alias('su')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function balance($udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetailDb = $usersDetail->field('u_balance')->where('id',$udId)->find();
        return $usersDetailDb;
    }

    public function info($udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetailDb = $usersDetail->field('u_username,u_nickname,u_phone,u_avatar,u_sex,u_country,u_province,u_city,u_region,u_balance,u_createtime,u_lasttime')->where('id',$udId)->find();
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
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_createtime,gl.g_name,gl.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('GiftList gl','o.o_money = gl.id')
            ->where($where)->page($page,20)->select();

        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        return $data;
    }

    public function packs($udId,$page)
    {
    	$where['o_receive'] = $udId;
    	$where['o_type'] = 10;
        $obtain = Db::name('Obtain');
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_money,o.o_createtime')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->where($where)->page($page,20)->select();
        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        $data['obtain'] = $obtain->where($where)->sum('o_money');
        return $data;
    }

    public function obtain($udId)
    {
        $data['prizes'] = $this->prizes($udId,1);
        $data['packs'] = $this->packs($udId,1);
        return $data;
    }
}