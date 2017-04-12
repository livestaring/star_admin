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
        $data['list'] = $live->field("l.l_channel,l.l_udid,l.l_group,l.l_like,l.l_viewing,l.l_click,SEC_TO_TIME(TIMESTAMPDIFF(SECOND,l_createtime,NOW())) as l_createtime,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price")->alias('l')
                        ->join('UsersDetail ud','l.l_udid = ud.id')
                        ->join('Star s','l.l_udid = s.s_udid')
                        ->where('l_status',1)
                        ->order('l.l_top desc,l.l_status asc,l.id desc')
                        ->limit(($page - 1)*$amount .','.$amount)->select();
        $num = $live->where('l_status',1)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function playBack($page,$amount= 20)
    {
        $live = Db::name("Live");
        $data['list'] = $live->field('l.l_channel,l.l_udid,l.l_group,l.l_like,l.l_viewing,l.l_click,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('Star s','l.l_udid = s.s_udid')
            ->where('l_status',3)
            ->order('l.l_top desc,l.l_status asc,l.id desc')
            ->limit(($page - 1)*$amount .','.$amount)->select();
        $num = $live->where('l_status',3)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advanceList($page,$amount= 20)
    {
        $liveList = Db::name('LiveList');
        $data['list'] = $liveList->field('ll.id as l_id,ll.l_udid,ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ud.u_nickname,ud.u_avatar,s.s_name,s.s_image,s.s_price')->alias('ll')
                                ->join('UsersDetail ud','ll.l_udid = ud.id')
                                ->join('Star s','ll.l_udid = s.s_udid')
                                ->where('ll.l_date','EGT','CURDATE()')
                                ->order('ll.l_top desc,ll.l_status asc,ll.id desc')
                                ->limit(($page - 1)*$amount .','.$amount)->select();
        $num = $liveList->where('l_date','EGT','CURDATE()')->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function verify($udId,$channel,$price)
    {
        $live = Db::name('Live');
        $liveDb = $live->where('l_channel',$channel)->find();
        $star = Db::name('Star');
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
        $payment = Db::name('Payment');
        $where['p_udid'] = $udId;
        $where['p_channel'] = $channel;
        if($payment->where($where)->find()){
            $msg['message'] = '您已支付过此次观看';
        }else{
            $where['p_price'] = $price;
            $where['p_receive'] = $receive;
            $payment->insert($where);
            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setDec('u_balance',$price);
            $usersDetail->where('id',$udId)->setInc('u_score',$price);
            $usersDetail->where('id',$receive)->setInc('u_balance',$price);
            $msg['message'] = '支付成功';
        }
        return $msg;
    }

    public function editRoom($channel,$status=0)
    {
        $live = Db::name('Live');
        switch ($status) {
            case 1:
                $live->where('l_channel',$channel)->setInc('l_click');
                $live->where('l_channel',$channel)->setInc('l_viewing');
                $msg['url'] = $this->livePlayUrl($channel);
                $msg['message'] = '成功进入房间';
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

    public function likeRoom($channel)
    {
        $live = Db::name('Live');
        $live->where('l_channel',$channel)->setInc('l_like');
        $list = $live->field('l_channel,l_like,l_click')->where('l_channel',$channel)->find();
        return $list;
    }

    public function starType()
    {
        $config = Db::name('Config');
        $where['c_parent'] = 30;
        $where['c_type'] = 3;
        $where['c_enabled'] = 1;
        $configDb = $config->field('c_name,c_value')->where($where)->order('c_sort asc')->select();
        return $configDb;
    }

    public function starList($page)
    {
        $starList = Db::name('Star');
        $data['list'] = $starList->field('s_udid,s_name,u_avatar')
            ->alias('s')->join('UsersDetail ud','s.s_udid = ud.id')
            ->limit(($page - 1)*20 .',20')->select();
        $num = $starList->count();
        $data['num'] = $num;
        $data['page'] = $page;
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
        $message = new Message();
        $receives[]['udid'] =$liveListDb['l_udid'];
        $message->msgSends($udId,$receives,50);
        return $msg;
    }
}