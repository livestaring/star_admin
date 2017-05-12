<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Message;
use app\v002\model\About;
use app\v002\model\Record;

class Messages extends Controller
{

    /**
     * 未读消息
     */
    public function unread()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $types = $message->unread($udId);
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
     * 消息列表
     */
    public function msgList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $type = input('post.type');
                $page = input('post.page') ? input('post.page') : 1;
                $status = input('post.status') ? input('post.status') : 0;
                $follow = input('post.follow') ? input('post.follow') : 0;
                $types = $message->msgList($udId,$type,$page,$status,$follow);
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
     * 消息内容
     */
    public function msgInfo()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $mid = input('post.mid');
                $types = $message->msgInfo($udId,$mid);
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
     * 消息发送
     */
    public function msgSend()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $receive = input('post.receive');
                $description = input('post.description');
                $type = input('post.type');
                $types = $message->msgSend($udId,$receive,$description,$type);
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
     * 设置已读
     */
    public function haveRead()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $type = input('post.type');
                $types = $message->haveRead($udId,$type);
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
     * 消息中心
     */
    public function center()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $about = new About();
                $types['bulletin'] = $about->bulletin(1);
                $record = new Record();
                $types['obtain'] = $record->obtain($udId,1);
                $message = new Message();
                $types['subscribe'] = $message->msgList($udId,10,1,10);
                $types['private'] = $message->msgList($udId,20,1,10);
                $types['prizes'] = $message->msgList($udId,30,1,10);
                $types['packs'] = $message->msgList($udId,40,1,10);
                $types['booked'] = $message->msgList($udId,50,1,10);
                $types['stay'] = $message->msgList($udId,60,1,10);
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
     * 留言列表
     */
    public function leaveList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $receive = input('post.receive');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->leaveList($receive,$page);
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
                $message = new Message();
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->myCom($udId,$page);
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