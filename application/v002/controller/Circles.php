<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-25
 * Time: 9:52
 */

namespace app\v002\controller;

use app\v002\model\Circle;

class Circles extends Controller
{
    /**
     * 圈子列表
     */
    public function CircleList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->CircleList($page);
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
     * 圈子内容
     */
    public function CircleInfo()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $page = input('post.cid');
                $types = $circle->CircleInfo($page);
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
     * 圈子发布
     */
    public function send()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $description = input('post.description');
                $path = input('post.path') ? input('post.path') : 0;
                $file = input('post.file') ? input('post.file') : 0;
                $types = $circle->msgSend($udId,$description,$cid,$path,$file);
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
     * 圈子评论
     */
    public function comment()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $description = input('post.description');
                $types = $circle->comment($udId,$description,$cid);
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
     * 点赞圈子
     */
    public function likeCircle()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $types = $circle->likeCircle($cid);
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