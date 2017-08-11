<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 忽如一夜春风来，整个部门被全开
 */

namespace app\v005\model;

use qlive\Lives;
use qmessage\Messages;
use think\Db;

class Star
{
    public function livePushUrl($streamId){
        $live = new Lives();
        $time = strtotime(date('Y-m-d H:i')) +86400;
        $list['rtmp'] = $live->getPushUrl($streamId,$time);
        $list['channel'] = $streamId;
        return $list;
    }

    public function starHome ($udId,$page)
    {
        $liveList = Db::name('LiveList');
        $date = date('Y-m-d');
        $where['l_udid'] = $udId;
        $where['l_status'] = 10;
        $data['list'] = $liveList->field('id as l_id,l_udid,l_date,l_gift,l_package,l_startime,l_endtime')
            ->where($where)->whereTime('l_date', '>=', $date)->page($page,20)
            ->order('l_top asc,l_date asc,l_startime asc')->select();
        $num = $liveList->where($where)->whereTime('l_date', '>=', $date)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advanceEnter($udId)
    {
        $starList = Db::name('StarList');
        $date = $starList->field('s_udid,s_name,FORMAT(s_price /100,2) as s_price,s_image,s_lasttime')->where('s_udid',$udId)->find();
        if(date('Y-m-d H:i:s',strtotime('-1 month')) > $date['s_lasttime']){
            $date['edit'] = 1;
        }else{
            $date['edit'] = 0;
        }
        return $date;
    }

    public function  advance($udId,$date,$star,$end,$price,$package,$gift,$path,$file)
    {
        $where['l_udid'] = $udId;
        $where['l_date'] = $date;
        $where['l_package'] = $package;
        $where['l_gift'] = $gift;
        $where['l_status'] = 10;
        $where['l_top'] = 20;
        $where['l_startime'] = $star;
        $where['l_endtime'] = $end;
        $starList = Db::name('StarList');
        $data['s_price'] = $price;
        if($path && $file){
            $model = new Model();
            $image = $starList->field('s_image')->where('s_udid',$udId)->find();
            $imgUrl = parse_url($image['s_image']);
            $hostUrl = parse_url(HTTP_WEB);
            if(!empty($imgUrl['host']) && !empty($hostUrl['host']) && ($imgUrl['host'] == $hostUrl['host'])){
                $model->deleteImg($imgUrl['path']);
            }
            $filePath = $model->moveImg($path,$file,2);
            $data['s_image'] = $filePath;
        }
        $starList->where('s_udid',$udId)->update($data);
        $liveList = Db::name('LiveList');
        $llid = $liveList->insertGetId($where);
        if($llid){
            $message = new Message();
            $receives[0]['udid'] =$udId;
            $receives[0]['llid'] =$llid;
            $message->msgSends(0,$receives,10);
            $msg['message'] = '预播信息已创建';
        }else{
            $msg['message'] = '预播信息创建失败';
        }
        return $msg;
    }

    public function  backdrop($udId,$path,$file)
    {
        $starList = Db::name('StarList');
        $model = new Model();
        $image = $starList->field('s_backdrop')->where('s_udid',$udId)->find();
        $imgUrl = parse_url($image['s_backdrop']);
        $hostUrl = parse_url(HTTP_WEB);
        if(!empty($imgUrl['host']) && !empty($hostUrl['host']) && ($imgUrl['host'] == $hostUrl['host'])){
            $model->deleteImg($imgUrl['path']);
        }
        $filePath = $model->moveImg($path,$file,2);
        $data['s_backdrop'] = $filePath;
        $starList->where('s_udid',$udId)->update($data);
        $msg['message'] = '背景已修改';
        return $msg;
    }

    public function openPlay($udId)
    {
        $channel = microtime(true)*10000;
        $list = $this->livePushUrl((string)$channel);
        $message = new Messages();
        $message->create_group(array('AVChatRoom',(string)$channel,(string)$udId));
        $starList = Db::name('StarList');
        $starName = $starList->field('s_name')->where('s_udid',$udId)->find();
        $list['msg'] = WARNING_LIVE;
        $model = new Model();
        $list['share'] = $model->share($starName['s_name']);
        $list['mall'] = Db::name('Advertising')
            ->field('a_title,a_url,a_image')
            ->where(['a_digital'=>VERSION_LIVESTAR,'a_type'=>20,'a_udid'=>$udId,'a_status'=>10])
            ->order('a_sort asc,id desc')
            ->select();
        if(!count($list['mall'])){
            $list['mall'] = Db::name('Advertising')
                ->field('a_title,a_url,a_image')
                ->where(['a_digital'=>VERSION_LIVESTAR,'a_type'=>20,'a_udid'=>0,'a_status'=>10])
                ->order('a_sort asc,id desc')
                ->select();
        }
        $where['l_channel'] = $channel;
        $where['l_udid'] = $udId;
        $where['l_status'] = 0;
        $where['l_top'] = 20;
        $live = Db::name('Live');
        $deviant = $live->where(['l_udid'=>$udId,'l_status'=>1])->order('id','desc')->find();
        if($deviant){
            $this->editRoom($udId,$deviant['l_channel'],3);
        }
        if(!$live->where($where)->find()){
            $live->insert($where);
        }
        return $list;

    }

    public function editRoom($udId,$channel,$status=0)
    {
        $live = Db::name('Live');
        switch ($status) {
            case 1:
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $msg['message'] = '已经开始直播';
                $msg['msg'] = WARNING_LIVE;
                $live->where($where)->update(['l_status'=>1]);
                break;
            case 3:
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $play = $live->field('SEC_TO_TIME(TIMESTAMPDIFF(SECOND,l_createtime,NOW())) as play')->where($where)->find();
                $live->where($where)->update(['l_status'=>3,'l_play'=>$play['play']]);
                $msg['message'] = '关闭直播，退出房间';
                break;
            default:
                $msg['message'] = '当前房间暂无直播';
        }
        return $msg;
    }

    public function liveGetStatus($sTime,$channel){
        $live = new Lives();
        $list = $live->channelGetStatus($sTime+300,$channel);
        return $list;
    }

    public function guard($udId,$page){
        $starPrizes = Db::name('StarPrizes');
        $data['list'] = $starPrizes->field('sum(sp.o_money) as money,sp.o_udid,ud.u_nickname,ud.u_score,ud.u_avatar')->alias('sp')
            ->join('UsersDetail ud','sp.o_udid = ud.id')
            ->where('sp.o_receive',$udId)
            ->group('sp.o_udid')
            ->order('money desc')
            ->page($page,20)
            ->select();
        $num = $starPrizes->where('o_receive',$udId)->group('o_udid')->count();
        $obtain = Db::name('UsersDetail')->field('u_obtain')->where('id',$udId)->find();
        $data['obtain'] = $obtain['u_obtain'];
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function star($udId)
    {
        $starList = Db::name('StarList');
        $data['star'] = $starList->field('ud.u_avatar,ud.u_obtain,sl.s_udid,sl.s_name,sl.s_backdrop,sl.s_booked,sl.s_musictype')->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('sl.s_udid',$udId)->find();
        $live = Db::name("Live");
        $data['live'] = $live->where('l_udid',$udId)->count();
        $advance = $this->starHome($udId,1);
        $data['advance'] = $advance['num'];
        $data['guard'] = $this->guard($udId,1);
        $circle = $this->circle($udId,1);
        $data['circle'] = $circle['num'];
        $home = new Home();
        $playBack = $home->playBack($udId,1);
        $data['playBack'] = $playBack['num'];
        return $data;
    }

    public function resume($udId){
        $starList = Db::name('StarList');
        $data = $starList->field('sl.s_name,ud.u_nickname,ud.u_province,ud.u_city,ud.u_region,sl.s_language,sl.s_astro,sl.s_born,sl.s_agency,sl.s_musictype,sl.s_debut,sl.s_works,sl.s_record')
            ->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('s_udid',$udId)
            ->find();
        return $data;
    }

    public function account($udId){
        $usersDetail = Db::name('UsersDetail');
        $data = $usersDetail->field('FORMAT(u_balance /100,2) as u_balance,FORMAT(u_use /100,2) as u_use,FORMAT(u_obtain /100,2) as u_obtain')
            ->where('id',$udId)
            ->find();
        return $data;
    }

    public function playBackList($udId,$page)
    {
        $where['l.l_status'] = 9;
        $where['l.l_udid'] = $udId;
        $live = Db::name("Live");
        $data['list'] = $live->field('l.l_channel,l.l_udid,l.l_like,l.l_viewing,l.l_click,l.l_image,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image')->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where($where)
            ->order('l.l_top asc,l.l_status asc,l.id desc')
            ->page($page,20)->select();
        $num = $live->alias('l')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advanceList($udId,$page)
    {
        $where['ll.l_udid'] = $udId;
        $where['ll.l_date'] = ['EGT','CURDATE()'];
        $liveList = Db::name('LiveList');
        $data['list'] = $liveList->field('ll.l_date,ll.l_startime,ll.l_endtime,ll.l_booked,ll.l_package,ll.l_gift,ll.l_description,ud.u_nickname,ud.u_avatar,sl.s_name,sl.s_image')->alias('ll')
            ->join('UsersDetail ud','ll.l_udid = ud.id')
            ->join('StarList sl','ll.l_udid = sl.s_udid')
            ->where($where)
            ->order('ll.l_top asc,ll.l_status asc,ll.id desc')
            ->page($page,20)->select();
        $num = $liveList->alias('ll')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  business()
    {
        $giftList = Db::name('GiftList');
        $data = $giftList->field('g_name,g_sponsor,g_phone,g_description,g_addtime,g_edittime')->where('g_deltime IS NULL')->select();
        return $data;
    }

    public function circle($udId,$page){
        $where['c_udid'] = $udId;
        $where['c_status'] = 10;
        $circle = Db::name('Circle');
        $data['list'] = $circle->field('id as cid,c_udid,c_content,c_images,c_like,c_share,c_comment,c_createtime')
            ->where($where)
            ->page($page,20)->select();
        $num = $circle->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }
}