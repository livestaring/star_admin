<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2016/12/6
 * Time: 16:08
 */

namespace app\v001\controller;

class Users extends Controller
{
    //第三方注册
    public function regist_other()
    {
        if(input('post.')){
            $users_account = db('UsersAccount');
            $users_detail = db('UsersDetail');

            $account['u_openid'] = input('post.openid');

            if(input('post.source')){
                $account['u_source'] = input('post.source');
            }else{
                $account['u_source'] = 100;
            }

            $account_db = $users_account->where($account)->find();
            $ip = request()->ip(1,true);
            if($account_db){
                $users = $users_detail->where('id',$account_db['u_udid'])->find();
                $users_detail->where('id',$account_db['u_udid'])->update(array('u_lastip'=>$ip));
                $detail_id = $users['id'];
                $user['u_nickname'] = $users['u_nickname'];
                $user['u_avatar'] = $users['u_avatar'];
                $user['u_sex'] = $users['u_sex'];
                $user['u_balance'] = $users['u_balance'];
            }else{
                $detail['u_nickname'] = input('post.name');
                $detail['u_avatar'] = input('post.icon');
                $detail['u_sex'] = input('post.gender');
                $detail['u_country'] = input('post.country');
                $detail['u_province'] = input('post.province');
                $detail['u_city'] = input('post.city');
                $detail['u_region'] = input('post.region');
                $detail['u_createip'] = $ip;
                $detail['u_lastip'] = $ip;
                $detail_id = $users_detail->insertGetId($detail);
                $account['u_udid'] = $detail_id;
                $users_account->insert($account);
                $user['u_nickname'] = input('post.name');
                $user['u_avatar'] = input('post.icon');
                $user['u_sex'] = input('post.gender');
                $user['u_balance'] = '0';
            }
            $token = $this->token($detail_id,'sha1');
            $content = input('post.');
            $code = 200;

        }else{
            $code = 400;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->return_api($user,$code,$token,$content);

    }

    //手机号注册
    public function regist_phone()
    {
        $ip = request()->ip(1,true);

        $users_detail = db('UsersDetail');

        $detail['u_phone'] = input('post.phone');

        $detail_db = $users_detail->where($detail)->find();

        if($detail_db){
            $code = 400;
            $token = NULL;
            $user['message'] = '当前手机号已注册过';
            $content = input('param.');
        }else{
            $detail['u_password'] = $this->sp_password(input('post.password'));
            $detail['u_nickname'] = '新用户'.mb_substr(input('post.phone'),7,4);
            $detail['u_createip'] = $ip;
            $detail['u_lastip'] = $ip;
            $detail_id = $users_detail->insertGetId($detail);
            $token = $this->token($detail_id,'sha1');
            $code = 200;
            $content = input('post.');
        }
        $this->return_api($user,$code,$token,$content);
    }
    //登录
    public function login()
    {
        $ip = request()->ip(1,true);

        $users_detail = db('UsersDetail');

        $detail['u_phone'] = input('post.phone');
        $detail['u_password'] = $this->sp_password(input('post.password'));

        $detail_db = $users_detail->where($detail)->find();

        if($detail_db){
            $token = $this->token($detail_db['id'],'sha1');
            $users_detail->where('id',$detail_db['id'])->update(array('u_lastip'=>$ip));
            $code = 200;
            $content = input('post.');
        }else{
            $code = 400;
            $token = NULL;
            $user['message'] = '密码错误';
            $content = input('param.');
        }
        $this->return_api($user,$code,$token,$content);

    }
    //找回密码
    public function get_password()
    {
        $detail['u_phone'] = input('post.phone');

    }
    //token生成
    private function token($name = '__token__', $type = 'md5')
    {
        $token = request()->token($name, $type);
        return $token;
    }
}

/*
        dump(input('session.'));
$db = db('Config');
// 插入记录
$db->insert(['id' => 20, 'name' => 'thinkphp']);

// 更新记录
$db->where('id', 20)->update(['name' => "framework"]);

// 查询数据
$list = $db->where('id', 20)->select();
dump($list);

// 删除数据
$db->where('id', 20)->delete();
*/