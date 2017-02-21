<?php
/**
 *      _______ _     _       _     _____ __  __ ______
 *     |__   __| |   (_)     | |   / ____|  \/  |  ____|
 *        | |  | |__  _ _ __ | | _| |    | \  / | |__
 *        | |  | '_ \| | '_ \| |/ / |    | |\/| |  __|
 *        | |  | | | | | | | |   <| |____| |  | | |
 *        |_|  |_| |_|_|_| |_|_|\_\\_____|_|  |_|_|
 */

namespace Portal\Controller;
use Common\Controller\HomebaseController;
/**
 * 首页
 */
class LoginController extends HomebaseController {
	public function index() {
    	$this->display(":index");
    }
    public function signIn()
    {
        if(IS_POST){
            if(!I("post.phone") || !I("post.password")){
                $this->error("请填写用户名和密码");
            }
            $url = HTTP_WEB.'Login/signIn';
            $date['phone'] = I("post.phone");
            $date['password'] = I("post.password");
            $postLogin = $this->httpPost($url,$date);
            if($postLogin['code'] == 200){
                session('user',$postLogin['data']);
                session('token',$postLogin['token']);
                $this->success("登录成功",U('Homes/liveList'));
            }else{
                $msg = $postLogin['data']['message'];
                $this->error("$msg");
            }
        }else{
            $this->error("非法请求",U('Login/index'));
        }
    }

    public function signOut()
    {
        $url = HTTP_WEB.'Login/signOut';
        $date['udid'] = session('user.udid');
        $date['token'] = session('token');
        $this->httpPost($url,$date);
        session('user',null);
        session('token',null);
        $this->success("退出登录",U('Login/index'));
    }
}


