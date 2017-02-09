<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 * Content: 自古逢秋多寂寞，尼玛我却干通宵
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class AboutsController extends AdminbaseController
{
    protected $version_model,
              $users_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->version_model = D("Version");
        $this->users_model = D("Users");
    }

    public function version()
    {
        $count=$this->version_model->count();
        $page = $this->page($count, 20);
        $lists = $this->version_model
                ->order('id desc')
                ->limit($page->firstRow . ',' . $page->listRows)
                ->select();
        if($lists){
            foreach($lists as $list){
                $uid[] =$list['v_userid'];
            }
            $users=$this->users_model->field("id,user_login,user_nicename")->where(array('id'=>array('in',$uid)))->select();
            $this->assign("users", $users);
        }
        $this->assign("lists", $lists);
        $this->assign("page", $page->show('Admin'));
        $this->display();
    }

    public function add()
    {
        $this->display();
    }

    public function addPost()
    {
        if(IS_POST){
            $digital = intval(I("post.digital"));
            if(!I("post.number") || !I("post.link") || !I("post.description")){
                $this->error("请填写完整表单内容");
            }
            if($digital <= 0 || !is_numeric(I("post.digital"))){
                $this->error("请核对编号");
            }
            if(intval(I("post.type")) == 0 || intval(I("post.forcibly")) == 0){
                $this->error("请选择下拉框内容");
            }
            $date['v_description'] = I("post.description");
            $date['v_type'] = I("post.type");
            $date['v_number'] = I("post.number");
            $date['v_digital'] = $digital;
            $date['v_forcibly'] = I("post.forcibly");
            $date['v_link'] = I("post.link");
            $date['v_userid'] = get_current_admin_id();
            if($this->version_model->add($date)){
                $this->success("发布成功",U('Abouts/version'));
            }else{
                $this->error("发布失败");
            }
        }else{
            $this->error("非法请求");
        }
    }
}