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
            if(input('file.img')){
                $data['img'] = input("file.img");
            }
            $this->httpPost(HTTP_WEB.$url,$data);
        }
    }

    public function lists()
    {

        $this->assign("spost", HTTP_WEB);
        $this->assign("simgs", HTTP_IMG.VERSION_LIVESTAR.'/Default/');
        return $this->fetch("lists");
    }
    public function detail()
    {
        return $this->fetch("detail");
    }

}