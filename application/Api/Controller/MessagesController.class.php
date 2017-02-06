<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-2-3
 * Time: 11:15
 */

namespace Api\Controller;

use Common\Controller\AdminbaseController;

class MessagesController extends AdminbaseController
{
    protected $message_model,
              $bulletin_model;
    public function _initialize()
    {
        parent::_initialize();
        $this->message_model = D("Message");
        $this->bulletin_model = D("Bulletin");
    }

    public function user()
    {
        $lists = $this->message_model->where(array('m_type' => 20))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function bulletin()
    {
        $lists = $this->bulletin_model->where(array('b_type' => 10))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function feedback()
    {
        $lists = $this->bulletin_model->where(array('b_type' => 20))->select();
        $this->assign("lists", $lists);
        $this->display();
    }

    public function winning()
    {
        $lists = $this->message_model->where(array('m_type' =>array('in','30,40')))->select();
        $this->assign("lists", $lists);
        $this->display();
    }
}