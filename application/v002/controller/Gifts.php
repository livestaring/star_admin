<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 * Content: 人有悲欢离合，Bug有阴晴圆缺
 */

namespace app\v002\controller;

use app\v002\model\Gift;

class Gifts extends Controller
{
    /**
     * 礼物列表
     */
    public function giftList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $type = input('post.type');
                $gift = new Gift();
                $types = $gift->giftList($udId,$type);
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
     * 明星送礼
     */
    public function starSend()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $gift = new Gift();
                $channel = input('post.channel');
                $amount = input('post.amount');
                $gid = input('post.gid');
                $types = $gift->starSend($channel,$gid,$amount,$udId);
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
     * 用户送礼
     */
    public function userSend()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $gift = new Gift();
                $channel = input('post.channel');
                $cid = input('post.cid');
                $receive = input('post.suid');
                $types = $gift->userSend($channel,$cid,$udId,$receive);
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
     * 随机红包发送
     */
    public function redRandom()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $gift = new Gift();
                $channel = input('post.channel');
                $amount = input('post.amount');
                $money = input('post.money');
                $types = $gift->redRandom($channel,$money,$amount,$udId);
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
     * 固定红包发送
     */
    public function redFixed()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $gift = new Gift();
                $channel = input('post.channel');
                $amount = input('post.amount');
                $money = input('post.money');
                $types = $gift->redFixed($channel,$money,$amount,$udId);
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
     * 呼唤明星
     */
    public function bright()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $gift = new Gift();
                $shout = input('post.shout');
                $types = $gift->bright($udId,$shout);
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