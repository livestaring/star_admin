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
    //明星首页(未完成)
    public function starHome()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $types['message'] = '暂无数据';
                $content = input('post.');
            }else{
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //直播列表
    public function liveList()
    {
        $code = 200;
        $home = new Home();
        $types = $home->liveList(strtotime(date('Y-m-d H:i')));
        $content = input('post.');

//        if(request()->isPost()){
//            $udId = input('post.udid');
//            $token = input('post.token');
//            if($this->authentication($udId,$token)) {
//                $code = 200;
//                $types['message'] = '暂无数据';
//                $content = input('post.');
//            }else{
//                return ;
//            }
//        }else{
//            $code = 500;
//            $types['message'] = '请求错误';
//            $content = input('param.');
//        }
        $this->returnApi($types,$code,false,$content);

    }

    //创建房间
    public function buildRoom(){

    }

    //预告(未完成)
    public function advance()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $types['message'] = '暂无数据';
                $content = input('post.');
            }else{
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //获取分类类型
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

    //分类明星列表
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
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //关注接口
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
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //我关注的
    public function mySubscribe()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $home = new Home();
                $types = $home->mySubscribe($udId);
                $content = input('post.');
            }else{
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //取消关注接口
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
            }else{
                return ;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }
}