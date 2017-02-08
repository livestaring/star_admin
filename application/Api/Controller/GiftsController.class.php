<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class GiftsController extends AdminbaseController
{
    protected $giftList_model,
              $gift_model,
              $stars_model,
              $users_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->giftList_model = D("GiftList");
        $this->gift_model = D("Gift");
        $this->stars_model = D("Star");
        $this->users_model = D("Users");
    }

    public function lists()
    {
        $count=$this->giftList_model->count();
        $page = $this->page($count, 20);
        $lists = $this->giftList_model
                ->order('g_status asc,id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();

        if($lists){
            foreach($lists as $list){
                $uid[] =$list['g_userid'];
            }
            $users=$this->users_model->field("id,user_login,user_nicename")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }

        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->assign("param",I("param."));
        $this->display();
    }

    public function add()
    {
        $this->display();
    }

    public function addPost()
    {
        if (IS_POST) {
            $total = intval(I("post.total"));
            if(!I("post.name") || !I("post.sponsor")){
                $this->error("请填写完整表单内容");
            }
            if($total <= 0 || !is_numeric(I("post.total"))){
                $this->error("请核对下发数量");
            }
            $date['g_name'] = I("post.name");
            $date['g_sponsor'] = I("post.sponsor");
            $date['g_total'] = $total;
            $date['g_status'] = 0;
            $date['g_userid'] = get_current_admin_id();
            $date['g_description'] = I("post.description");
            if($this->giftList_model->add($date)){
                $this->success("添加成功",U('Gifts/lists'));
            }else{
                $this->error("添加失败");
            }
        }else{
            $this->error("非法请求");
        }
    }

    public function issued()
    {
        $lists = $this->stars_model->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
        $this->assign("param",I("param."));
        $this->display();
    }

    public function issuedPost()
    {
        if(IS_POST){
            $glid = intval(I("post.glid"));
            $star = intval(I("post.star"));
            $total = intval(I("post.total"));

            if($total <= 0 || !is_numeric(I("post.total"))){
                $this->error("请核对下发数量");
            }
            $giftList=$this->giftList_model->where(array('id'=>$glid))->find();
            if($giftList['g_total'] - $total <0){
                $this->error("库存不足");
            }
            $date['g_udid'] = $star;
            $date['g_glid'] = $glid;
            $date['g_amount'] = $total;
            $date['g_userid'] = get_current_admin_id();
            $date['g_description'] = I("post.description");
            if($this->gift_model->add($date)){
                $this->giftList_model->where(array('id'=>$glid))->setInc('g_use',$total);
                $this->success("下发成功",U('Gifts/lists'));
            }else{
                $this->error("下发失败");
            }
        }else{
            $this->error("非法请求");
        }

    }

    public function delete()
    {
        if(I("get.id")){
            $id = intval(I("get.id"));
            $date['g_status'] = 30;
            $date['g_deltime'] = date('Y-m-d H:i:s');
            if($this->giftList_model->where(array("id"=>$id))->save($date)!==false) {
                $this->success("删除成功");
            }else{
                $this->error("删除失败！");
            }
        }
    }

    public function status()
    {
        if(I("get.id")){
            $id = I('get.id');
            if(I("get.status") == 10){
                $date['g_status'] = I("get.status");
            }
            if(I("get.status") == 20){
                $date['g_status'] = I("get.status");
            }
            if ( $this->giftList_model->where(array('id'=>$id))->save($date)!==false) {
                $this->success("状态更新成功！");
            } else {
                $this->error("状态更新失败！");
            }
        }
    }
}