<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Home;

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
                $types['advance'] = $home->advanceList($page,$advance);
                $types['play'] = $home->playBack($page,$play);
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
                $status = input('post.status');
                $types = $home->editRoom($channel,$status);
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
     * 分类明星列表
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
                $types = $home->starList($page);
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