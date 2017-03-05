<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/13
 * Time: 15:13
 */

namespace app\v001\controller;

use app\v001\model\About;

class Abouts extends Controller
{
    /**
     * 公告
     */
    public function bulletin()
    {
        if(request()->isPost()){
            $code = 200;
            $about = new About();
            $types = $about->bulletin();
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    /**
     * 版本
     */
    public function version()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $about = new About();
                $type = input('post.type');
                $types = $about->version($type);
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
     * 反馈
     */
    public function feedback()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $about = new About();
                $title = input('post.title');
                $description = input('post.description');
                $types = $about->feedback($udId,$title,$description,20);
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
     * 广告页
     */
    public function advertising()
    {
        if(request()->isPost()){
            $code = 200;
            $about = new About();
            $types = $about->advertising();
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }
}