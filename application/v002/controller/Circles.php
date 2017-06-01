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
                $suid = input('post.suid') ? input('post.suid') : 0;
                $types = $circle->circleList($udId,$suid,$page);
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
     * 我的圈子列表
     */
    public function myCircle()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->circleList($udId,$udId,$page);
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
     * 发布动态
     */
    public function dynamic()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $description = input('post.description');
                $path = input('post.path') ? input('post.path') : 0;
                $file = input('post.file') ? input('post.file') : 0;
                $types = $circle->dynamic($udId,$description,$path,$file);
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
     * 评论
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
                $type = input('post.type');
                $parent = input('post.parent') ? input('post.parent') : 0;
                $pudid = input('post.pudid') ? input('post.pudid') : 0;
                $types = $circle->comSend($udId,$description,$cid,$parent,$pudid,$type);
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
                $type = input('post.type');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->comList($cid,$type,$udId,$page);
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
     * 我的评论
     */
    public function myCom()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $circle = new Circle();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $circle->myCom($udId,$page);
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