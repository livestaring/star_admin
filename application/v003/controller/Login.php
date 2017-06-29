<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\controller;

use app\v003\validate\LoginV;
use app\v003\model\LoginM;

class Login extends Controller
{
    /**
     * 第三方注册登录
     */
    public function registOther()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            if ($validate->scene('other')->check($content)) {
                $loginM = new LoginM();
                $ip = $this->request->ip(1,true);
                $user = $loginM->registOther($content,$ip);
                $code = 200;
                $token = $user['udid'];
            }else{
                $user['message'] = $validate->getError();
                $code = 400;
                $token = NULL;
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user,$code,$token,$content);

    }

    /**
     * 手机号注册
     */
    public function registPhone()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            $codes = cache($content['phone']);
            if($codes == $content['code']){
                if ($validate->scene('phone')->check($content)) {
                    cache($content['phone'], NULL);
                    $loginM = new LoginM();
                    $ip = $this->request->ip(1,true);
                    $user = $loginM->registPhone($content,$ip);
                    $token = $user['udid'];
                    $code = 200;
                    if(!empty($user['code'])){
                        $code = $user['code'];
                        $token = NULL;
                    }
                }else{
                    $user['message'] = $validate->getError();
                    $code = 400;
                    $token = NULL;
                }
            }else{
                $code = 400;
                $token = NULL;
                $user['message'] = '请检查验证码是否正确';
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user,$code,$token,$content);

    }

    /**
     * 手机号登录
     */
    public function signIn()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            if ($validate->scene('signIn')->check($content)) {
                $loginM = new LoginM();
                $ip = $this->request->ip(1,true);
                $user = $loginM->signIn($content,$ip);
                $code = 200;
                $token = $user['udid'];
                if(!empty($user['code'])){
                    $code = $user['code'];
                    $token = NULL;
                }
            }else{
                $user['message'] = $validate->getError();
                $code = 400;
                $token = NULL;
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user,$code,$token,$content);

    }

    /**
     * 获取验证码
     */
    public function getVerifyCode()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            if ($validate->scene('verifyCode')->check($content)) {
                $loginM = new LoginM();
                $user = $loginM->getVerifyCode($content);
                $code = 200;
                if(!empty($user['code'])){
                    $code = $user['code'];
                }
            }else{
                $user['message'] = $validate->getError();
                $code = 400;
            }
        }else{
            $code = 500;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user,$code,NULL,$content);
    }

    /**
     * 重设密码
     */
    public function setPassword()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            if (cache($content['phone']) == $content['code']) {
                if ($validate->scene('setPassword')->check($content)) {
                    cache($content['phone'], NULL);
                    $loginM = new LoginM();
                    $ip = $this->request->ip(1,true);
                    $user = $loginM->setPassword($content,$ip);
                    $code = 200;
                }else{
                    $user['message'] = $validate->getError();
                    $code = 400;
                }
            } else {
                $code = 400;
                $user['message'] = '请检查验证码是否正确';
            }
        } else {
            $code = 500;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user, $code, NULL, $content);
    }

    /**
     * 退出登录
     */
    public function signOut()
    {
        if($this->request->isPost()){
            $validate = new LoginV();
            $content = $this->request->post();
            if ($validate->scene('signOut')->check($content)) {
                if($this->authentication($content['udid'],$content['token'])) {
                    $loginM = new LoginM();
                    $user = $loginM->signOut($content);
                    $code = 200;
                }else{
                    return false;
                }
            }else{
                $user['message'] = $validate->getError();
                $code = 400;
            }
        }else{
            $code = 500;
            $user['message'] = '请求错误';
            $content = $this->request->param();
        }
        $this->returnApi($user,$code,false,$content);
    }
}