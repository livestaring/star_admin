<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-2-3
 * Time: 11:15
 * Content: 忽如一夜春风来，整个部门被全开
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class StarsController extends AdminbaseController
{
    protected $stars_model,
              $config_model,
              $usersDetail_model,
              $deduction_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->stars_model = D("Star");
        $this->config_model = D("Config");
        $this->usersDetail_model = D("UsersDetail");
        $this->deduction_model = D("Deduction");
    }

    public function lists()
    {
        $config = $this->config_model->where(array('c_type' => 3,'c_enabled' => 1))->select();
        $count=$this->stars_model->count();
        $page = $this->page($count,20);
        $lists = $this->stars_model->order('id desc')->limit($page->firstRow . ',' . $page->listRows)->select();
        $this->assign("lists", $lists);
        $this->assign("config", $config);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function details()
    {
        $id = intval(I("get.id"));
        $lists = $this->usersDetail_model->where(array("id" => $id))->find();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function charge()
    {
        $count=$this->stars_model->count();
        $page = $this->page($count,20);
        $lists = $this->stars_model->order('id desc')->limit($page->firstRow . ',' . $page->listRows)->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['s_udid'];
            }
            $users=$this->usersDetail_model->field("id,u_balance")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function deduction()
    {
        $id = intval(I("get.id"));
        $lists = $this->stars_model->where(array("s_udid" => $id))->find();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function deductionPost()
    {
        if (IS_POST) {
            $amount = intval(I("post.amount"));
            if($amount <= 0 || !is_numeric(I("post.amount"))){
                $this->error("请核对打款金额");
            }
            $id = intval(I("post.udid"));
            $usersDetail = $this->usersDetail_model->where(array("id" => $id))->find();
            if($usersDetail['u_balance'] - $amount <0){
                $this->error('当前明星账户余额不足');
            }
            if($_FILES){
                $date['d_image'] =$this->saveImage($_FILES["loding_pic"],CONTROLLER_NAME);
            }else{
                $this->error('请上传图像');
            }
            $date['d_udid'] = $id;
            $date['d_amount'] = $amount;
            $date['d_userid'] = get_current_admin_id();
            $date['d_description'] = I("post.description");
            if($this->deduction_model->add($date)){
                $this->usersDetail_model->where(array('id'=>$id))->setDec('u_balance',$amount);
                $this->success("添加成功",U('Stars/charge'));
            }else{
                $this->error("添加失败");
            }
        }else{
            $this->error("非法请求");
        }
    }
}