<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 相见时难别亦难，天天逼逼进度慢
 */

namespace app\v002\model;

use qlive\Lives;
use qvideo\Videos;
use think\Db;

class Home
{

    public function livePlayUrl($streamId)
    {
        $live = new Lives();
        $list = $live->getPlayUrl($streamId);
        return $list;
    }


    public function liveList($page,$amount= 20)
    {
        $live = Db::name("Live");
        $data['list'] = $live->field("l.l_channel,l.l_udid,l.l_like,l.l_viewing,l.l_click,SEC_TO_TIME(TIMESTAMPDIFF(SECOND,l_createtime,NOW())) as l_createtime,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,FORMAT(sl.s_price /100,2) as s_price")->alias('l')
                        ->join('UsersDetail ud','l.l_udid = ud.id')
                        ->join('StarList sl','l.l_udid = sl.s_udid')
                        ->where('l_status',1)
                        ->order('l.l_top desc,l.l_status asc,l.id desc')
                        ->page($page,$amount)->select();
        $num = $live->where('l_status',1)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function playBackList($page,$amount= 20)
    {
        $live = Db::name("Live");
        $data['list'] = $live->field('l.id as lid,l.l_channel,l.l_udid,l.l_like,l.l_viewing,l.l_click,l.l_share,l.l_content,l.l_image,l.l_createtime,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image')->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where('l_status',9)
            ->order('l.l_top desc,l.l_status asc,l.id desc')
            ->page($page,$amount)->select();
        $num = $live->where('l_status',9)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function playBack ($suid,$page)
    {
        $live = Db::name("Live");
        $where['l.l_status'] = 9;
        $where['l.l_udid'] = $suid;
        $data['list'] = $live->field('l.id as lid,l.l_channel,l.l_udid,l.l_like,l.l_viewing,l.l_click,l.l_share,l.l_content,l.l_image,l.l_createtime,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image')->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where($where)
            ->order('l.l_top desc,l.l_status asc,l.id desc')
            ->page($page,20)->select();
        $num = $live->alias('l')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advanceList($udId,$page,$amount= 20)
    {
        $liveList = Db::name('LiveList');
        $data['list'] = $liveList->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ifnull(s.s_status, 20) AS booked,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,FORMAT(sl.s_price /100,2) as s_price')->alias('ll')
                                ->join('UsersDetail ud','ll.l_udid = ud.id')
                                ->join('StarList sl','ll.l_udid = sl.s_udid')
                                ->join('Subscribe s','ll.id = s.s_follow AND `s`.`s_udid` = '.$udId.' AND `s`.`s_type` = 20','LEFT')
                                ->where('ll.l_date','EGT','CURDATE()')
                                ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
                                ->page($page,$amount)->select();
        $num = $liveList->where('l_date','EGT','CURDATE()')->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advance($udId,$suid,$page)
    {
        $where['ll.l_date'] = ['EGT','CURDATE()'];
        $where['ll.l_udid'] = $suid;
        $liveList = Db::name('LiveList');
        $data['list'] = $liveList->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ifnull(s.s_status, 20) AS booked,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image,FORMAT(sl.s_price /100,2) as s_price')->alias('ll')
            ->join('UsersDetail ud','ll.l_udid = ud.id')
            ->join('StarList sl','ll.l_udid = sl.s_udid')
            ->join('Subscribe s','ll.id = s.s_follow AND `s`.`s_udid` = '.$udId.' AND `s`.`s_type` = 20','LEFT')
            ->where($where)
            ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
            ->page($page,20)->select();
        $num = $liveList->alias('ll')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function video($channel)
    {
        $live = Db::name('Live');
        $live->where('l_channel',$channel)->setInc('l_viewing');
        $liveDb = $live->where('l_channel',$channel)->find();
        $video = new Videos();
        $msg = $video->getVideoInfo($liveDb['l_video']);
        return $msg;
    }

    public function verify($udId,$channel,$price)
    {
        $live = Db::name('Live');
        $liveDb = $live->where('l_channel',$channel)->find();
        if($liveDb['l_status'] != 1){
            $msg['message'] = '直播已结束';
            $msg['code'] = 400;
        }else{
            $starList = Db::name('StarList');
            $where['s_udid'] = $liveDb['l_udid'];
            $where['s_price'] = $price;
            if($starList->where($where)->find()){
                $msg = $this->payment($udId,$channel,$price,$liveDb['l_udid']);
            }else{
                $msg['message'] = '支付金额与房间价格不匹配';
                $msg['code'] = 400;
            }
        }
        return $msg;
    }
    public function payment($udId,$channel,$price,$receive)
    {
        $payment = Db::name('Payment');
        $where['p_udid'] = $udId;
        $where['p_channel'] = $channel;
        if($payment->where($where)->find()){
            $msg['message'] = '您已支付过此次观看';
        }else{
            $where['p_price'] = $price;
            $where['p_receive'] = $receive;
            $payment->insert($where);
            $starList = Db::name('StarList');
            $star = $starList->where('s_udid',$receive)->find();

            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setDec('u_balance',$price);
            $usersDetail->where('id',$udId)->setInc('u_use',$price);
            $usersDetail->where('id',$receive)->setInc('u_balance',$price * ($star['s_ratio']/100));
            $usersDetail->where('id',$receive)->setInc('u_obtain',$price);
            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setInc('u_score',$price *30);
            $msg['message'] = '支付成功';

            $data['d_udid'] = $udId;
            $data['d_cid'] = 101;
            $data['d_channel'] = $channel;
            $data['d_type'] = 20;
            $data['d_number'] = 3;
            $depot = Db::name('Depot');
            $depot->insert($data);
        }
        $user = new User();
        $balance = $user->balance($udId);
        $msg['u_balance'] = $balance['u_balance'];
        return $msg;
    }

    public function editRoom($udId,$channel,$status=0)
    {
        $live = Db::name('Live');
        switch ($status) {
            case 1:
                $live->where('l_channel',$channel)->setInc('l_click');
                $live->where('l_channel',$channel)->setInc('l_viewing');
                $msg['url'] = $this->livePlayUrl($channel);
                $msg['message'] = '成功进入房间';
                $msg['msg'] = WARNING_LIVE;
                $usersDetail = Db::name('UsersDetail');
                $usersDetail->where('id',$udId)->setInc('u_score',20);

                $depot = Db::name('Depot');
                $where['d_udid'] = $udId;
                $where['d_type'] = 20;
                $where['d_channel'] = $channel;
                $free = $depot->where($where)->sum('d_number');
                if(!$free){
                    $free = 0;
                }
                $msg['free'] = $free;
                break;
            case 3:
                $live->where('l_channel',$channel)->setDec('l_click');
                $msg['message'] = '成功退出房间';
                break;
            default:
                $msg['message'] = '当前房间暂无直播';
        }
        return $msg;
    }

    public function liveInfo($udId,$sid,$channel)
    {
        $starList = Db::name('StarList');
        $data = $starList->field('ud.u_avatar,ud.u_obtain,sl.s_udid,sl.s_name,sl.s_booked,ifnull(s.s_status, 20) as booked')->alias('sl')
            ->join('Subscribe s','sl.s_udid = s.s_follow AND s.s_udid = '.$udId.' AND s.s_type = 10','LEFT')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('sl.s_udid',$sid)->find();

        $live = Db::name('Live');
        $l_click = $live->field('l_click,l_viewing')->where('l_channel',$channel)->find();
        $data['l_click'] = $l_click['l_click'];
        $data['l_viewing'] = $l_click['l_viewing'];
        $payment = Db::name('Payment');
        $data['list'] = $payment->field('ud.u_avatar,ud.u_score')->alias('p')
            ->join('UsersDetail ud','p.p_udid = ud.id')
            ->where('p.p_channel',$channel)->limit(5)->order('p.id desc')->select();

        return $data;
    }

    public function likeRoom($udId,$channel)
    {
        $live = Db::name('Live');
        $live->where('l_channel',$channel)->setInc('l_like');
        $list = $live->field('l_channel,l_like,l_click')->where('l_channel',$channel)->find();
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udId)->setInc('u_score',3);
        return $list;
    }

    public function starList($udId,$page)
    {
        $starList = Db::name('StarList');
        $data['list'] = $starList->field('sl.s_udid,sl.s_name,sl.s_booked,ud.u_avatar,ifnull(s.s_status, 20) as booked,ifnull(l.l_status, 0) as live,count(ll.id) advance')
            ->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->join('Subscribe s','sl.s_udid = s.s_follow AND `s`.`s_udid` = '.$udId.' AND `s`.`s_type` = 10','LEFT')
            ->join('Live l','l.l_status = 1 AND sl.s_udid = l.l_udid','LEFT')
            ->join('LiveList ll','sl.s_udid = ll.l_udid AND concat(ll.l_date, '."' '".',ll.l_endtime) > NOW()','LEFT')
            ->group('sl.s_udid')
            ->page($page,20)->select();
        $num = $starList->count();
        $data['num'] = $num;
        $data['page'] = $page;
        $user = new User();
        $mySubscribe = $user->mySubscribe($udId,1);
        $data['subscribe'] = $mySubscribe['num'];
        return $data;
    }

    public function booked($udId,$follow)
    {
        $subscribe = Db::name('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $follow;
        $where['s_type'] = 20;
        $Subscribe = $subscribe->where($where)->find();
        $status = 0;
        if($Subscribe){
            $status = $Subscribe['s_status'];
        }
        switch ($status){
            case 10:
                $msg['message'] = '您已取消订阅';
                $msg['status'] = '20';
                $subscribe->where($where)->setField('s_status', 20);
                $liveList = Db::name('LiveList');
                $liveList->where('id',$follow)->setDec('l_booked');
                break;
            case 20:
                $msg['message'] = '订阅成功';
                $msg['status'] = '10';
                $subscribe->where($where)->setField('s_status', 10);
                $liveList = Db::name('LiveList');
                $liveList->where('id',$follow)->setInc('l_booked');
                break;
            default:
                $msg['message'] = '订阅成功';
                $msg['status'] = '10';
                $where['s_status'] = 10;
                $subscribe->insert($where);
                $liveList = Db::name('LiveList');
                $liveList->where('id',$follow)->setInc('l_booked');
                break;
        }
        $liveListDb = $liveList->where('id',$follow)->find();
        $msg['lid'] = $liveListDb['id'];
        $msg['number'] = $liveListDb['l_booked'];
        return $msg;
    }

    public function shout($udId,$shout)
    {
        $subscribe = Db::name('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $shout;
        $where['s_type'] = 30;
        $Subscribe = $subscribe->where($where)->find();
        $status = 0;
        if($Subscribe){
            $status = $Subscribe['s_status'];
        }
        switch ($status){
            case 10:
                $msg['message'] = '您已取消点亮';
                $msg['status'] = '20';
                $subscribe->where($where)->setField('s_status', 20);
                $shoutList = Db::name('ShoutList');
                $shoutList->where('id',$shout)->setDec('s_number');
                break;
            case 20:
                $msg['message'] = '点亮成功';
                $msg['status'] = '10';
                $subscribe->where($where)->setField('s_status', 10);
                $shoutList = Db::name('ShoutList');
                $shoutList->where('id',$shout)->setInc('s_number');
                break;
            default:
                $msg['message'] = '点亮成功';
                $msg['status'] = '10';
                $where['s_status'] = 10;
                $subscribe->insert($where);
                $shoutList = Db::name('ShoutList');
                $shoutList->where('id',$shout)->setInc('s_number');
                $usersDetail = Db::name('UsersDetail');
                $usersDetail->where('id',$udId)->setInc('u_score',8);
                break;
        }
        $shoutListDb = $shoutList->where('id',$shout)->find();
        $msg['sid'] = $shoutListDb['id'];
        $msg['number'] = $shoutListDb['s_number'];
        return $msg;
    }

    public function shoutList($udId,$page,$shout=20)
    {
        $where['sl.s_status'] = ['eq',10];
        $shoutList = Db::name('ShoutList');
        $data['list'] = $shoutList->field('sl.id as sid,sl.s_name,sl.s_image,sl.s_comment,sl.s_number + sl.s_virtual as s_number,count(s.s_follow) as num')->alias('sl')
            ->join('Subscribe s','sl.id = s.s_follow AND s.s_udid = '.$udId.' AND s.s_type = 30','LEFT')
            ->where($where)
            ->group('sl.id,s.s_follow')
            ->order('sl.s_number desc')
            ->page($page,$shout)->select();
        $num = $shoutList->alias('sl')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }


    public function star($udId,$sid)
    {
        $starList = Db::name('StarList');
        $data['star'] = $starList->field('ud.u_avatar,ud.u_obtain,sl.s_udid,sl.s_name,sl.s_backdrop,sl.s_booked,sl.s_musictype,ifnull(s.s_status, 20) as booked')->alias('sl')
            ->join('Subscribe s','sl.s_udid = s.s_follow AND s.s_udid = '.$udId.' AND s.s_type = 10','LEFT')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('sl.s_udid',$sid)->find();
        $live = Db::name("Live");
        $data['live'] = $live->where('l_udid',$sid)->count();
        $star = new Star();
        $advance = $star->starHome($sid,1);
        $data['advance'] = $advance['num'];
        $playBack = $this->playBack($sid,1);
        $data['playBack'] = $playBack['num'];
        $data['guard'] = $star->guard($sid,1);
        $circle = $star->circle($sid,1);
        $data['circle'] = $circle['num'];
        return $data;
    }

    public function shareLive($udId,$lid)
    {
        $live = Db::name('Live');
        $live->where('id',$lid)->setInc('l_share');
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udId)->setInc('u_score',10);
        return $msg['message'] = '分享成功';
    }
}