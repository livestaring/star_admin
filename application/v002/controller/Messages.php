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
                $types = $message->msgList($udId,$type,$page,$status);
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
     * 留言列表
     */
    public function leaveComment()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $type = input('post.type');
                $page = input('post.page') ? input('post.page') : 1;
                $star = input('post.star') ? input('post.star') : 0;
                $types = $message->leaveComment($udId,$type,$page,$star);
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
     * 留言详情
     */
    public function leaveContent()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $cid = input('post.cid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->leaveContent($cid,$page);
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
     * 动态详情
     */
    public function commentContent()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $cid = input('post.cid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->commentContent($udId,$cid,$page);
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
     * 私信详情
     */
    public function privateContent()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $cid = input('post.cid');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->privateContent($cid,$page);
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
                $star = input('post.star')? input('post.star') : 0;
                $about = new About();
                $types['bulletin'] = $about->bulletin(1);//公告
                $record = new Record();
                $types['obtain'] = $record->obtain($udId,1);//中奖
                $message = new Message();
                $types['advance'] = $message->msgList($udId,10,1,10);//私信
                $types['private'] = $message->leaveComment($udId,40,1,$star);//私信
                $types['leave'] = $message->leaveComment($udId,30,1,$star); //留言
                $types['comment'] = $message->leaveComment($udId,20,1,$star);//评论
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