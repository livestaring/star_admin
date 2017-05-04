<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\model;

use qlive\Lives;
use qmessage\Messages;
use alipay\AopClient;
use think\Db;

class Callbak
{
    public function liveList()
    {
        $lives = new Lives();
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,null,0);
        if(!empty($lists)){
            foreach($lists as $k => $list){
                $groups[$k] = substr($list['channel_id'],5);
            }
            Db::name('Live')->where('l_channel','in',$groups)->update(array('l_status'=>3));
            $message = new Messages();
            foreach ($groups as $group ){
                $lives->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$group,0);
                $message->destroy_group(array($group));
                sleep(3);
            }
        }
    }

    public function aliPay($content)
    {
        $aop = new AopClient;
        $aop->alipayrsaPublicKey = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAr5Rl1mZEmdUbuQaGRX8NuVq25u7SvqNjWX21FKVjSHMyJyM3PVqkqAalzq8TlXj7BgEVmrnH4qdCVkyQfOB7fZCPSXDSWFp+94PAzlQhEKvd6MmW94f/t3c2/xid7KPwLpMfeUodD9YBJkqlPJ3NYr6M13+95r929UOupBh9a5TIFD3nXUBOh0Z1ZHB7hkvqqtM5ZffCyqYBT59s2MjBIngY1lRf9+BMl5+zyoZaTgo0Hqph7UsyELN7l6sYg7GWB88C8Yru0w3OHNbF+uT7PDKfPPYbMX4GYciIcx/h65kAc+nIhDzFXhhXUp1TTsabka9oxZCVY3fuwaej2/v7CwIDAQAB';
        $flag = $aop->rsaCheckV1($content, NULL, "RSA2");
        $order = Db::name('Order');
        $where['o_description'] = json_encode($flag);
        $where['o_content'] = json_encode($content);
        $order->insert(json_encode($flag));
        return $flag;

    }

    public function wxPay($content)
    {
        return 0;

    }
}