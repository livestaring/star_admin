<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/16
 * Time: 18:14
 */

namespace app\v001\controller;

use app\v001\model\Message;

class Messages extends Controller
{
    //我的消息
    public function message()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $types = $message->message($udId);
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

    //消息列表
    public function info()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $mid = input('post.mid');
                $types = $message->info($udId,$mid);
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