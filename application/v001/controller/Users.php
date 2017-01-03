<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2016/12/6
 * Time: 16:08
 */

namespace app\v001\controller;

use bamikeji\Sms;

class Users extends Controller
{
    //第三方注册
    public function regist_other()
    {
        if(request()->isPost()){
            $usersAccount = db('UsersAccount');
            $usersDetail = db('UsersDetail');

            $account['u_openid'] = input('post.openid');

            if(input('post.source')){
                $account['u_source'] = input('post.source');
            }else{
                $account['u_source'] = 100;
            }

            $accountDb = $usersAccount->where($account)->find();
            $ip = request()->ip(1,true);
            if($accountDb){
                $users = $usersDetail->where('id',$accountDb['u_udid'])->find();
                $usersDetail->where('id',$accountDb['u_udid'])->update(array('u_lastip'=>$ip));
                $detail_id = $users['id'];
                $user['udid'] = $detail_id;
                $user['u_nickname'] = $users['u_nickname'];
                $user['u_avatar'] = $users['u_avatar'];
                $user['u_sex'] = $users['u_sex'];
                $user['u_balance'] = $users['u_balance'];
                $user['u_type'] = $users['u_type'];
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
                $detail_id = $usersDetail->insertGetId($detail);
                $account['u_udid'] = $detail_id;
                $usersAccount->insert($account);
                $user['udid'] = $detail_id;
                $user['u_nickname'] = input('post.name');
                $user['u_avatar'] = input('post.icon');
                $user['u_sex'] = input('post.gender');
                $user['u_balance'] = '0';
                $user['u_type'] = '0';
            }
            $token = $detail_id;
            $content = input('post.');
            $code = 200;

        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);

    }

    //手机号注册
    public function regist_phone()
    {
        if(request()->isPost()){
            $phone = input('post.phone');
            $codes = session($phone);
            $usersDetail = db('UsersDetail');
            $detail['u_phone'] = $phone;
            $DetailDb = $usersDetail->where($detail)->find();
            if(!$DetailDb){
                if($codes){
                    if(!empty($codes[input('post.code')])){
                        session($phone,null);
                        $ip = request()->ip(1,true);
                        $detail['u_password'] = $this->spPassword(input('post.password'));
                        $detail['u_nickname'] = '新用户'.mb_substr($phone,7,4);
                        $detail['u_createip'] = $ip;
                        $detail['u_lastip'] = $ip;
                        $detail_id = $usersDetail->insertGetId($detail);
                        $user['udid'] = $detail_id;
                        $user['u_nickname'] = $detail['u_nickname'];
                        $user['u_type'] = '0';
                        $token = $detail_id;
                        $code = 200;
                        $content = input('post.');
                    }else{
                        $code = 400;
                        $token = NULL;
                        $user['message'] = '请检查验证码是否正确';
                        $content = input('post.');
                    }
                }else{
                    $code = 400;
                    $token = NULL;
                    $user['message'] = '请先获取验证码';
                    $content = input('post.');
                }
            }else{
                $code = 400;
                $token = NULL;
                $user['message'] = '当前手机号已注册过';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);

    }

    //登录
    public function login()
    {
        if(request()->isPost()){
            $usersDetail = db('UsersDetail');
            $detail['u_phone'] = input('post.phone');
            $detail['u_password'] = $this->spPassword(input('post.password'));
            $detailDb = $usersDetail->where($detail)->find();
            if($detailDb){
                $ip = request()->ip(1,true);
                $token = $detailDb['id'];
                $usersDetail->where('id',$detailDb['id'])->update(array('u_lastip'=>$ip));
                $user['udid'] = $detailDb['id'];
                $user['u_nickname'] = $detailDb['u_nickname'];
                $user['u_avatar'] = $detailDb['u_avatar'];
                $user['u_sex'] = $detailDb['u_sex'];
                $user['u_balance'] = $detailDb['u_balance'];
                $user['u_type'] = $detailDb['u_type'];
                $code = 200;
                $content = input('post.');
            }else{
                $code = 400;
                $token = NULL;
                $user['message'] = '密码错误';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);

    }

    //登录
    public function testLogin()
    {
        if(request()->isPost()){
            $usersDetail = db('UsersDetail');
            $detail['u_phone'] = input('post.phone');
            $detail['u_password'] = input('post.password');
            $detailDb = $usersDetail->where($detail)->find();
            if($detailDb){
                $ip = request()->ip(1,true);
                $token = $detailDb['id'];
                $usersDetail->where('id',$detailDb['id'])->update(array('u_lastip'=>$ip));
                $user['udid'] = $detailDb['id'];
                $user['u_nickname'] = $detailDb['u_nickname'];
                $user['u_avatar'] = $detailDb['u_avatar'];
                $user['u_sex'] = $detailDb['u_sex'];
                $user['u_balance'] = $detailDb['u_balance'];
                $user['u_type'] = $detailDb['u_type'];
                $code = 200;
                $content = input('post.');
            }else{
                $code = 400;
                $token = NULL;
                $user['message'] = '密码错误';
                $content = input('post.');
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);
    }

    //获取验证码
    public function get_verification_code()
    {
        if(request()->isPost()){
            $phone = input('post.phone');
            $codes = session($phone);
            if(count($codes) >= 5){
                $code = 400;
                $token = NULL;
                $user['message'] = '验证码获取过于频繁';
                $content = input('post.');
            }else{
                $message['phonelist'] = $phone;
                $message['content'] = $this->verificationCode($message['phonelist'],"getcode");
                $sms = new Sms();
                $send = $sms->bindipSend($message);
                if(!$send['code']){
                    $code = 200;
                    $token = NULL;
                    $user['message'] = '验证码已下发，请注意查收';
                    $content = input('post.');
                }else{
                    $code = 400;
                    $token = NULL;
                    $user['message'] = '验证码下发失败';
                    $content = input('post.');
                }
            }
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);
    }

    //找回密码
    public function get_password()
    {
        if (request()->isPost()) {
            $phone = input('post.phone');
            $codes = session($phone);
            $usersDetail = db('UsersDetail');
            $detail['u_phone'] = $phone;
            $detailDb = $usersDetail->where($detail)->find();

            if ($detailDb) {
                if ($codes) {
                    if (!empty($codes[input('post.code')])) {
                        session($phone, null);
                        $ip = request()->ip(1, true);
                        $detail['u_password'] = $this->spPassword(input('post.password'));
                        $detail['u_lastip'] = $ip;
                        $usersDetail->where('id', $detailDb['id'])->update($detail);
                        $code = 200;
                        $token = NULL;
                        $user['message'] = '密码重置成功';
                        $content = input('post.');
                    } else {
                        $code = 400;
                        $token = NULL;
                        $user['message'] = '请检查验证码是否正确';
                        $content = input('post.');
                    }
                } else {
                    $code = 400;
                    $token = NULL;
                    $user['message'] = '请先获取验证码';
                    $content = input('post.');
                }
            } else {
                $code = 400;
                $token = NULL;
                $user['message'] = '您所输入的手机号尚未注册';
                $content = input('post.');
            }
        } else {
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user, $code, $token, $content);
    }

}