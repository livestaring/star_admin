<?php
// +----------------------------------------------------------------------
// | ThinkCMF [ WE CAN DO IT MORE SIMPLE ]
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2017 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 小夏 < 449134904@qq.com>
// +----------------------------------------------------------------------
namespace app\v003\validate;

use think\Validate;

class LoginV extends Validate
{
    protected $rule = [
        'openid' => 'require|alphaDash',
        'source' => 'require|number',
        'name' => 'require|chsDash',
        'icon' => 'url',
        'gender' => 'number|length:1',
        'province' => 'chsAlpha',
        'city' => 'chsAlpha',
        'region' => 'chsAlpha',

        'phone' => 'require|number|length:11',
        'password' => 'require|alphaDash|min:6|max:16',
        'code' => 'require|number|length:4',

        'udid' => 'require|number',
        'token' => 'require|alphaNum',
    ];

    protected $message = [
        'openid.require' => 'OPENID不能为空',
        'openid.alphaDash' => 'OPENID只能是字母、数字和下划线_及破折号-',
        'source.require' => '来源不能为空',
        'source.number' => '来源必须为数字',
        'name.require' => '用户昵称不能为空',
        'name.chsDash' => '用户昵称只能是汉字、字母、数字和下划线_及破折号-',
        'icon.url' => '用户头像不是有效的url',
        'gender.number' => '用户性别只能是数字',
        'gender.length' => '用户性别长度必须为1位',
        'province.chs' => '省份只能是汉字、字母',
        'city.chs' => '城市只能是汉字、字母',
        'region.chs' => '地区只能是汉字、字母',

        'phone.require' => '手机号不能为空',
        'phone.number' => '手机号必须是数字',
        'phone.length' => '手机号长度必须为11位',
        'password.require' => '密码不能为空',
        'password.alphaDash' => '密码只能是字母、数字和下划线_及破折号-',
        'password.min' => '密码长度需大于等于6个字符',
        'password.max' => '密码长度需小于等于16个字符',
        'code.require' => '短信验证码不能为空',
        'code.number' => '短信验证码必须为数字',
        'code.length' => '短信验长度必须为4位',

        'udid.require' => 'udid不能为空',
        'udid.number' => 'udid必须为数字',
        'token.require' => 'token不能为空',
        'token.alphaNum' => 'token只能是字母和数字',
    ];

    protected $scene = [
        'other'  => ['openid','source','name','icon','gender','province','city','region'],
        'phone'  => ['code','phone','password'],
        'signIn'  => ['phone','password'],
        'verifyCode'  => ['phone'],
        'setPassword'  => ['phone','code'],
        'signOut'  => ['udid','token'],
    ];
}