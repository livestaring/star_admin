<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-5-02
 * Time: 09:45
 */

namespace Portal\Controller;
use Common\Controller\HomebaseController; 

class HomeController extends HomebaseController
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
}


