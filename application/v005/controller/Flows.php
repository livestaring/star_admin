<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-8-7
 * Time: 13:11
 */

namespace app\v005\controller;

use app\v005\model\Flow;

class Flows extends Controller
{
    /**
     * 流量包列表
     */
    public function flowList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $flow = new Flow();
                $types = $flow->flowList();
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
     * 流量包列表
     */
    public function balance()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $flow = new Flow();
                $types = $flow->balance();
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