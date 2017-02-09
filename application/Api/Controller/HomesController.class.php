<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 * Content: 相见时难别亦难，天天逼逼进度慢
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class HomesController extends AdminbaseController
{
    protected $live_model,
              $liveList_model,
              $usersDetail_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->live_model = D("live");
        $this->liveList_model = D("liveList");
        $this->usersDetail_model = D("UsersDetail");
    }

    public function live()
    {
        $count=$this->live_model->count();
        $page = $this->page($count, 20);
        $lists = $this->live_model->order('l_top desc,l_status asc,id desc')->limit($page->firstRow . ',' . $page->listRows)->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['l_udid'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function advance()
    {
        $count=$this->liveList_model->count();
        $page = $this->page($count, 20);
        $lists = $this->liveList_model->order('l_top desc,l_status asc,id desc')->limit($page->firstRow . ',' . $page->listRows)->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['l_udid'];
            }
            $users=$this->usersDetail_model->field("id,u_username,u_nickname")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function closeLive()
    {
        if(I("get.id")){
            $id = I('get.id');
            $date['l_status'] = I("get.status");
            if ( $this->live_model->where(array('id'=>$id))->save($date)!==false) {
                $this->success("关闭成功！");
            } else {
                $this->error("关闭失败！");
            }
        }
    }

    public function statusLive()
    {
        if(I("get.id")){
            $id = I('get.id');
            $date['l_top'] = I("get.top");
            if ( $this->live_model->where(array('id'=>$id))->save($date)!==false) {
                $this->success("状态更新成功！");
            } else {
                $this->error("状态更新失败！");
            }
        }
    }

    public function closeAdvance()
    {
        if(I("get.id")){
            $id = I('get.id');
            $date['l_status'] = I("get.status");
            if ( $this->liveList_model->where(array('id'=>$id))->save($date)!==false) {
                $this->success("关闭成功！");
            } else {
                $this->error("关闭失败！");
            }
        }
    }

    public function statusAdvance()
    {
        if(I("get.id")){
            $id = I('get.id');
            $date['l_top'] = I("get.top");
            if ( $this->liveList_model->where(array('id'=>$id))->save($date)!==false) {
                $this->success("状态更新成功！");
            } else {
                $this->error("状态更新失败！");
            }
        }
    }
}