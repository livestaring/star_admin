<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v005\model;

use alipay\AopClient;
use pgpay\Apple;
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
        $data['list'] = $config->field('id as cid,c_name,c_description,FORMAT(c_value /100,2) as c_value,c_sort')->where($where)->page($page,20)->order('c_sort asc')->select();
        $num = $config->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function pay($udId,$type,$cid,$money)
    {
        $user = $this->user($udId);

        $commodity = $this->commodity($cid,$money /100,$type);
        if(empty($commodity)){
            $msg['message'] = '未找到您所购买的商品';
            $msg['code'] = 400;
            return $msg;
        }
        $uid = $udId + 10000000;
        $number = date('ymd').$uid.date('His');
        $description = $user['u_nickname'].' 购买了 '.$commodity['c_name'];
        $order = Db::name('Order');
        $where['o_number'] = $number;
        $where['o_udid'] = $udId;
        $where['o_cid'] = $cid;
        $where['o_money'] = $money;
        $where['o_amount'] = $commodity['c_value'];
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
                    'total'=>round($money,2),
                );
                $msg = $wxpay->pay($content);
                $order->where('id',$oid)->update(array('o_status'=>20,'o_content'=>$msg));
                break;

            case 20:
                $aop = new AopClient;
                $content = array(
                    'body'=>$description,
                    'subject'=>'LiveStar 用户账户充值',
                    'out_trade_no'=> $number,
                    'timeout_express'=>'30m',
                    'total_amount'=>round($money,2),
                    'product_code'=>'QUICK_MSECURITY_PAY',
                    'seller_id'=>$udId
                );
                $msg = $aop->pay($content);
                $order->where('id',$oid)->update(array('o_status'=>20,'o_content'=>json_encode($content)));
                break;
            case 30:
                $order->where('id',$oid)->update(array('o_status'=>30));
                $msg = array(
                    'receipt'=>'',
                    'number'=> $number,
                    'cid'=> $cid,
                    'amount'=>round($money,2),
                    'udid'=>$udId
                );
                break;
            case 40:
                $content = array(
                    'body'=>$description,
                    'subject'=>'LiveStar 呼唤次数兑换',
                    'number'=> $number,
                    'amount'=>round($money,2),
                    'udid'=>$udId
                );
                $order->where('id',$oid)->update(array('o_status'=>50,'o_content'=>json_encode($content)));

                $data['d_udid'] = $udId;
                $data['d_cid'] = $cid;
                $data['d_type'] = 10;
                $data['d_number'] = $commodity['c_value'];
                Db::name('Depot')->insert($data);

                $users = Db::name('UsersDetail');
                $users->where('id',$udId)->setDec('u_balance',$money);
                $users->where('id',$udId)->setInc('u_use',$money);
                $users->where('id',$udId)->setInc('u_score',$money*30);
                $msg['message'] =  '兑换成功';
                break;
            case 50:
                $content = array(
                    'body'=>$description,
                    'subject'=>'LiveStar 直播流量购买',
                    'number'=> $number,
                    'amount'=>round($money,2),
                    'udid'=>$udId
                );
                $order->where('id',$oid)->update(array('o_status'=>50,'o_content'=>json_encode($content)));
                $users = Db::name('UsersDetail');
                $users->where('id',$udId)->setDec('u_balance',$money);
                $users->where('id',$udId)->setInc('u_use',$money);
                $users->where('id',$udId)->setInc('u_score',$money*30);

                $data['d_udid'] = $udId;
                $data['d_cid'] = $cid;
                $data['d_type'] = 10;
                $data['d_number'] = $commodity['c_value'];
                Db::name('Depot')->insert($data);
                $msg['message'] =  '兑换成功';
                break;
            default:
                $msg['message'] =  '请选择支付类型';
                $msg['code'] = 400;
        }
        return $msg;
    }

    public function apple($udId,$cid,$amount,$number,$receipt)
    {
        $where['o_number'] = $number;
        $where['o_udid'] = $udId;
        $where['o_cid'] = $cid;
        $where['o_money'] = $amount;
        $where['o_type'] = 30;
        $where['o_status'] = 30;
        $orders = Db::name('Order');
        $userOrder = $orders->where($where)->find();
        if($userOrder){
            $apple = new Apple();
            $result = $apple->receiptData($receipt,true);
            $pid = substr($result['message']['product_id'],'-3')+220;
            if($pid != $cid){
                $msg['message'] = '您支付的商品信息与订单商品不符';
                $msg['code'] = 400;
                return $msg;
            }
            if($result['status']){
                $orders->where($where)->update(array('o_status'=>50,'o_content'=>json_encode($result['message'])));
                Db::name('UsersDetail')->where('id',$udId)->setInc('u_balance',$userOrder['o_amount']);
                $user = new User();
                $msg = $user->balance($udId);
                $msg['message'] = '支付成功,金额已到账';
            }else{
                $orders->where($where)->update(array('o_status'=>40,'o_content'=>$result['message']));
                $msg['message'] = $result['message'];
                $msg['code'] = 400;
            }
        }else{
            $msg['message'] = '未查询到订单信息,请重新下单';
            $msg['code'] = 400;
        }
        return $msg;
    }

    private function commodity($cid,$amount,$type)
    {
        $config = Db::name('Config');
        $where['id'] = $cid;
        $where['c_enabled'] = 1;
        $where['c_type'] = $type;
        $where['c_sort'] = $amount;
        $data = $config->where($where)->find();
        return $data;
    }

    private function user($udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $data = $usersDetail->where('id',$udId)->find();
        return $data;
    }

}