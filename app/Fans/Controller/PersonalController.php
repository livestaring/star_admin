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

class PersonalController extends HomebaseController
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
            if(input('file.img')){
                $data['img'] = input("file.img");
            }
            $postData =  $this->httpPost(HTTP_WEB.$url,$data);
            echo json_encode($postData);
        }
    }

    public function focus()
    {
        return $this->fetch();
    }

    public function gift()
    {
        return $this->fetch();
    }

    public function imgChange()
    {
        return $this->fetch();
    }

    public function infoChange()
    {
        return $this->fetch();
    }

    public function leval()
    {
        return $this->fetch();
    }

    public function money()
    {
        return $this->fetch();
    }

    public function package()
    {
        return $this->fetch();
    }
    public function headPicChange()
    {
        $this->assign("spost", HTTP_WEB);
        $this->assign("simgs", HTTP_IMG.'Default');
        return $this->fetch();
    }
}