<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/15
 * Time: 20:46
 */

namespace app\v001\model;

use qlive\Lives;

class Home
{
    public function livePushUrl($streamId, $time){
        $live = new Lives();
        $list = $live->getPushUrl($streamId, $time);
        return $list;
    }

    public function livePlayUrl($streamId){
        $live = new Lives();
        $list = $live->getPlayUrl($streamId);
        return $list;
    }

    public function starHome ($udId)
    {
        $liveList = db('LiveList');
        $listWhere['l_udid'] = $udId;
        $liveListDb = $liveList->where($listWhere)->select();
        return $liveListDb;
    }

    public function liveList($page,$status = 1){
        $lives = new Lives();
        //不同服务器可能存在时间差，目前是当前时间加300秒
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,$page,$status);
        $types = array();
        foreach ($lists as $list){
            if($list['channel_status'] == $status){
                $channelId =  explode('_',$list['channel_id']);
                $types[] = $channelId[1];
            }
        }
        if($types){
            $live = db('Live');
            $where['l_status'] = $status;
            $liveDb = $live->field('l.l_channel,l.l_udid,l.l_like,l.l_click,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,sl.s_price')->alias('l')
                            ->join('UsersDetail ud','l.l_udid = ud.id')
                            ->join('StarList sl','l.l_udid = sl.udid')->where($where)->select();
        }else{
            $liveDb = array();
        }
        return $liveDb;
    }

    public function  advance($udId,$date,$star,$end,$price)
    {
        $liveList = db('LiveList');
        $where['l_udid'] = $udId;
        $where['l_date'] = $date;
        $where['l_startime'] = $star;
        $where['l_endtime'] = $end;
        db('StarList')->where('s_udid',$udId)->update(array('s_price'=>$price));
        if($liveList->insertGetId($where)){
            $date['message'] = '预播信息已创建';
        }else{
            $date['message'] = '预播信息创建失败';
        }
        return $date;
    }

    public function  advanceEnter($udId)
    {
        $starList = db('StarList');
        $where['s_udid'] = $udId;
        $date = $starList->field('s_udid,s_name,s_price,s_image,s_lasttime')->where($where)->find();
        return $date;
    }

    public function  advanceList($page)
    {
        $page = $page*20;
        $liveList = db('LiveList');
        $liveListDb = $liveList->field('ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ud.u_nickname,sl.s_name,sl.s_image,sl.s_price')->alias('ll')
                                ->join('UsersDetail ud','ll.l_udid = ud.id')
                                ->join('StarList sl','ll.l_udid = sl.udid')
                                ->limit($page.',20')->select();
        return $liveListDb;
    }

    public function openPlay($udId)
    {
        $time = strtotime(date('Y-m-d H:i'));
        $txTime = strtoupper(base_convert(strtotime($time),10,16));
        $channel =$udId.'-'.$txTime;
        $list = $this->livePushUrl($channel,$time+86400);
        $where['l_channel'] = $channel;
        $where['l_udid'] = $udId;
        $where['l_status'] = 1;
        $live = db('Live');
        if(!$live->where($where)->find()){
            $live->insertGetId($where);
        }

        return $list;

    }

    public function enterRoom($channel)
    {
        $live = db('Live');
        $where['l_channel'] = $channel;
        $live->where($where)->setInc('l_click');
        $list = $this->livePlayUrl($channel);
        return $list;
    }

    public function leaveRoom($channel)
    {
        $live = db('Live');
        $where['l_channel'] = $channel;
        $live->where($where)->setDec('l_click');
        $date['message'] = '成功退出房间';
        return $date;
    }

    public function likeRoom($channel)
    {
        $live = db('Live');
        $where['l_channel'] = $channel;
        $live->where($where)->setInc('l_like');
        $list = $live->field('l_channel,l_like,l_click')->where($where)->find();
        return $list;
    }

    public function liveGetStatus($sTime,$channelId){
        $live = new Lives();
        $list = $live->channelGetStatus($sTime+300,$channelId);
        return $list;
    }

    public function liveSetStatus($channelId,$status = 0){
        $live = new Lives();
        $list = $live->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$channelId,$status);
        return $list;
    }

    public function starType(){
        $config = db('Config');
        $where['c_type'] = 3;
        $where['c_enabled'] = 1;
        $configDb = $config->field('c_name,c_value,c_sort')->where($where)->order('c_sort asc')->select();
        return $configDb;
    }

    public function starList($date){
        $starList = db('StarList');
        $where['s_type'] = $date;
        $starlistDb = $starList->field('s_udid,s_name,u_avatar')
            ->alias('sl')->join('UsersDetail ud','sl.s_udid = ud.id')->where($where)->select();
        return $starlistDb;
    }

    public function mySubscribe($udId){
        $subscribe = db('Subscribe');
        $usersDetail = db('UsersDetail');
        $starList = db('StarList');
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

    public function subscribe($udId,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udId;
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

    public function unSubscribe($udId,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udId;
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