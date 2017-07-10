<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-5-02
 * Time: 09:45
 */

namespace app\fans\controller;

use cmf\controller\HomeBaseController;
use think\Request;

class HomeController extends HomebaseController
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
}


