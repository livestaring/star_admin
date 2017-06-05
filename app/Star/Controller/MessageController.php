<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace app\Star\Controller;

use cmf\controller\HomeBaseController;
use think\Request;

class MessageController extends HomebaseController
{
    public function postData()
    {
        $url = input("post.url");
        $data = Request::instance()->post('data/a');
        if($url && $data){
            $postData =  $this->httpPost(HTTP_WEB.$url,$data);
            echo json_encode($postData);
        }
    }
    public function announce()
    {
        return $this->fetch();
    }
    public function host()
    {
        return $this->fetch();
    }
    public function secret()
    {
        return $this->fetch();
    }

}