<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-3-23
 * Time: 11:49
 */

namespace app\v001\model;

use alipay\AopClient;

class Recharge
{
    public function buy()
    {
        $config = db('Config');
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
        if(empty($order)){
            $msg['message'] = '您所购买的商品不存在';
            $msg['code'] = 400;
        }
        switch ($type)
        {
            case 10:
                $order = $this->weChat($user,$commodity);
                break;
            case 20:
                $aop = new AopClient;
                $order = $aop->pay($user,$commodity);
                break;
            case 30:
                $order = $this->apple($user,$commodity);
                break;
            default:
                $order['msg'] =  '请选择支付类型';

        }
        return $order;
    }

    public function weChat($user,$order)
    {
        return null;
    }
    public function apple($user,$order)
    {
        return null;
    }

    public function commodity($cid,$amount)
    {
        $config = db('Config');
        $where['id'] = $cid;
        $where['c_parent'] = 200;
        $where['c_value'] = $amount;
        $data = $config->where($where)->find();
        return $data;

    }

    public function user($udId)
    {
        $usersDetail = db('UsersDetail');
        $data = $usersDetail->where('id',$udId)->find();
        return $data;
    }
}