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
    public function starHome(){
        if(request()->isPost()){
            $code = 200;
            $types['message'] = '暂无数据';
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //直播(未完成)
    public function liveList(){
        if(!request()->isPost()){
            $udid = input('post.udid');
            $token = session($udid);
            if(!$token) {
                if (empty($token[input('post.token')])) {
                    $code = 200;
                    $star = new Home();
                    $value = input('post.value');
                    $types = $star->liveList($value);
                    $content = input('post.');
                }else{
                    $code = 400;
                    $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $types['message'] = '登录超时,请先重新登录';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //预告(未完成)
    public function advance(){
        if(request()->isPost()){
            $code = 200;
            $types['message'] = '暂无数据';
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //获取分类类型
    public function starType(){
        if(request()->isPost()){
            $code = 200;
            $star = new Home();
            $types = $star->starType();
            $content = input('post.');
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //分类明星列表
    public function starList(){
        if(request()->isPost()){
            $udid = input('post.udid');
            $token = session($udid);
            if($token) {
                if (!empty($token[input('post.token')])) {
                    $code = 200;
                    $star = new Home();
                    $value = input('post.value');
                    $types = $star->starList($value);
                    $content = input('post.');
                }else{
                    $code = 400;
                    $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $types['message'] = '登录超时,请先重新登录';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //关注接口
    public function subscribe(){
        if(request()->isPost()){
            $udid = input('post.udid');
            $token = session($udid);
            if($token) {
                if (!empty($token[input('post.token')] )) {
                    $code = 200;
                    $star = new Home();
                    $follow = input('post.follow');
                    $types = $star->subscribe($udid,$follow);
                    $content = input('post.');
                }else{
                    $code = 400;
                    $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $types['message'] = '登录超时,请先重新登录';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //我关注的
    public function mySubscribe(){
        if(request()->isPost()){
            $udid = input('post.udid');
            $token = session($udid);
            if($token) {
                if (!empty($token[input('post.token')] )) {
                    $code = 200;
                    $star = new Home();
                    $types = $star->mySubscribe($udid);
                    $content = input('post.');
                }else{
                    $code = 400;
                    $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $types['message'] = '登录超时,请先重新登录';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }

    //取消关注接口
    public function unSubscribe(){
        if(request()->isPost()){
            $udid = input('post.udid');
            $token = session($udid);
            if($token) {
                if (!empty($token[input('post.token')] )) {
                    $code = 200;
                    $star = new Home();
                    $follow = input('post.follow');
                    $types = $star->unSubscribe($udid,$follow);
                    $content = input('post.');
                }else{
                    $code = 400;
                    $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $types['message'] = '登录超时,请先重新登录';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }
}