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

    public function livePlayUrl($streamId){
        $live = new Lives();
        $list = $live->getPlayUrl($streamId);
        return $list;
    }


    public function liveList($page,$status = 1){
        $page = $page*20;
        $live = db('Live');
        $liveDb = $live->field('l.l_channel,l.l_udid,l.l_like,l.l_click,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('l')
                        ->join('UsersDetail ud','l.l_udid = ud.id')
                        ->join('Star s','l.l_udid = s.s_udid')->where('l_status',$status)->limit($page.',20')->select();
        return $liveDb;
    }

    //废弃
    public function liveListCloud($page,$status = 1){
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
            $liveDb = $live->field('l.l_channel,l.l_udid,l.l_like,l.l_click,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('l')
                ->join('UsersDetail ud','l.l_udid = ud.id')
                ->join('Star s','l.l_udid = s.s_udid')->where('l_status',$status)->select();
        }else{
            $liveDb = array();
        }
        return $liveDb;
    }

    public function  advanceList($page)
    {
        $page = $page*20;
        $liveList = db('LiveList');
        $liveListDb = $liveList->field('ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_description,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('ll')
                                ->join('UsersDetail ud','ll.l_udid = ud.id')
                                ->join('Star s','ll.l_udid = s.s_udid')
                                ->where('ll.l_date','EGT','CURDATE()')
                                ->limit($page.',20')->select();
        return $liveListDb;
    }

    public function verify($udId,$channel,$price)
    {
        $live = db('Live');
        $liveDb = $live->where('l_channel',$channel)->find();
        $star = db('Star');
        $where['s_udid'] = $liveDb['l_udid'];
        $where['s_price'] = $price;
        if($star->where($where)->find()){
            $msg = $this->payment($udId,$channel,$price,$liveDb['l_udid']);
        }else{
            $msg['message'] = '支付金额与房间价格不匹配';
            $msg['code'] = 400;
        }
        return $msg;
    }

    public function payment($udId,$channel,$price,$receive)
    {
        $payment = db('Payment');
        $where['p_udid'] = $udId;
        $where['p_channel'] = $channel;
        if($payment->where($where)->find()){
            $msg['message'] = '您已支付过此次观看';
        }else{
            $where['p_price'] = $price;
            $where['p_receive'] = $receive;
            $payment->insert($where);
            $usersDetail = db('UsersDetail');
            $usersDetail->where('id',$udId)->setDec('u_balance',$price);
            $usersDetail->where('id',$receive)->setInc('u_balance',$price);
            $msg['message'] = '支付成功';
        }
        return $msg;
    }

    public function editRoom($udId,$channel,$status=0)
    {
        //$udId 用于IM加入聊天室
        switch ($status) {
            case 1:
                $live = db('Live');
                $live->where('l_channel',$channel)->setInc('l_click');
                $msg['url'] = $this->livePlayUrl($channel);
                $msg['message'] = '成功进入房间';
                break;
            case 3:
                $live = db('Live');
                $live->where('l_channel',$channel)->setDec('l_click');
                $msg['message'] = '成功退出房间';
                break;
            default:
                $msg['message'] = '请求状态错误';
        }
        return $msg;
    }

    public function likeRoom($channel)
    {
        $live = db('Live');
        $live->where('l_channel',$channel)->setInc('l_like');
        $list = $live->field('l_channel,l_like,l_click')->where('l_channel',$channel)->find();
        return $list;
    }

    public function starType(){
        $config = db('Config');
        $where['c_type'] = 3;
        $where['c_enabled'] = 1;
        $configDb = $config->field('c_name,c_value,c_sort')->where($where)->order('c_sort asc')->select();
        return $configDb;
    }

    public function starList($type){
        $starList = db('Star');
        $starListDb = $starList->field('s_udid,s_name,u_avatar')
            ->alias('s')->join('UsersDetail ud','s.s_udid = ud.id')->where('s_type',$type)->select();
        return $starListDb;
    }

    public function subscribe($udId,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $follow;
        $where['s_status'] = 1;
        if($subscribe->where($where)->find()){
            $msg['message'] = '您已关注过此用户';
        }else{
            $where['s_status'] = 0;
            if($subscribe->where($where)->find()){
                $subscribe->where($where)->update(array('s_status'=>1));
                $msg['message'] = '关注成功';
            }else{
                $where['s_status'] = 1;
                $subscribe->insert($where);
                $msg['message'] = '关注成功';
            }
        }
        return $msg;
    }

    public function unSubscribe($udId,$follow){
        $subscribe = db('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $follow;

        if($subscribe->where($where)->find()){
            $msg['message'] = '您已尚未关注此用户';
        }else{
            $subscribe->where($where)->update(array('s_status'=>0));
            $msg['message'] = '您已取消关注';
        }
        return $msg;
    }
}