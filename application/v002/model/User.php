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
        $data['list'] = $subscribe->field('ud.u_nickname,ud.u_avatar,s.s_udid,s.s_name')->alias('su')
            ->join('UsersDetail ud','su.s_follow = ud.id')
            ->join('Star s','su.s_follow = s.s_udid')
            ->where($where)
            ->order('su.id desc')
            ->limit(($page - 1)*20 .',20')->select();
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
        $data['list'] = $subscribe->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('su')
            ->join('LiveList ll','ll.id = su.s_follow')
            ->join('UsersDetail ud','ll.l_udid = ud.id')
            ->join('Star s','ll.l_udid = s.s_udid')
            ->where($where)
            ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
            ->limit(($page - 1)*20 .',20')->select();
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
        $usersDetailDb = $usersDetail->field('u_username,u_nickname,u_phone,u_avatar,u_sex,u_balance,u_createtime,u_lasttime')->where('id',$udId)->find();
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
                break;
            case 20:
                $msg['message'] = '关注成功';
                $msg['status'] = '10';
                $subscribe->where($where)->setField('s_status', 10);
                break;
            default:
                $msg['message'] = '关注成功';
                $msg['status'] = '10';
                $where['s_status'] = 10;
                $subscribe->insert($where);
                break;
        }
        $message = new Message();
        $receives[]['udid'] =$follow;
        $message->msgSends($udId,$receives,10);
        return $msg;
    }

    public function prizes($udId,$page)
    {
        $obtainPrizes = Db::name('ObtainPrizes');
        $data['list'] = $obtainPrizes->field('ud.u_nickname,ud.u_avatar,o.o_createtime,gl.g_name,gl.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('GiftList gl','o.o_glid = gl.id')->where('o_receive',$udId)->limit(($page - 1)*20 .',20')->select();

        $data['num'] = $obtainPrizes->where('o_receive',$udId)->count();
        $data['page'] = $page;
        return $data;
    }

    public function packs($udId,$page)
    {
        $obtainPacks = Db::name('ObtainPacks');
        $data['list'] = $obtainPacks->field('ud.u_nickname,ud.u_avatar,o.o_money,o.o_createtime')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->where('o_receive',$udId)->limit(($page - 1)*20 .',20')->select();
        $data['num'] = $obtainPacks->where('o_receive',$udId)->count();
        $data['page'] = $page;
        return $data;
    }
}