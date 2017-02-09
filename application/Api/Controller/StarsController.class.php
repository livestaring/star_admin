<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 * Content: 忽如一夜春风来，整个部门被全开
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class StarsController extends AdminbaseController
{
    protected $stars_model,
              $config_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->stars_model = D("Star");
        $this->config_model = D("Config");
    }

    public function lists()
    {
        $config = $this->config_model->where(array('c_type' => 3,'c_enabled' => 1))->select();
        $lists = $this->stars_model->order('id desc')->select();
        $this->assign("lists", $lists);
        $this->assign("config", $config);
        $this->display();
    }
}