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
        $where['g_udid'] = $udId;
        $where['g_amount'] = ['egt',1];
        $giftDb = $gift->field('id as g_id,g_name,g_sponsor,g_amount')->where($where)->limit('0,4')->select();
        return $giftDb;
    }

    public function giftSend($channel,$gid,$amount,$udId)
    {
        $gift = db('Gift');
        $giftDb = $gift->where('id',$gid)->find();
        if($giftDb['g_amount'] < $amount){
            $msg['message'] = '您所剩的礼品数量不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount);
            if($users){
                $obtain = db('Obtain');
                $list = null;
                foreach ($users as $user){
                    $list['o_udid'] = $udId;
                    $list['o_receive'] = $user['p_udid'];
                    $list['o_channel'] = $channel;
                    $list['o_gid'] = $gid;
                }
                $obtain->insertAll($list);
            }
            $gift->where('id',$gid)->setDec('g_amount',$amount);
            $msg['message'] = '已经送出'.$gid.'个'.$giftDb['g_name'];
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
        $obtainDb = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_createtime,g.g_name,g.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('Gift g','o.o_gid = g.id')->where('o_receive',$udId)->select();
        return $obtainDb;
    }
}