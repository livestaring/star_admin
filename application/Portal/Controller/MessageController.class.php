<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace Portal\Controller;

use Common\Controller\HomebaseController;

class MessageController extends HomebaseController
{
    public function index()
    {
        $this->display("index");
    }

    public function postData()
    {
        if(I("post.url") && I("post.data")){
            $url = I("post.url");
            $data = I("post.data");
            $postData = $this->httpPost(HTTP_WEB.$url,$data);
            echo json_encode($postData);
        }
    }

    public function announce()
    {
        $this->display("announce");
    }

    public function welfare()
    {
        $this->display("welfare");
    }

    public function secret()
    {
        $this->display("secret");
    }

    public function messLeave()
    {
        $this->display("messLeave");
    }

    public function comments()
    {
        $this->display("comments");
    }
}