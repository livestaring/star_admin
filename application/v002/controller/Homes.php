<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Home;
use app\v002\model\Star;

class Homes extends Controller
{
    /**
     * 首页列表
     */
    public function homeList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $live = input('post.live') ? input('post.live') : 10;
                $advance = input('post.advance') ? input('post.advance') : 10;
                $play = input('post.play') ? input('post.play') : 10;
                $page = input('post.page') ? input('post.page') : 1;
                $types['live'] = $home->liveList($page,$live);
                $types['advance'] = $home->advanceList($udId,$page,$advance);
                $types['play'] = $home->playBackList($page,$play);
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
     * 直播列表
     */
    public function liveList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $page = input('post.page') ? input('post.page') : 1;
                $amount = input('post.amount') ? input('post.amount') : 20;
                $types = $home->liveList($page,$amount);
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
     * 预播列表
     */
    public function advanceList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $page = input('post.page') ? input('post.page') : 1;
                $amount = input('post.amount') ? input('post.amount') : 20;
                $types = $home->advanceList($udId,$page,$amount);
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
     * 回放列表
     */
    public function playBackList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $page = input('post.page') ? input('post.page') : 1;
                $amount = input('post.amount') ? input('post.amount') : 20;
                $types = $home->playBackList($page,$amount);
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
     * 点赞直播
     */
    public function likeRoom()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $channel = input('post.channel');
                $types = $home->likeRoom($udId,$channel);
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
     * 回放直播
     * 如果要收费暂时做不了
     */
    public function video()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $channel = input('post.channel');
                $types = $home->video($channel);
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
     * 直播支付
     */
    public function payment()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $channel = input('post.channel');
                $price = input('post.price');
                $types = $home->verify($udId,$channel,$price);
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
     * 操作房间
     */
    public function editRoom()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $channel = input('post.channel');
                $status = input('post.status');
                $types = $home->editRoom($udId,$channel,$status);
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
     * 明星列表
     */
    public function starList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $home->starList($udId,$page);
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
     * 订阅预播
     */
    public function booked()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $follow = input('post.follow');
                $types = $home->booked($udId,$follow);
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
     * 呼唤明星
     */
    public function shout()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $shout = input('post.shout');
                $types = $home->shout($udId,$shout);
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
     * 呼唤列表
     */
    public function shoutList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $home->shoutList($udId,$page);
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
     * 已发布的呼唤列表
     */
    public function shoutCom()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $shout = input('post.shout');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $home->shoutCom($shout,$page);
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
     * 发布呼唤
     */
    public function shoutSend()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $shout = input('post.shout');
                $description = input('post.description');
                $types = $home->shoutSend($udId,$shout,$description);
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
     * 明星预播
     */
    public function advance()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $suid = input('post.suid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $home->advance($udId,$suid,$page);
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
     * 明星回放
     */
    public function playBack()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $suid = input('post.suid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $home->playBack($suid,$page);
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
     * 明星主页
     */
    public function star()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $suid = input('post.suid');
                $types = $home->star($udId,$suid);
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
     * 明星档案
     */
    public function resume()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $star = new Star();
                $suid = input('post.suid');
                $types = $star->resume($suid);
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
     * 守护榜
     */
    public function guard()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $star = new Star();
                $suid = input('post.suid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $star->guard($suid,$page);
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

}