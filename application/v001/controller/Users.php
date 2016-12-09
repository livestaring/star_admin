<?php

namespace app\v001\controller;

class Users
{

    public function regist()
    {
        $ip = request()->ip(1,true);

        $users_account = db('UsersAccount');
        $users_detail = db('UsersDetail');

        $account['u_openid'] = input('post.openid');

        if(input('post.source')){
            $account['u_source'] = input('post.source');
        }else{
            $account['u_source'] = 100;
        }

        $account_db = $users_account->where($account)->find();

        if($account_db){
            $detail_db = $users_detail->where('id',$account_db['u_udid'])->find();
            $users_account->where($account)->update(array('u_lastip'=>$ip));
        }else{
            $detail['u_nickname'] = input('post.name');
            $detail['u_avatar'] = input('post.icon');
            $detail['u_sex'] = input('post.gender');
            $detail['u_country'] = input('post.country');
            $detail['u_province'] = input('post.province');
            $detail['u_city'] = input('post.city');
            $detail['u_region'] = input('post.region');
            $detail_id = $users_detail->insertGetId($detail);
            $account['u_udid'] = $detail_id;
            $account['u_createip'] = $ip;
            $account['u_lastip'] = $ip;
            $users_account->insert($account);
        }

        $token = $this->token($account_db['u_openid'],'sha1');
        $users_status[0]['token'] = $token;
        $users_status[0]['status'] = 1;
        $users_status[0]['user']['u_nickname'] = input('post.name');
        $users_status[0]['user']['u_avatar'] = input('post.icon');
        $users_status[0]['user']['u_sex'] = input('post.gender');
        return json_encode($users_status);

    }

    public function login()
    {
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

    }

    function token($name = '__token__', $type = 'md5')
    {
        $token = request()->token($name, $type);
//        session();
        return $token;
    }
}
