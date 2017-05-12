<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 桃花潭水深千尺，淹死产品行不行
 */

namespace app\v002\model;

use think\Db;

class Message
{

    public function unread($udId)
    {
        $message = Db::name('Message');
        $where['m_status'] = 10;
        $where['m_receive'] = $udId;
        $data['num'] = $message->where($where)->count();
        return $data;
    }

    public function msgList($udId,$type,$page,$status,$follow=0)
    {
        $where['m.m_receive'] = $udId;
        $where['m.m_type'] = $type;
        if($status){
            $where['m.m_status'] = $status;
        }
        if($follow){
            $where['m.m_udid'] = $follow;
        }
        $message = Db::name('Message');
        $data['list'] = $message->field('m.id as m_id,ud.u_nickname,ud.u_avatar,m.m_createtime,m.m_title,m.m_status,m.m_type')->alias('m')
            ->join('UsersDetail ud','m.m_udid = ud.id')->where($where)->order('m.id desc')->page($page,20)->select();
        $num = $message->alias('m')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }


    public function leaveList($receive,$page)
    {
        $where['m.m_receive'] = $receive;
        $where['m.m_type'] = 60;
        $message = Db::name('Message');
        $data['list'] = $message->field('m.id as m_id,ud.u_nickname,ud.u_avatar,m.m_createtime,m.m_description')->alias('m')
            ->join('UsersDetail ud','m.m_udid = ud.id')->where($where)->order('m.id desc')->page($page,20)->select();
        $num = $message->alias('m')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function myCom($udId,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_parudid'] = $udId;
        $where['c.c_status'] = 10;
        $where['c.c_type'] = 20;
        $data['list'] = $comment->field('c.id as cid,c.c_udid,c.c_content,c.c_createtime,ud.u_nickname,ud.u_score,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where($where)->page($page,20)->select();
        $num = $comment->alias('c')->where($where)->count();
        if($num){
            $com = null;
            foreach ($data['list'] as$k=>$v ){
                $com[$k] = $v['cid'];
            }
            if($com){
                $comment->where('id','in',$com)->update(array('c_status'=>20));
            }
        }
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function msgInfo($udId,$mid)
    {
        $message = Db::name('Message');
        $where['id'] = $mid;
        $where['m_receive'] = $udId;
        $message->where($where)->update(array('m_status'=>20));
        $messageDb = $message->field('m_title,m_description,m_createtime,m_type')->where($where)->find();
        return $messageDb;
    }

    public function msgSend($udId,$receive,$description,$type)
    {
        $message = Db::name('Message');
        switch($type){
            case 20:
                $title = '用户私信';
                break;
            case 60:
                $title = '粉丝留言';
                break;
            default:
                $msg['message'] = '消息类型不正确。';
                return $msg;
        }
        $where['m_udid'] = $udId;
        $where['m_receive'] = $receive;
        $where['m_title'] = $title;
        $where['m_description'] = $description;
        $where['m_type'] = $type;
        $where['m_status'] = 10;
        if(!$message->where($where)->find()){
            $message->insert($where);
            $msg['message'] = '消息已送达。';
        }else{
            $msg['message'] = '请勿重复发送消息。';
            $msg['code'] = 400;
        }
        return $msg;
    }

    public function haveRead($udId,$type)
    {
        $message = Db::name('Message');
        $where['m_receive'] = $udId;
        $where['m_status'] = 10;
        $where['m_type'] = $type;
        $message->where($where)->update(array('m_status'=>20));
        $msg['message'] = '已全部标记为已读';
        return $msg;
    }

    public function msgSends($udId,$receives = [],$type)
    {
        switch ($type) {
            /**
             * 关注消息
             */
            case 10:
                $usersDetail = Db::name('UsersDetail');
                $usersDetailDb = $usersDetail->where('id',$udId)->find();
                $title = '关注通知';
                $description = '用户 '.$usersDetailDb['u_nickname'].' 刚刚关注了您!';
                break;
            /**
             * 用户私信（预留）
             */
            case 20:
                $title = '用户私信';
                $description = '外部完成';
                break;
            /**
             * 实物中奖消息
             */
            case 30:
                $starList = Db::name('StarList');
                $starDb = $starList->where('s_udid',$udId)->find();
                $title = '获奖通知';
                $description = '恭喜您观看直播时候获得由 '.$starDb['s_name'].' 送出的奖品一份。';
                break;
            /**
             * 红包中奖消息
             */
            case 40:
                $starList = Db::name('StarList');
                $starDb = $starList->where('s_udid',$udId)->find();
                $title = '获奖通知';
                $description = '恭喜您观看直播时候获得由 '.$starDb['s_name'].' 送出的红包一个。';
                $data = null;
				foreach($receives as $k=>$user){
					$money = $user['money'];
					$data[$user['udid']] =$money*100;
				}
				$ids = implode(',', array_keys($data));
				$sql1 = 'UPDATE ls_users_detail SET u_balance = CASE id ';
				$sql2 = '';
				foreach ($data as $id => $ordinal) {
					$sql2 =$sql2. sprintf("WHEN %d THEN u_balance+%d ",$id,$ordinal);
				}
				$sql3 = "END WHERE id IN ($ids)";
				$sql = $sql1.$sql2.$sql3;
                Db::execute($sql);
                break;
            /**
             * 预播消息
             */
            case 50:
                $usersDetail = Db::name('UsersDetail');
                $usersDetailDb = $usersDetail->where('id',$udId)->find();
                $title = '订阅通知';
                $description = '用户 '.$usersDetailDb['u_nickname'].' 刚刚订阅了您发布的预播!';
                break;
            /**
             * 用户留言
             */
            case 60:
                $title = '用户留言';
                $description = '外部完成';
                break;
            /**
             * 动态点赞
             */
            case 70:
                $usersDetail = Db::name('UsersDetail');
                $usersDetailDb = $usersDetail->where('id',$udId)->find();
                $title = '回复通知';
                $description = '用户 '.$usersDetailDb['u_nickname'].' 刚刚攒了您发布的动态信息!';
                break;
            /**
             * 动态回复
             */
            case 80:
                $usersDetail = Db::name('UsersDetail');
                $usersDetailDb = $usersDetail->where('id',$udId)->find();
                $title = '回复通知';
                $description = '用户 '.$usersDetailDb['u_nickname'].' 刚刚回复了您发布的动态信息!';
                break;
            /**
             * 其他
             */
            default:
                $title = '未知标题';
                $description = '未知内容';
        }
        $message = Db::name('Message');
        $where = null;
        foreach($receives as $k=>$receive){
            $where[$k]['m_udid'] = $udId;
            $where[$k]['m_receive'] = $receive['udid'];
            $where[$k]['m_title'] = $title;
            $where[$k]['m_description'] = $description;
            $where[$k]['m_status'] = 10;
            $where[$k]['m_type'] = $type;
        }
        $message->insertAll($where);
    }
}