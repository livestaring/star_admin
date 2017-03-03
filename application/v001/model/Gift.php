<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/12
 * Time: 9:24
 * Content: 人有悲欢离合，Bug有阴晴圆缺
 */

namespace app\v001\model;

class Gift
{
    public function giftList($udId)
    {
        $gift = db('Gift');
        $giftDb = $gift->field('g.id as g_id,gl.g_name,gl.g_sponsor,g.g_amount,g.g_use')->alias('g')
                    ->join('GiftList gl','g.g_glid = gl.id')
                    ->where("g_udid = $udId AND g.g_amount > g.g_use")
                    ->limit('0,4')->select();
        return $giftDb;


    }

    public function giftSend($channel,$gid,$amount,$udId)
    {
        $gift = db('Gift');
        $where['id'] = $gid;
        $where['g_udid'] = $udId;
        $giftDb = $gift->where($where)->find();
        if($giftDb['g_amount'] - $giftDb['g_use'] - $amount <0){
            $msg['message'] = '您所剩的礼品数量不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount,$udId);
            if(!empty($users)){
                $uID = $list = null;
                $obtain = db('Obtain');
                foreach ($users['user'] as $k=>$user){
                    $list[$k]['o_udid'] = $udId;
                    $list[$k]['o_receive'] = $user['p_udid'];
                    $list[$k]['o_channel'] = $channel;
                    $list[$k]['o_glid'] = $giftDb['g_glid'];
                    $list[$k]['o_type'] = 10;
                    $uID[$k]['udid'] = $user['p_udid'];
                }
                $obtain->insertAll($list);
                $message = new Message();
                $message->msgSends($udId,$uID,30);
                $giftList = db('GiftList');
                $giftListDb = $giftList->where('id',$giftDb['g_glid'])->find();
                if($users['num'] < $amount){
                    $amount = $users['num'];
                    $msg['message'] = '房间内共'.$amount.'个用户，已全部获得礼物';
                }else{
                    $msg['message'] = '已送出'.$amount.'个'.$giftListDb['g_name'];
                }
                $gift->where('id',$gid)->setInc('g_use',$amount);
            }else{
                $msg['message'] = '当前房间内没有用户';
            }

        }
        $msg['gift'] = $this->giftList($udId);
        return $msg;
    }

    public function giftReceive($channel,$amount,$receive)
    {
        $payment = db('Payment');
        $where['p_channel'] = $channel;
        $where['p_receive'] = $receive;
        $count = $payment->where($where)->count();
        if($count){
            if($count <= $amount){
                $msg['user'] = $payment->field('id,p_udid')->where($where)->select();
                $msg['num'] = $count;
            }else{
                $rand = rand(0,$count);

                if($rand >= $count - $amount){
                    $rand = ($count-$amount);
                }
                $paymentDb = $payment->field('id,p_udid')->where($where)->select();
                shuffle($paymentDb);
                $receives['user'] = array_slice($paymentDb,$rand,$amount);
                $receives['num'] = $count;
                $msg = $receives;
            }
        }else{
            $msg = null;
        }
        return $msg;
    }

    public function giftMy($udId)
    {
        $obtain = db('Obtain');
        $obtainDb = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_createtime,gl.g_name,gl.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('GiftList gl','o.o_glid = gl.id')->where('o_receive',$udId)->select();
        return $obtainDb;
    }

    public function redSend($channel,$money,$amount,$udId)
    {
        $usersDetail = db('UsersDetail');
        $usersDetailDb = $usersDetail->where('id',$udId)->find();
        if($usersDetailDb['u_banlance']  - $money <0){
            $msg['message'] = '您账户余额不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount,$udId);
            if(!empty($users)){
                $uID = $list = null;
                $obtain = db('Obtain');
                foreach ($users['user'] as $k=>$user){
                    $list[$k]['o_udid'] = $udId;
                    $list[$k]['o_receive'] = $user['p_udid'];
                    $list[$k]['o_channel'] = $channel;
                    $list[$k]['o_glid'] = $giftDb['g_glid'];
                    $list[$k]['o_type'] = 10;
                    $uID[$k]['udid'] = $user['p_udid'];
                }
                $obtain->insertAll($list);
                $message = new Message();
                $message->msgSends($udId,$uID,40);
                $giftList = db('GiftList');
                $giftListDb = $giftList->where('id',$giftDb['g_glid'])->find();
                if($users['num'] < $amount){
                    $amount = $users['num'];
                    $msg['message'] = '房间内共'.$amount.'个用户，已全部获得红包';
                }else{
                    $msg['message'] = '已送出'.$amount.'个'.$giftListDb['g_name'];
                }
                $gift->where('id',$gid)->setInc('g_use',$amount);
            }else{
                $msg['message'] = '当前房间内没有用户';
            }

        }
        $msg['gift'] = $this->giftList($udId);
        return $msg;
    }
}