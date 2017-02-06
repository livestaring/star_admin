<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class HomesController extends AdminbaseController
{
    protected $live_model,
              $liveList_model;

    public function _initialize()
    {
        parent::_initialize();
        $this->live_model = D("live");
        $this->liveList_model = D("liveList");
    }

    public function live()
    {
        $lists = $this->live_model->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function advance()
    {
        $lists = $this->liveList_model->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

}