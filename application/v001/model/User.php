<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/6
 * Time: 10:41
 */

namespace app\v001\model;


class User
{
    public function mySubscribe($udId)
    {
        $subscribe = db('Subscribe');
        $usersDetail = db('UsersDetail');
        $starList = db('Star');
        $where['s_udid'] = $udId;
        $where['s_status'] = 1;
        $subscribeDb = $subscribe->where($where)->select();
        if($subscribeDb){
            foreach ($subscribeDb as $k=> $s_db){
                $sids[$k] = $s_db['s_follow'];
            }
            $detailDb = $usersDetail->field('u_nickname,u_avatar')->where('id','in',$sids)->select();
            if($detailDb){
                foreach ($detailDb as $k=> $u_db){
                    $users[$k]['u_nickname'] = $u_db['u_nickname'];
                    $users[$k]['u_avatar'] = $u_db['u_avatar'];
                }
            }
            $listDb = $starList->field('s_udid,s_name')->where('s_udid','in',$sids)->select();
            if($listDb){
                foreach ($listDb as $k=> $sl_db){
                    $users[$k]['s_udid'] = $sl_db['s_udid'];
                    $users[$k]['s_name'] = $sl_db['s_name'];
                }
            }
            $users['num'] = count($subscribeDb);
        }else{
            $users['num'] = 0;
        }
        return $users;
    }

    public function balance($udId)
    {

        $usersDetail = db('UsersDetail');
        $usersDetailDb = $usersDetail->field('u_balance')->where('id',$udId)->find();
        return $usersDetailDb;
    }

    public function info($udId)
    {

        $usersDetail = db('UsersDetail');
        $usersDetailDb = $usersDetail->field('u_username,u_nickname,u_phone,u_avatar,u_sex,u_balance,u_createtime,u_lasttime')->where('id',$udId)->find();
        return $usersDetailDb;
    }
}