<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace Portal\Controller;

use Common\Controller\HomebaseController;

class IndexController extends HomebaseController
{
    public function index()
    {
        $this->display(":index");
    }

    public function signOut()
    {
        $this->display(":index");
    }

    public function register()
    {
        $this->display(":register");
    }

    public function verify()
    {
        $verify = I("post.verify");
        if(empty($verify)){
            $code = 0;
            $data = '验证码不能为空';
        }elseif(!sp_check_verify_code()){
            $code = 0;
            $data = '验证码填写错误';
        }else{
            $code = 1;
            $data = '验证通过';
        }
        $result = [
            'data' => $data,
            'code' => $code,
            'token' => 'null',
            'time' => $_SERVER['REQUEST_TIME'],
            'content'  => I("param."),
        ];
        echo json_encode($result);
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