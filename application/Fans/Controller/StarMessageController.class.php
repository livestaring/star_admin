<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace Fans\Controller;

use Common\Controller\HomebaseController;

class StarMessageController extends HomebaseController
{
    public function starSecret()
    {
        $this->display("starSecret");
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
    public function starLeaveMess()
    {
        $this->display("starLeaveMess");
    }
}