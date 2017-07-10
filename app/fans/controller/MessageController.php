<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace app\fans\controller;

use cmf\controller\HomeBaseController;
use think\Request;

class MessageController extends HomebaseController
{

    public function index()
    {
        return $this->fetch();
    }

    public function postData()
    {
        $url = input("post.url");
        $data = Request::instance()->post('data/a');
        if($url && $data){
            $this->httpPost(HTTP_WEB.VERSION_LIVESTAR.DS.$url,$data);
        }
    }

    public function announce()
    {
        return $this->fetch("index");
    }

    public function comments()
    {
        return $this->fetch("comments");
    }

    public function secret()
    {
        return $this->fetch("secret");
    }

    public function messLeave()
    {
        return $this->fetch("messLeave");
    }

    public function starLeave()
    {
        return $this->fetch("starLeave");
    }

    public function starSecret()
    {
        return $this->fetch("starSecret");
    }

    public function welfare()
    {
        return $this->fetch("welfare");
    }
}