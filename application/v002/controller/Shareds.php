<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-5-10
 * Time: 14:15
 */

namespace app\v002\controller;

use app\v002\model\Shared;

class Shareds extends Controller
{
    /**
     * 明星档案
     */
    public function resume()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $code = 200;
                $star = new Shared();
                $types = $star->resume($udId);
                $content = input('post.');
            }else{
                return false;
            }
        }else{
            $code = 500;
            $types['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($types,$code,false,$content);
    }
}