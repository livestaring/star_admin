<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace Portal\Controller;

use Common\Controller\HomebaseController;

class PersonalController extends HomebaseController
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
            if($_FILES["file"]){
                $data['img'] = $_FILES["file"];
            }
            $postData = $this->httpPost(HTTP_WEB.$url,$data);
            echo json_encode($postData);
        }
    }

    public function focus()
    {
        $this->display("focus");
    }

    public function gift()
    {
        $this->display("gift");
    }

    public function imgChange()
    {
        $this->display("imgChange");
    }

    public function infoChange()
    {
        $this->display("infoChange");
    }

    public function leval()
    {
        $this->display("leval");
    }

    public function money()
    {
        $this->display("money");
    }

    public function package()
    {
        $this->display("package");
    }
    public function headPicChange()
    {
        $this->display("headPicChange");
    }
}