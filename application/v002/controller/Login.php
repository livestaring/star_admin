<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use bamikeji\Sms;
use qmessage\Messages;
use think\Db;

class Login extends Controller
{
    /**
     * 第三方注册登录
     */
    public function registOther()
    {
        if(request()->isPost()){
            $usersAccount = Db::name('UsersAccount');
            $usersDetail = Db::name('UsersDetail');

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
                $usersDetail->where('id',$users['id'])->update(array('u_lastip'=>$ip));
                $usersDetail->where('id',$users['id'])->setInc('u_score');
                $detail_id = $users['id'];
                $user['udid'] = $detail_id;
                $user['u_nickname'] = $users['u_nickname'];
                $user['u_avatar'] = $users['u_avatar'];
                $user['u_sex'] = $users['u_sex'];
                $user['u_age'] = $users['u_age'];
                $user['u_province'] = $users['u_province'];
                $user['u_city'] = $users['u_city'];
                $user['u_region'] = $users['u_region'];
                $user['u_balance'] = $users['u_balance']/100;
                $user['u_type'] = $users['u_type'];
                $user['u_score'] = $users['u_score'];
                $user['level'] = ceil($users['u_score'] / LEVEL);
                if($users['u_type'] == 100){
                    $starList = Db::name('StarList')->field('s_name,s_image')->where('s_udid',$detail_id)->find();
                    $user['s_name'] = $starList['s_name'];
                    $user['s_image'] = $starList['s_image'];
                }
            }else{
                $detail['u_nickname'] = input('post.name');
                $detail['u_avatar'] = input('post.icon');
                $gender = input('post.gender') ? input('post.gender') : 0;
                $detail['u_sex'] = $gender;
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
                $user['u_score'] = '0';
                $user['level'] = '1';
                //此处后期需要封装
                $data['b_udid'] = $detail_id;
                $data['b_cid'] = 251;
                $data['b_type'] = 10;
                $data['b_number'] = 50;
                $depot = Db::name('Depot');
                $depot->insert($data);
            }
            $message = new Messages();
            $message->account_import(array((string)$detail_id,input('post.name'),input('post.icon')));
            $user['tim'] = $message->usrsig($detail_id);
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

    /**
     * 手机号注册
     */
    public function registPhone()
    {
        if(request()->isPost()){
            $phone = input('post.phone');
            $code = input('post.code');
            $codes = cache($phone.'-'.$code);
            $usersDetail = Db::name('UsersDetail');
            $detail['u_phone'] = $phone;
            $DetailDb = $usersDetail->where($detail)->find();
            if(!$DetailDb){
                if($codes){
                    if($codes == $code){
                        cache($phone.'-'.$code, NULL);
                        $ip = request()->ip(1,true);
                        $detail['u_password'] = $this->spPassword(input('post.password'));
                        $detail['u_nickname'] = '新用户'.mb_substr($phone,7,4);
                        $detail['u_createip'] = $ip;
                        $detail['u_lastip'] = $ip;
                        $detail_id = $usersDetail->insertGetId($detail);
                        $user['udid'] = $detail_id;
                        $user['u_nickname'] = $detail['u_nickname'];
                        $user['u_type'] = '0';
                        $user['u_score'] = '0';
                        $token = $detail_id;
                        $code = 200;
                        $content = input('post.');
                        $message = new Messages();
                        $message->account_import(array((string)$detail_id,$detail['u_nickname'],''));
                        $user['tim'] = $message->usrsig($detail_id);
                        //此处后期需要封装
                        $data['b_udid'] = $detail_id;
                        $data['b_cid'] = 251;
                        $data['b_type'] = 10;
                        $data['b_number'] = 50;
                        $depot = Db::name('Depot');
                        $depot->insert($data);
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

    /**
     * 手机号登录
     */
    public function signIn()
    {
        if(request()->isPost()){
            $usersDetail = Db::name('UsersDetail');
            $detail['u_phone'] = input('post.phone');
            $detail['u_password'] = $this->spPassword(input('post.password'));
            $detailDb = $usersDetail->where($detail)->find();
            if($detailDb){
                $ip = request()->ip(1,true);
                $token = $detailDb['id'];
                $usersDetail->where('id',$detailDb['id'])->update(array('u_lastip'=>$ip));
                $usersDetail->where('id',$detailDb['id'])->setInc('u_score');
                $user['udid'] = $detailDb['id'];
                $user['u_nickname'] = $detailDb['u_nickname'];
                $user['u_avatar'] = $detailDb['u_avatar'];
                $user['u_sex'] = $detailDb['u_sex'];
                $user['u_age'] = $detailDb['u_age'];
                $user['u_province'] = $detailDb['u_province'];
                $user['u_city'] = $detailDb['u_city'];
                $user['u_region'] = $detailDb['u_region'];
                $user['u_balance'] = $detailDb['u_balance']/100;
                $user['u_type'] = $detailDb['u_type'];
                $user['u_score'] = $detailDb['u_score'];
                $user['level'] = ceil($detailDb['u_score'] / LEVEL);

                if($detailDb['u_type'] == 100){
                    $starList = Db::name('StarList')->field('s_name,s_image')->where('s_udid',$detailDb['id'])->find();
                    $user['s_name'] = $starList['s_name'];
                    $user['s_image'] = $starList['s_image'];
                }
                $code = 200;
                $content = input('post.');
                $message = new Messages();
                $message->account_import(array((string)$user['udid'],$user['u_nickname'],$user['u_avatar']));
                $user['tim'] = $message->usrsig($user['udid']);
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

    /**
     * 获取验证码
     */
    public function getVerifyCode()
    {
        if(request()->isPost()){
            $phone = input('post.phone');
            $message['phonelist'] = $phone;
            $message['content'] = $this->verifyCode($message['phonelist']);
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
        }else{
            $code = 500;
            $token = NULL;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,$token,$content);
    }

    /**
     * 重设密码
     */
    public function setPassword()
    {
        if (request()->isPost()) {
            $phone = input('post.phone');
            $codes = session($phone);
            $usersDetail = Db::name('UsersDetail');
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
                $user['message'] = '当前手机号未注册过';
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

    /**
     * 退出登录
     */
    public function signOut()
    {
        if(request()->isPost()){
            $udId = input('post.udid');
            $token = input('post.token');
            if($this->authentication($udId,$token)) {
                $this->tokenDestroy($udId);
                $code = 200;
                $token = NULL;
                $user['message'] = '您的账户已退出';
                $content = input('post.');
            }else{
                return false;
            }
        }else{
            $code = 500;
            $user['message'] = '请求错误';
            $content = input('param.');
        }
        $this->returnApi($user,$code,false,$content);
    }
}