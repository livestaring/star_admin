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

class PersonalController extends HomebaseController
{
    public function postData()
    {
        $url = input("post.url");
        $data = Request::instance()->post('data/a');
        if($url && $data){
            $this->httpPost(HTTP_WEB.VERSION_LIVESTAR.DS.$url,$data);
        }
    }
    public function hostPage()
    {
        return $this->fetch("hostPage");
    }

    public function modify()
    {
        $this->assign("spost", HTTP_WEB.VERSION_LIVESTAR.DS);
        $this->assign("simgs", HTTP_IMG.VERSION_LIVESTAR.DS.'Default');
        return $this->fetch("modify");
    }
}