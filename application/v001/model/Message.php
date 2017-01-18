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

    public function unread($udId)
    {
        $message = db('Message');
        $where['m_status'] = 10;
        $where['m_receive'] = $udId;
        $messageDb['num'] = $message->where($where)->count();
        return $messageDb;
    }

    public function msgMy($udId)
    {
        $message = db('Message');
        $messageDb = $message->field('m.id as mid,ud.u_nickname,ud.u_avatar,m.m_createtime,m.m_title,m.m_status,m.m_type')->alias('m')
                            ->join('UsersDetail ud','m.m_udid = ud.id')->where('m_receive',$udId)->order('m.id desc')->select();
        return $messageDb;
    }

    public function msgInfo($udId,$mid)
    {
        $message = db('Message');
        $where['id'] = $mid;
        $where['m_receive'] = $udId;
        $message->where($where)->update(array('m_status'=>20));
        $messageDb = $message->field('m_title,m_description,m_createtime,m_type')->where($where)->find();
        return $messageDb;
    }

    public function msgSend($udId,$receive,$title,$description,$status,$type)
    {
        $message = db('Message');
        $where['m_udid'] = $udId;
        $where['m_receive'] = $receive;
        $where['m_title'] = $title;
        $where['m_description'] = $description;
        $where['m_type'] = $type;
        $where['m_status'] = $status;
        if(!$message->where($where)->find()){
            $message->insert($where);
            $msg['message'] = '消息已送达。';
        }else{
            $msg['message'] = '请勿重复发送消息。';
            $msg['code'] = 400;
        }
        return $msg;



    }
}