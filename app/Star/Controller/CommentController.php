<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace app\star\controller;

use cmf\controller\HomeBaseController;
use think\Request;

class CommentController extends HomebaseController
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

    public function lists()
    {
        return $this->fetch();
    }
    public function detail()
    {
        return $this->fetch();
    }

}