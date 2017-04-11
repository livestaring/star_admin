<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\model;

use alipay\AopClient;
use wxpay\WxPayApi;
use think\Db;

class Recharge
{
    public function buy()
    {
        $config = Db::name('Config');
        $where['c_enabled'] = array('gt',0);
        $where['c_parent'] = 200;
        $where['c_type'] = 10;
        $data = $config->field('id as c_id,c_name,c_value')->where($where)->order('c_sort asc')->select();
        return $data;
    }

    public function pay($udId,$type,$cid,$amount)
    {
        $user = $this->user($udId);
        $commodity = $this->commodity($cid,$amount);
        if(!empty($order)){
            $msg['message'] = '您所购买的商品不存在';
            $msg['code'] = 400;
            return $msg;
        }

        $uid = $user['id'] + 10000000;
        $cid = $commodity['id'] + 100000;
        $number = date('ymd').$uid.$cid.date('His');
        $description = $user['u_nickname'].' 购买了 '.$commodity['c_name'].$commodity['c_description'];
        $order = Db::name('Order');
        $where['o_number'] = $number;
        $where['o_udid'] = $user['id'];
        $where['o_cid'] = $commodity['id'];
        $where['o_money'] = $commodity['c_value'];
        $where['o_type'] = $type;
        $where['o_status'] = 10;
        $where['o_description'] = $description;
        $oid = $order->insertGetId($where);
        switch ($type)
        {
            case 10:
                $wxpay = new WxPayApi();
                $msg = $this->weChat($user,$commodity);
                $order->where('id',$oid)->update(array('o_status',20));
                $content = array(
                    'timeout_express'=>'30m',

                    'seller_id'=>$user['id'],

                    'product_code'=>'QUICK_MSECURITY_PAY',

                    'total_amount'=>round($commodity['c_value'],2),

                    'subject'=>'LiveStar 用户账户充值',

                    'body'=>$description,

                    'out_trade_no'=> $number

                );
                break;
            case 20:
                $aop = new AopClient;
                $content = array(
                    'timeout_express'=>'30m',
                    'seller_id'=>$user['id'],
                    'product_code'=>'QUICK_MSECURITY_PAY',
                    'total_amount'=>round($commodity['c_value'],2),
                    'subject'=>'LiveStar 用户账户充值',
                    'body'=>$description,
                    'out_trade_no'=> $number
                );
                $msg = $aop->pay($content);
                $order->where('id',$oid)->update(array('o_status'=>30,'o_content'=>json_encode($content)));
                break;
            case 30:
                $msg = $this->apple($user,$commodity);
                $order->where('id',$oid)->update(array('o_status',20));
                $content = array(
                    'timeout_express'=>'30m',

                    'seller_id'=>$user['id'],

                    'product_code'=>'QUICK_MSECURITY_PAY',

                    'total_amount'=>round($commodity['c_value'],2),

                    'subject'=>'LiveStar 用户账户充值',

                    'body'=>$description,

                    'out_trade_no'=> $number

                );
                break;
            default:
                $msg['msg'] =  '请选择支付类型';

        }
        return $msg;
    }

    public function weChat($user,$order)
    {
        return null;
    }
    public function apple($user,$order)
    {
        return null;
    }

    public function recording($udId,$page)
    {
        $order = Db::name('Order');
        $data = $order->field('o.id as o_id,o_number,c_name,o_money,o_type,o_status,o_createtime,o_lasttime,o_description')->alias('o')
            ->join('Config c','o.o_cid = c.id')
            ->where('o.o_udid',$udId)->limit(($page - 1)*20 .',20')->order('o.id desc')->select();
        return $data;
    }

    public function commodity($cid,$amount)
    {
        $config = Db::name('Config');
        $where['id'] = $cid;
        $where['c_parent'] = 200;
        $where['c_value'] = $amount;
        $data = $config->where($where)->find();
        return $data;

    }

    public function user($udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $data = $usersDetail->where('id',$udId)->find();
        return $data;
    }
}