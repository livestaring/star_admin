<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\controller;

use app\v003\model\Recharge;

class Recharges extends Controller
{
    /**
     * 购买类型
     */
    public function buy()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $recharges = new Recharge();
                $type = input('post.type');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $recharges->buy($type,$page);
                $content = input('post.');
            }else{
                return false;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    /**
     * 支付
     */
    public function pay()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $type = input('post.type');
                $cid = input('post.cid');
                $amount = input('post.amount') *100;
                $recharge = new Recharge();
                $types = $recharge->pay($udId,$type,$cid,$amount);
                $content = input('post.');
                if(!empty($types['code'])){
                    $code = $types['code'];
                }
            }else{
                return false;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    /**
     * Iphone支付
     */
    public function apple()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $cid = input('post.cid');
                $amount = input('post.amount');
                $number = input('post.number');
                $receipt = input('post.receipt');
                $recharge = new Recharge();
                $types = $recharge->apple($udId,$cid,$amount,$number,$receipt);
                $content = input('post.');
                if(!empty($types['code'])){
                    $code = $types['code'];
                }
            }else{
                return false;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }
}