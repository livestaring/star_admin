<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\controller;

use app\v003\model\About;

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
            $page = input('post.page') ? input('post.page') : 1;
            $types = $about->bulletin($page);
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
            $code = 200;
            $about = new About();
            $type = input('post.type');
            $types = $about->version($type);
            $content = input('post.');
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
                $description = input('post.description');
                $types = $about->feedback($udId,$description,20);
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
            $type = input('post.type');
            $digital = input('post.digital');
            $types = $about->advertising($digital,$type);
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    /**
     * 图片上传
     */
    public function upload()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $about = new About();
                $types = $about->upload(input('file.'));
                $content = input('post.');
                if(!empty($types['code'])){
                    $code = $types['code'];
                    $types = $types['error'];
                }
            }else{
                return false;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        /**
         * web 端上传图片需要跨域支持。
         */
        header("Access-Control-Allow-Origin: http://test.livestaring.com");
        header('Access-Control-Allow-Methods: POST');
        header('Access-Control-Max-Age: 3600');
        $this->returnApi($types,$code,false,$content);

    }

    /**
     * 搜索
     */
    public function search()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $about = new About();
                $content = input('post.content');
                $types = $about->search($udId,$content);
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