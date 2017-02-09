<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 * Content: 桃花潭水深千尺，淹死产品行不行
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class MessagesController extends AdminbaseController
{
    protected $message_model,
              $bulletin_model,
              $usersDetail_model,
              $users_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->message_model = D("Message");
        $this->bulletin_model = D("Bulletin");
        $this->usersDetail_model = D("UsersDetail");
        $this->users_model = D("Users");
    }

    public function user()
    {
        $where['m_type'] = 20;
        $count=$this->message_model->where($where)->count();
        $page = $this->page($count, 20);
        $lists = $this->message_model
                ->where($where)
                ->order('id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['m_udid'];
                $uid[] =$list['m_receive'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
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
        $where['b_type'] = 10;
        $count=$this->bulletin_model->where($where)->count();
        $page = $this->page($count, 20);
        $lists = $this->bulletin_model
                ->where($where)
                ->order('id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['b_userid'];
            }
            $users=$this->users_model->field("id,user_login,user_nicename")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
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
        $where['b_type'] = 20;
        $count=$this->bulletin_model->where($where)->count();
        $page = $this->page($count, 20);
        $lists = $this->bulletin_model
                ->where($where)
                ->order('id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['b_udid'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function winning()
    {
        $where['m_type'] = array('in','30,40');
        $count=$this->message_model->where($where)->count();
        $page = $this->page($count, 20);
        $lists = $this->message_model
                ->where($where)
                ->order('id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['m_udid'];
                $uid[] =$list['m_receive'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }
}