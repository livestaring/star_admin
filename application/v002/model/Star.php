<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 忽如一夜春风来，整个部门被全开
 */

namespace app\v002\model;

use qlive\Lives;
use qmessage\Messages;
use think\Db;

class Star
{
    public function livePushUrl($streamId){
        $live = new Lives();
        $list['rtmp'] = $live->getPushUrl($streamId, strtotime(date('Y-m-d H:i'))+86400);
        $list['channel'] = $streamId;
        return $list;
    }

    public function starHome ($udId,$page)
    {
        $liveList = Db::name('LiveList');
        $date = date('Y-m-d');
        $data['list'] = $liveList->field('id as l_id,l_udid,l_date,l_gift,l_package,l_startime,l_endtime')
            ->where('l_udid',$udId)->whereTime('l_date', '>=', $date)->page($page,20)
            ->order('l_top desc,l_status asc,id desc')->select();
        $num = $liveList->where('l_udid',$udId)->whereTime('l_date', '>=', $date)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function  advanceEnter($udId)
    {
        $starList = Db::name('StarList');
        $date = $starList->field('s_udid,s_name,s_price,s_image,s_lasttime')->where('s_udid',$udId)->find();
        if(date('Y-m-d H:i:s',strtotime('-1 month')) > $date['s_lasttime']){
            $date['edit'] = 1;
        }else{
            $date['edit'] = 0;
        }
        return $date;
    }

    public function  advance($udId,$date,$star,$end,$price,$package,$gift,$path,$file)
    {
        $liveList = Db::name('LiveList');
        $where['l_udid'] = $udId;
        $where['l_date'] = $date;
        $where['l_package'] = $package;
        $where['l_gift'] = $gift;
        $where['l_status'] = 10;
        $where['l_top'] = 10;
        $where['l_startime'] = $star;
        $where['l_endtime'] = $end;
        if($path && $file){
            $model = new Model();
            $image = $liveList->field('s_image')->where('s_udid',$udId)->find();
            $imgUrl = parse_url($image['s_image']);
            $hostUrl = parse_url(HTTP_WEB);
            if($imgUrl['host'] == $hostUrl['host']){
                $model->deleteImg($imgUrl['path']);
            }
            $model->moveImg($path,$file,1);
            $data['s_image'] = HTTP_WEB.DS.$path.$file;
        }
        $data['s_price'] = $price;
        $starList = Db::name('StarList');
        $starList->where('s_udid',$udId)->update($data);
        if($liveList->insert($where)){
            $msg['message'] = '预播信息已创建';
        }else{
            $msg['message'] = '预播信息创建失败';
        }
        return $msg;
    }

    public function openPlay($udId)
    {
        $channel = microtime(true)*10000;
        $list = $this->livePushUrl($channel);
        $message = new Messages();
        $list['tim'] = $message->create_group(array('AVChatRoom',(string)$channel,(string)$udId));
        $where['l_channel'] = $channel;
        $where['l_group'] = $channel;
        $where['l_udid'] = $udId;
        $where['l_status'] = 0;
        $where['l_top'] = 10;
        $live = Db::name('Live');
        if(!$live->where($where)->find()){
            $live->insert($where);
        }
        return $list;

    }

    public function editRoom($udId,$channel,$group,$status=0)
    {
        $message = new Messages();
        $liveSet = new Lives();
        $live = Db::name('Live');
        switch ($status) {
            case 1:
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $msg['message'] = '已经开始直播';
                $live->where($where)->update(array('l_status'=>1));
                break;
            case 3:
                $liveSet->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$channel,0);
                $where['l_udid'] = $udId;
                $where['l_channel'] = $channel;
                $live->where($where)->update(array('l_status'=>3));
                $msg['message'] = '关闭直播，退出房间';
                $msg['tim'] = $message->destroy_group(array($group));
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
        $data['list'] = $starPrizes->field('count(sp.o_udid) as num,sp.o_udid,ud.u_nickname,ud.u_avatar')->alias('sp')
            ->join('UsersDetail ud','sp.o_udid = ud.id')
            ->where('sp.o_receive',$udId)
            ->group('sp.o_udid')
            ->order('num desc')
            ->page($page,20)
            ->select();
        $num = $starPrizes->where('o_receive',$udId)->group('o_udid')->count();
        $obtain = Db::name('UsersDetail')->field('u_obtain')->where('id',$udId)->find();
        $data['obtain'] = $obtain['u_obtain'];
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function resume($udId){
        $starList = Db::name('StarList');
        $data = $starList->field('sl.s_name,ud.u_nickname,ud.u_province,ud.u_city,ud.u_region,sl.s_language,sl.s_agency,sl.s_musictype,sl.s_debut,sl.s_works,sl.s_record')
            ->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('s_udid',$udId)
            ->find();
        return $data;
    }

    public function sendList($udId,$type,$page){
        $issue = Db::name('Issue');
        $where['i.i_udid'] = $udId;
        $where['i.i_type'] = $type;
        switch ($type){
            case 10:
                $data['list'] = $issue->field('i.i_number,i.i_amount,i.i_channel,i.i_createtime')->alias('i')
                    ->where($where)->page($page,20)->order('id desc')->select();
                break;
            case 20:
                $data['list'] = $issue->field('i.i_number,i.i_amount,gl.g_name,i.i_channel,i.i_createtime')->alias('i')
                    ->join('GiftList gl','i.i_amount = gl.id')
                    ->where($where)->page($page,20)->order('i.id desc')->select();
                break;
            default:
                $data['list'] = null;
        }
        $num = $issue->where($where)->alias('i')->count();
        $data['num'] = $num;
        $data['page'] = $page;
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