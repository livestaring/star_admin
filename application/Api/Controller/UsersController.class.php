<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class UsersController extends AdminbaseController
{
    protected $usersDetail_model,
              $config_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->usersDetail_model = D("UsersDetail");
        $this->config_model = D("Config");
    }

    public function lists()
    {
        $config = $this->config_model->where(array('c_type' => 3,'c_enabled' => 1))->select();
        $lists = $this->usersDetail_model->where(array('u_type' => array('lt',100)))->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
        $this->assign("config", $config);
        $this->display();
    }

    public function add()
    {
        $this->display();
    }

    public function add_post()
    {

    }

    public function edit()
    {
        $this->display();
    }

    public function edit_post()
    {

    }
}