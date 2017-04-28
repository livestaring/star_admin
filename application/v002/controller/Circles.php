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
    public function circleList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->circleList($page);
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
                $types = $circle->likeCircle($udId,$cid);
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
    public function comSend()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $description = input('post.description');
                $types = $circle->comSend($udId,$description,$cid);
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
     * 评论列表
     */
    public function comList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->comList($cid,$page);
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
     * 分享圈子
     */
    public function shareCircle()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $cid = input('post.cid');
                $types = $circle->shareCircle($udId,$cid);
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