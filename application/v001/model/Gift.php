<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/12
 * Time: 9:24
 */

namespace app\v001\model;


class Gift
{
    public function giftList($udId)
    {
        $gift = db('Gift');
        $giftDb = $gift->field('g.id as g_id,gl.g_name,gl.g_sponsor,g.g_amount,g.g_use')->alias('g')
                    ->join('GiftList gl','g.g_glid = gl.id')->where("g_udid = $udId AND g.g_amount > g.g_use")->limit('0,4')->select();
        return $giftDb;


    }

    public function giftSend($channel,$gid,$amount,$udId)
    {
        $gift = db('Gift');
        $giftDb = $gift->where('id',$gid)->find();
        if($giftDb['g_amount'] - $giftDb['g_use'] - $amount <0){
            $msg['message'] = '您所剩的礼品数量不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount);
            $uID = null;
            if($users){
                $list = null;
                $obtain = db('Obtain');
                foreach ($users as $k=>$user){
                    $list['o_udid'] = $udId;
                    $list['o_receive'] = $user['p_udid'];
                    $list['o_channel'] = $channel;
                    $list['o_glid'] = $giftDb['g_glid'];
                    $list['o_type'] = 10;
                    $uID[$k]['udid'] = $user['p_udid'];
                }
                $obtain->insertAll($list);
            }
            $gift->where('id',$gid)->setInc('g_use',$amount);
            $giftList = db('GiftList');
            $giftListDb = $giftList->where('id',$giftDb['g_glid'])->find();
            $msg['message'] = '已送出'.$amount.'个'.$giftListDb['g_name'];

            $message = new Message();
            $message->msgSends($udId,$uID,30);
        }
        $msg['gift'] = $this->giftList($udId);
        return $msg;
    }

    public function giftReceive($channel,$amount)
    {
        $payment = db('Payment');
        $where['p_channel'] = $channel;
        $paymentDb = $payment->field('id')->where($where)->select();
        if($paymentDb){
            $count = count($paymentDb);
            $rand = rand(0,$count);
            if($rand >= $count - $amount){
                $rand = $rand-$amount;
            }
            shuffle($paymentDb);
            $receives = array_slice($paymentDb,$rand,$amount);
            $ids = null;
            foreach ($receives as$k => $receive){
                $ids[$k] = $receive['id'];
            }
            if(!empty($ids)){
                $msg = $payment->field('id,p_udid')->where('id','in',$ids)->select();
            }else{
                $msg = null;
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
}