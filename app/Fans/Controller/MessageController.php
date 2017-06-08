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
            $postData =  $this->httpPost(HTTP_WEB.$url,$data);
            echo json_encode($postData);
        }
    }

    public function comments()
    {
        return $this->fetch();
    }

    public function secret()
    {
        return $this->fetch();
    }

    public function messLeave()
    {
        return $this->fetch();
    }

    public function starLeave()
    {
        return $this->fetch();
    }

    public function starSecret()
    {
        return $this->fetch();
    }

    public function welfare()
    {
        return $this->fetch();
    }
}