<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\controller;

use app\v003\model\User;

class Users extends Controller
{

    /**
     * 我关注的
     */
    public function mySubscribe()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)){
                $code = 200;
                $user = new User();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $user->mySubscribe($udId,$page);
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
     * 我订阅的
     */
    public function myBooked()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)){
                $code = 200;
                $user = new User();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $user->myBooked($udId,$page);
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
     * 账户余额
     */
    public function balance()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $user = new User();
                $types = $user->balance($udId);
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
     * 账户经验
     */
    public function score()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $user = new User();
                $types = $user->score($udId);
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
                $user = new User();
                $follow = input('post.follow');
                $types = $user->subscribe($udId,$follow);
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
     * 修改信息
     */
    public function edit()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $user = new User();
                $data = null;

                if(!empty(input('post.nickname'))){
                    $data['u_nickname'] = input('post.nickname');
                }

                if(!empty(input('post.sex'))){
                    $data['u_sex'] = input('post.sex');
                }

                if(!empty(input('post.age'))){
                    $data['u_age'] = input('post.age');
                }

                if(!empty(input('post.province')) && !empty(input('post.city')) && !empty(input('post.region'))){
                    $data['u_province'] = input('post.province');
                    $data['u_city'] = input('post.city');
                    $data['u_region'] = input('post.region');
                }

                $path = input('post.path') ? input('post.path') : 0;
                $file = input('post.file') ? input('post.file') : 0;
                $types = $user->edit($udId,$data,$path,$file);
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