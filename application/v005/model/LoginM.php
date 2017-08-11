<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-6-26
 * Time: 15:42
 */

namespace app\v005\model;

use think\Db;
use bamikeji\Sms;
use qmessage\Messages;

class LoginM
{
    public function depot($udid)
    {
        $data['d_udid'] = $udid;
        $data['d_cid'] = 251;
        $data['d_type'] = 10;
        $data['d_number'] = 50;
        Db::name('depot')->insert($data);
    }

    public function insertDetail($date,$ip,$type=0)
    {
        if($type){
            $detail['u_nickname'] = $date['name'];
            $detail['u_avatar'] = $date['icon'] ? $date['icon'] : 'http://7xpl1z.com1.z0.glb.clouddn.com/livetx.png';
            $detail['u_sex'] = $date['gender'] ? $date['gender'] : 0;
            $detail['u_province'] = $date['province'];
            $detail['u_city'] = $date['city'];
            $detail['u_region'] = $date['region'];
        }else{
            $nickname = '新用户'.mb_substr($date['phone'],7,4);
            $model = new Model();
            $password = $model->spPassword($date['password']);
            $detail['u_phone'] = $date['phone'];
            $detail['u_password'] = $password;
            $detail['u_nickname'] = $nickname;
            $detail['u_avatar'] = 'http://7xpl1z.com1.z0.glb.clouddn.com/livetx.png';
            $detail['u_sex'] = 0;
            $detail['u_province'] = '';
            $detail['u_city'] = '';
            $detail['u_region'] = '';
        }
        $detail['u_balance'] = LEVEL;
        $detail['u_createip'] = $ip;
        $udid = Db::name('users_detail')->insertGetId($detail);
        $this->depot($udid);
        return $udid;
    }

    public function detail($udid)
    {
        $date = Db::name('users_detail')
                ->field('id as udid,u_nickname,u_avatar,u_sex,u_age,u_province,u_city,u_region,FORMAT(u_balance /100,2) as u_balance,u_type,u_score,u_score as level')
                ->where('id',$udid)->find();
        $date['level'] = floor($date['u_score'] / LEVEL);
        $message = new Messages();
        $message->account_import([(string)$date['udid'],$date['u_nickname'],$date['u_avatar']]);
        $date['tim'] = $message->usrsig($date['udid']);
        return $date;
    }

    public function registOther($date,$ip)
    {
        if($date['source']){
            $account['u_source'] = $date['source'];
        }else{
            $account['u_source'] = 100;
        }
        $account['u_openid'] = $date['openid'];
        $accountDb = Db::name('users_account')->where($account)->find();
        if($accountDb){
            $udid = $accountDb['u_udid'];
            Db::name('users_detail')->where('id',$udid)->inc('u_score')->update(['u_lastip'=>$ip]);
        }else{
            $udid = $this->insertDetail($date,$ip,1);
            $account['u_udid'] = $udid;
            Db::name('users_account')->insert($account);
        }
        $user = $this->detail($udid);
        return $user;
    }

    public function registPhone($date,$ip)
    {
        if(!Db::name('users_detail')->where('u_phone',$date['phone'])->find()){
            $udid = $this->insertDetail($date,$ip,0);
            $user = $this->detail($udid);
        }else{
            $user['udid'] = NULL;
            $user['code'] = 400;
            $user['message'] = '当前手机号已注册过';
        }
        return $user;
    }

    public function signIn($date,$ip)
    {
        $model = new Model();
        $detail['u_phone'] = $date['phone'];
        $detail['u_password'] = $model->spPassword($date['password']);
        $detailDb = Db::name('users_detail')->field('id as udid,u_type')->where($detail)->find();
        if($detailDb){
            $udid = $detailDb['udid'];
            Db::name('users_detail')->where('id',$udid)->inc('u_score')->update(['u_lastip'=>$ip]);
            $user = $this->detail($udid);
            if($detailDb['u_type'] == 100){
                $starList = Db::name('star_list')->field('s_name,s_image')->where('s_udid',$udid)->find();
                $star['s_name'] = $starList['s_name'];
                $star['s_image'] = $starList['s_image'];
                $user = array_merge($user,$star);
            }
        }else{
            $user['udid'] = NULL;
            $user['code'] = 400;
            $user['message'] = '账号或密码错误';
        }
        return $user;
    }

    public function getVerifyCode($date)
    {
        $model = new Model();
        $message['phonelist'] = $date['phone'];
        $message['content'] = $model->verifyCode($message['phonelist']);
        $sms = new Sms();
        $send = $sms->bindipSend($message);
        if(!$send['code']){
            $user['message'] = '验证码已下发，请注意查收';
        }else{
            $user['code'] = 400;
            $user['message'] = '验证码下发失败';
        }
        return $user;
    }

    public function setPassword($date,$ip)
    {
        $model = new Model();
        $detail['u_password'] = $model->spPassword(input('post.password'));
        $detail['u_lastip'] = $ip;
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('u_phone', $date['phone'])->update($detail);
        $user['message'] = '密码重置成功';
        return $user;
    }


    public function signOut($date)
    {
        $model = new Model();
        $model->tokenDestroy($date['udid']);
        $user['message'] = '您的账户已退出';
        return $user;
    }
}

