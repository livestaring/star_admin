<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-3-23
 * Time: 11:49
 */

namespace app\v001\controller;

use app\v001\model\Recharge;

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
                $types = $recharges->buy();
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

    public function pay()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $type = input('post.type');
                $cid = input('post.cid');
                $amount = input('post.amount');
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

    public function recording()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $recharge = new Recharge();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $recharge->recording($udId,$page);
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