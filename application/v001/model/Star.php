<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/4
 * Time: 21:01
 */

namespace app\v001\model;

use qlive\Lives;
use qmessage\Message;

class Star
{
    public function livePushUrl($streamId, $time){
        $live = new Lives();
        $list['rtmp'] = $live->getPushUrl($streamId, $time);
        $list['channel'] = $streamId;
        return $list;
    }

    public function starHome ($udId)
    {
        $liveList = db('LiveList');
        $where['l_udid'] = $udId;
        $liveListDb = $liveList->where($where)->select();
        return $liveListDb;
    }

    public function  advanceEnter($udId)
    {
        $starList = db('Star');
        $where['s_udid'] = $udId;
        $date = $starList->field('s_udid,s_name,s_price,s_image,s_lasttime')->where($where)->find();
        return $date;
    }

    public function  advance($udId,$date,$star,$end,$price)
    {
        $liveList = db('LiveList');
        $where['l_udid'] = $udId;
        $where['l_date'] = $date;
        $where['l_startime'] = $star;
        $where['l_endtime'] = $end;
        $starList = db('Star');
        $starList->where('s_udid',$udId)->update(array('s_price'=>$price));
        if($liveList->insert($where)){
            $msg['message'] = '信息已创建';
        }else{
            $msg['message'] = '信息创建失败';
        }
        return $msg;
    }

    public function openPlay($udId)
    {
        $time = strtotime(date('Y-m-d H:i'));
        $channel =$udId.'-'.dechex($time);
        $list = $this->livePushUrl($channel,$time+86400);
        $message = new Message();
        $list['group'] = $message->create_group(array('AVChatRoom',$channel,$udId));
        $where['l_channel'] = $channel;
        $where['l_udid'] = $udId;
        $where['l_status'] = 0;
        $live = db('Live');
        if(!$live->where($where)->find()){
            $live->insert($where);
        }
        return $list;

    }

    public function editRoom($udId,$channel,$status=0)
    {
        //$udId 用于IM加入聊天室
        switch ($status) {
            case 1:
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $live = db('Live');
                $live->where($where)->update(array('l_status'=>1));
                $msg['message'] = '已经开始直播';
                $message = new Message();
                $list['group'] = $message->create_group(array('AVChatRoom',$channel,$udId));
                break;
            case 3:
                $live = new Lives();
                $live->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$channel,0);
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $live = db('Live');
                $live->where($where)->update(array('l_status'=>3));
                $msg['message'] = '关闭直播，退出房间';
                $message = new Message();
                $list['group'] = $message->destroy_group(array($channel));
                break;
            default:
                $msg['message'] = '请求状态错误';
        }
        return $msg;
    }

    public function liveGetStatus($sTime,$channel){
        $live = new Lives();
        $list = $live->channelGetStatus($sTime+300,$channel);
        return $list;
    }
}