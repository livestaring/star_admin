<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\model;

use alipay\AopClient;
use wxpay\database\WxPayUnifiedOrder;
use wxpay\WxPayApi;
use think\Db;

class Recharge
{
    public function buy($type,$page)
    {
        $config = Db::name('Config');
        $where['c_enabled'] = array('gt',0);
        $where['c_parent'] = 200;
        $where['c_type'] = $type;
        $data['list'] = $config->field('id as cid,c_name,c_description,c_value')->where($where)->page($page,20)->order('c_sort asc')->select();
        $num = $config->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function pay($udId,$type,$cid,$amount)
    {
        $user = $this->user($udId);
        $commodity = $this->commodity($cid,$amount);
        if(!empty($order)){
            $msg['message'] = '您所购买的商品已经下架';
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
                $content = array(
                    'body'=>$description,
                    'trade'=> $number,
                    'total'=>round($commodity['c_value'],2),
                );
                $msg = $wxpay->pay($content);
                $order->where('id',$oid)->update(array('o_status'=>30,'o_content'=>$msg));
                break;

            case 20:
                $aop = new AopClient;
                $content = array(
                    'body'=>$description,
                    'subject'=>'LiveStar 用户账户充值',
                    'out_trade_no'=> $number,
                    'timeout_express'=>'30m',
                    'total_amount'=>round($commodity['c_value'],2),
                    'product_code'=>'QUICK_MSECURITY_PAY',
                    'seller_id'=>$user['id']
                );
                $msg = $aop->pay($content);
                $order->where('id',$oid)->update(array('o_status'=>30,'o_content'=>json_encode($content)));
                break;
            case 30:
                $msg = $this->apple($user,$commodity);
                $order->where('id',$oid)->update(array('o_status',20));
                break;
            case 40:
                $content = array(
                    'body'=>$description,
                    'subject'=>'LiveStar 用户账户充值',
                    'number'=> $number,
                    'amount'=>round($commodity['c_value'],2),
                    'udid'=>$user['id']
                );
                $data['d_udid'] = $udId;
                $data['d_cid'] = $commodity['id'];
                $data['d_type'] = 10;
                $data['d_number'] = $commodity['c_sort'];
                Db::name('Depot')->insert($data);

                Db::name('Order')->where('id',$oid)->update(array('o_status'=>50,'o_content'=>json_encode($content)));
                $users = Db::name('UsersDetail');
                $users->where('id',$udId)->setDec('u_balance',$commodity['c_value']);
                $users->where('id',$udId)->setInc('u_use',$commodity['c_value']);
                $users->where('id',$udId)->setInc('u_score',$commodity['c_value']*30);
                $msg['message'] =  '兑换成功';
                break;
            default:
                $msg['message'] =  '请选择支付类型';

        }
        return $msg;
    }

    public function apple($user,$order)
    {
        return null;
    }


    public function commodity($cid,$amount)
    {
        $config = Db::name('Config');
        $where['id'] = $cid;
        $where['c_enabled'] = 1;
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