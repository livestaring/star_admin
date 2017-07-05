<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-5-2
 * Time: 16:16
 */

namespace app\v004\controller;

use app\v004\model\Record;

class Records extends Controller
{


    /**
     * 购买记录
     */
    public function buy()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $record = new Record();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $record->buy($udId,$page);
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
     * 观看记录
     */
    public function watch()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $record = new Record();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $record->watch($udId,$page);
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
     * 发送记录
     */
    public function sendList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $record = new Record();
                $type = input('post.type');
                $suid = input('post.suid') ? input('post.suid') : $udId;
                $page = input('post.page') ? input('post.page') : 1;
                $types = $record->sendList($suid,$type,$page);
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
     * 我的礼物
     */
    public function prizes()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $page = input('post.page') ? input('post.page') : 1;
                $record = new Record();
                $types = $record->prizes($udId,$page);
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
     * 我的红包
     */
    public function packs()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $record = new Record();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $record->packs($udId,$page);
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
     * 获奖记录
     */
    public function obtain()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $record = new Record();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $record->obtain($udId,$page);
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