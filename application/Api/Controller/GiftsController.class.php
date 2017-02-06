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
    protected $giftList_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->giftList_model = D("GiftList");
    }

    public function lists()
    {
        $lists = $this->giftList_model->order(array("id" => "DESC"))->select();
        $this->assign("lists", $lists);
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