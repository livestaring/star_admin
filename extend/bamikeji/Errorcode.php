<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/14
 * Time: 12:28
 */

namespace bamikeji;


class Errorcode
{
    public static $errCode=[
                '0' => '提交成功',
                '-1' => 'uid为空',
                '-2' => 'content为空',
                '-3' => 'passwd为空',
                '-4' => 'phonelist为空',
                '-5' => '提交过快',
                '-6' => '内容过长',
                '-7' => '号码列表过长',
                '-8' => '用户Id或密码错误',
                '-9' => '请绑定IP（绑定IP接口适用）',
                '-10' => '密码错误，请核实',
                '-11' => '余额不足',
                '-12' => '未定义错误类型-12',
                '-13' => '未定义错误类型-13',
                '-14' => '未定义错误类型-14',
                '-15' => '未定义错误类型-15',
                '-16' => '短信签名不正确或未签名',
                '-17' => '手机号码错误',
                '-18' => '未定义错误类型-18',
                '-19' => '未定义错误类型-19',
            ];
    public static function getErrText($err) {
        if (isset(self::$errCode[$err])) {
            return self::$errCode[$err];
        }else {
            return false;
        }
    }
}