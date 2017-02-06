<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class AboutsController extends AdminbaseController
{
    protected $version_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->version_model = D("Version");
    }

    public function version()
    {
        $lists = $this->version_model->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
        $this->display();
    }


}