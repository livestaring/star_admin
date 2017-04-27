<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Model;

class Controller
{
    /**
     * 登录验证
     */
    public function authentication($udId,$token)
    {
        $sToken = cache('User-'.$udId);
        if($sToken) {
            if ($sToken === $token) {
                return true;
            }else{
                $code = 300;
                $types['message'] = '您的账户已在其他设备登录。如非本人操作请及时修改密码';
                $content = input('post.');
            }
        }else{
            $code = 300;
            $types['message'] = '登录超时,请先重新登录';
            $content = input('post.');
        }
        $this->returnApi($types,$code,false,$content);
        exit();
    }

    /**
     * 数据返回
     */
    public function returnApi($data = [], $code = 100, $token = '',$content = [])
    {
//        return ['data'=>$data,'code'=>$code,'token' => $this->tokenProduce($token),'time' => $_SERVER['REQUEST_TIME'],'content'  => $content];
        /**
         * header部分解决web端ajax跨域问题。后期需要在web端项目写自己的请求方式。不使用ajax跨域
         */
        header("Access-Control-Allow-Origin: *");
        header('Access-Control-Allow-Methods: POST');
        header('Access-Control-Max-Age: 3600');

        $result = [
            'data' => $data,
            'code' => $code,
            'token' => $this->tokenProduce($token),
            'time' => $_SERVER['REQUEST_TIME'],
            'content'  => $content,
        ];
        echo json_encode($result);
    }

    /**
     * token生成
     */
    private function tokenProduce($name, $type = 'sha1')
    {
        if($name){
            $model = new Model();
            $token = $model->tokenProduce($name,$type);
        }else{
            $token = NULL;
        }
        return $token;
    }

    /**
     * token销毁
     */
    public function tokenDestroy($name)
    {
        $model = new Model();
        $model->tokenDestroy($name);
    }

    /**
     * 密码生成
     */
    public function spPassword($password)
    {
        $model = new Model();
        $pass = $model->spPassword($password);
        return $pass;
    }

    /**
     * 验证码下发
     */
    public function verifyCode($phone)
    {
        $model = new Model();
        $code = $model->verifyCode($phone);
        $result = "提醒您本次操作的验证码是：$code 有效期15分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线【Live Satr】";
        return $result;
    }

}