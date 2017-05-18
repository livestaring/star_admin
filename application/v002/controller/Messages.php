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
    public function infoContent()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $type = input('post.type');
                $status = input('post.status') ? input('post.status') : 0;
                $page = input('post.page') ? input('post.page') : 1;
                $star = input('post.star') ? input('post.star') : 0;
                $types = $message->infoContent($udId,$type,$status,$page,$star);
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
                $parent = input('post.parent');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->leaveContent($parent,$page);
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
                $parent = input('post.parent');
                $page = input('post.page') ? input('post.page') : 1;
                $types = $message->commentContent($udId,$parent,$page);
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
     * 私信列表
     */
    public function privateList()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $message = new Message();
                $status = input('post.status') ? input('post.status') : 0;
                $page = input('post.page') ? input('post.page') : 1;
                $star = input('post.star') ? input('post.star') : 0;
                $types = $message->privateList($udId,$status,$page,$star);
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
                $suid = input('post.suid') ? input('post.suid') : 0;
                $page = input('post.page') ? input('post.page') : 1;
                $star = input('post.star') ? input('post.star') : 0;
                $types = $message->privateContent($suid,$udId,$page,$star);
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
                $message = new Message();
                if($star){
                    $types['advance'] = $message->msgList($udId,10,1,10);//预播
                }else{
                    $record = new Record();
                    $types['obtain'] = $record->obtain($udId,1);//中奖
                }
                $types['private'] = $message->privateList($udId,10,1,$star);//私信
                $types['leave'] = $message->infoContent($udId,30,10,1,$star); //留言
                $types['comment'] = $message->infoContent($udId,20,10,1,$star);//评论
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