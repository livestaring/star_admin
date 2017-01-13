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
        $lists = $gift->field('id as g_id,g_name,g_sponsor,g_amount')->where($where)->limit('0,4')->select();
        return $lists;
    }

    public function giftSend($channel,$gid,$amount,$udId)
    {
        $gift = db('Gift');
        $gift->where('id',$gid)->setDec('g_amount',$amount);
        $lists['gift'] = $this->giftList($udId);
        $this->giftReceive($channel,$gid,$amount);
        $lists['message'] = '礼品已下发成功';
        return $lists;
    }

    public function giftReceive($channel,$gid,$amount)
    {
        $Payment = db('Payment');
        $counts = $Payment->where('p_channel',$channel)->count();
        for ($i=0;$i<$amount;$i++){
            $lists[$i] = $Payment->where('p_channel',$channel)->limit(rand(1,$counts).',1')->select();
        }
        return $lists;
    }
}