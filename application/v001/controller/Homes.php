<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/16
 * Time: 9:28
 */

namespace app\v001\controller;

use app\v001\model\Home;

class Homes extends Controller
{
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
                $page = input('post.page') ? input('post.page')-1 : 0;
                $status = input('post.status') ? input('post.status') : 1;
                $types = $home->liveList($page,$status);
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
                $page = input('post.page') ? input('post.page')-1 : 0;
                $code = 200;
                $home = new Home();
                $types = $home->advanceList($page);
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
                $types = $home->likeRoom($channel);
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
                $group = input('post.group');
                $status = input('post.status');
                $types = $home->editRoom($udId,$channel,$group,$status);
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
     * 分类类型
     */
    public function starType()
    {
        if(request()->isPost()){
            $code = 200;
            $home = new Home();
            $types = $home->starType();
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    /**
     * 分类明星
     */
    public function starList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $value = input('post.value');
                $types = $home->starList($value);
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
     * 关注别人
     */
    public function subscribe()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $follow = input('post.follow');
                $types = $home->subscribe($udId,$follow);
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
     * 取消关注
     */
    public function unSubscribe()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $follow = input('post.follow');
                $types = $home->unSubscribe($udId,$follow);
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