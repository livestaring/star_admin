<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace Portal\Controller;

use Common\Controller\HomebaseController;

class IndexController extends HomebaseController
{
    public function index() {
        $this->display(":index");
    }

    public function postData() {
        if(I("post.url")){
            $url = I("post.url");
            $data = I("post.data");
        }else{
            $url = 'Tests';
            $data = [];
        }
        $postData = $this->httpPost(HTTP_WEB.$url,$data);
        echo json_encode($postData);
    }
}