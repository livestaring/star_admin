<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/1/16
 * Time: 18:15
 */

namespace app\v001\model;


class Message
{
    public function message($udId)
    {
        $message = db('message');
        $messageDb = $message->field('m.id as mid,ud.u_nickname,ud.u_avatar,m.m_createtime,m.m_name,m.m_status,m.m_type')->alias('m')
                            ->join('UsersDetail ud','m.m_udid = ud.id')->where('o_receive',$udId)->select();
        return $messageDb;
    }

    public function info($udId,$mid)
    {
        $message = db('message');
        $where['id'] = $mid;
        $where['m_receive'] = $udId;
        $message->where($where)->update(array('m_status'=>20));
        $messageDb = $message->field('m_name,m_description,m_createtime,m_type')->where($where)->find();
        return $messageDb;
    }
}