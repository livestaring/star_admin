<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class MessagesController extends AdminbaseController
{
    protected $message_model,
              $bulletin_model,
              $usersDetail_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->message_model = D("Message");
        $this->bulletin_model = D("Bulletin");
        $this->usersDetail_model = D("UsersDetail");
    }

    public function user()
    {
        $lists = $this->message_model->where(array('m_type' => 20))->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['m_udid'];
                $uid[] =$list['m_receive'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->display();
    }

    public function content()
    {
        $id = intval(I("get.id"));
        $lists = $this->message_model->where(array("id" => $id))->find();
        if($lists){
            $uid[0] =$lists['m_udid'];
            $uid[1] =$lists['m_receive'];
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->display();
    }

    public function bulletin()
    {
        $count=$this->bulletin_model->where(array('b_type' => 10))->count();
        $page = $this->page($count, 20);
        $lists = $this->bulletin_model->where(array('b_type' => 10))->order('id desc')->select();
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function send()
    {
        $this->display();
    }
    public function sendPost()
    {
        if(IS_POST){
            if(!I("post.title") || !I("post.description")){
                $this->error("请填写完整表单内容");
            }
            $date['b_title'] = I("post.title");
            $date['b_description'] = I("post.description");
            $date['b_lasttime'] = I("post.lasttime");
            $date['b_type'] = 10;
            $date['b_userid'] = get_current_admin_id();
            if($this->bulletin_model->add($date)){
                $this->success("下发成功",U('Messages/bulletin'));
            }else{
                $this->error("下发失败");
            }
        }else{
            $this->error("非法请求");
        }
    }

    public function feedback()
    {
        $lists = $this->bulletin_model->where(array('b_type' => 20))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function winning()
    {
        $lists = $this->message_model->where(array('m_type' =>array('in','30,40')))->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['m_udid'];
                $uid[] =$list['m_receive'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->display();
    }
}