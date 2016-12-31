<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/15
 * Time: 20:46
 */

namespace app\v001\model;


use think\Db;
use qlive\Lives;

class Home
{

    public function liveList($sTime){
        $live = new Lives();
        //不同服务器可能存在时间差，目前是当前时间加300秒
        $list = $live->channelList($sTime+300);
        dump($list);
        return $list;
    }

    public function starType(){
        $config = db('Config');
        $where['c_type'] = 3;
        $where['c_enabled'] = 1;
        $configDb = $config->field('c_name,c_value,c_sort')->where($where)->select();
        return $configDb;
    }

    public function starList($date){
        $starlistDb = Db::query("
                          SELECT s_udid,s_name,u_avatar 
                          FROM ls_users_detail AS ud,ls_star_list AS sl 
                          WHERE sl.s_udid=ud.id AND sl.s_type=$date
                      ");
        return $starlistDb;
    }

    public function mySubscribe($udid){
        $subscribe = db('Subscribe');
        $usersDetail = db('UsersDetail');
        $starList = db('StarList');
        $where['s_udid'] = $udid;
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

    public function subscribe($udid,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udid;
        $where['s_follow'] = $follow;
        if($subscribe->where($where)->find()){
            $date['message'] = '您已关注过此用户';
        }else{
            $where['s_status'] = 1;
            $subscribe->insertGetId($where);
            $date['message'] = '关注成功';
        }
        return $date;
    }

    public function unSubscribe($udid,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udid;
        $where['s_follow'] = $follow;

        if($subscribe->where($where)->find()){
            $date['message'] = '您已尚未关注此用户';
        }else{
            $subscribe->where($where)->update(array('s_status'=>0));
            $date['message'] = '您已取消关注';
        }
        return $date;
    }
}