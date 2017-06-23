<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 桃花潭水深千尺，淹死产品行不行
 */

namespace app\v003\model;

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

    public function msgList($udId,$type,$page,$status)
    {
        $where['m.m_receive'] = $udId;
        $where['m.m_type'] = $type;
        if($status){
            $where['m.m_status'] = $status;
        }
        $message = Db::name('Message');
        $data['list'] = $message->field('m.id as m_id,ud.u_nickname,ud.u_avatar,m.m_createtime,m.m_title,m.m_status,m.m_type')->alias('m')
            ->join('UsersDetail ud','m.m_receive = ud.id')->where($where)->order('m.id desc')->page($page,20)->select();
        $num = $message->alias('m')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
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

    public function infoContent($udId,$type,$status,$page,$star)
    {
        $comment = Db::name('Comment');
        if($star){
            $where['c.c_cid'] = $udId;
            $where['c.c_parent'] = 0;
            $where['c.c_parudid'] = 0;
        }else{
            $where['c.c_parudid'] = $udId;
        }
        if($status){
            $where['c.c_status'] = $status;
        }
//        $where['c.c_udid'] = ['neq',$udId];
        $where['c.c_type'] = $type;
        $data['list']=$comment->field('c.id as cid,c.c_cid,c.c_parent,c.c_udid,c.c_content,c.c_status,c.c_createtime,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')->where($where)
            ->order('c.id desc')->page($page,20)->select();
        $num = $comment->alias('c')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function leaveContent($udId,$cid,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_udid'] = ['neq',$udId];
        $comment->where('id',$cid)->update(array('c_status'=>20));
        unset($where['c.c_udid']);
        $data=$comment->field('c.id as cid,c.c_cid,c.c_udid,c.c_content,c.c_createtime,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')->where('c.id',$cid)->find();
        $where['c.c_parent'] = $cid;
        $where['c.c_type'] = 30;
        $data['list']=$comment->field('c.c_cid,c.c_udid,ud1.u_nickname as cnickname,ud1.u_avatar as cavatar,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud2.u_nickname as pnickname,ud2.u_avatar as pavatar')->alias('c')
            ->join('UsersDetail ud1','c.c_udid = ud1.id')->join('UsersDetail ud2','c.c_parudid = ud2.id')
            ->where($where)->page($page,20)->order('c.id desc')->select();
        $comment->alias('c')->where($where)->update(array('c_status'=>20));
        $num = $comment->alias('c')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function privateList($udId,$status,$page,$star)
    {
        $comment = Db::name('Comment');
        $where['c.c_type'] = 40;
        if($status){
            $where['c.c_status'] = $status;
        }
        if($star){
            $where['c.c_cid'] = $udId;
            $data['list']=$comment->field('c.c_cid,c.c_udid,c.c_status,ud1.u_nickname as cnickname,ud1.u_avatar as cavatar,ud1.u_type as ctype,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud2.u_nickname as pnickname,ud2.u_avatar as pavatar,ud2.u_type as ptype')->alias('c')
                ->join('UsersDetail ud1','c.c_udid = ud1.id')->join('UsersDetail ud2','c.c_parudid = ud2.id')
                ->where($where)->group('c.c_parent')->page($page,20)->order('c.id desc')->select();
        }else{
            $where['c.c_parent'] = $udId;
            $data['list']=$comment->field('c.c_cid,c.c_udid,c.c_status,ud1.u_nickname as cnickname,ud1.u_avatar as cavatar,ud1.u_type as ctype,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud2.u_nickname as pnickname,ud2.u_avatar as pavatar,ud2.u_type as ptype')->alias('c')
                ->join('UsersDetail ud1','c.c_udid = ud1.id')->join('UsersDetail ud2','c.c_parudid = ud2.id')
                ->where($where)->group('c.c_cid')->page($page,20)->order('c.id desc')->select();
        }
        $num = count($data['list']);
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function privateContent($suid,$udId,$page,$star)
    {
        $comment = Db::name('Comment');
        if($star){
            $where['c.c_cid'] = $udId;
            $where['c.c_parent'] = $suid;
        }else{
            $where['c.c_cid'] = $suid;
            $where['c.c_parent'] = $udId;
        }
        $where['c.c_type'] = 40;
        $where['c.c_udid'] = ['neq',$udId];
        $comment->alias('c')->where($where)->update(array('c_status'=>20));
        unset($where['c.c_udid']);
        $data['list']=$comment->field('c.c_udid,ud1.u_nickname as cnickname,ud1.u_avatar as cavatar,ud1.u_type as ctype,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud2.u_nickname as pnickname,ud2.u_avatar as pavatar,ud2.u_type as ctype')->alias('c')
            ->join('UsersDetail ud1','c.c_udid = ud1.id')->join('UsersDetail ud2','c.c_parudid = ud2.id')
            ->where($where)->page($page,20)->select();
        $num = $comment->alias('c')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function commentContent($udId,$parent,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_parent'] = $parent;
        $where['c.c_type'] = 20;
        $where['c.c_udid'] = ['neq',$udId];
        $comment->alias('c')->where($where)->update(array('c_status'=>20));
        unset($where['c.c_udid']);
        $data = $comment->field('c.c_cid,ci.c_content,ifnull(ci.c_images, "") as c_images,sl.s_udid,sl.s_name')->alias('c')
            ->join('Circle ci','ci.id = c.c_cid')
            ->join('StarList sl','sl.s_udid = ci.c_udid')
            ->where($where)->find();
        $main = $comment->field('c.id as cid,c.c_udid,ud.u_nickname,ud.u_avatar,c.c_content,c.c_createtime')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where('c.id',$parent)->find();
        $data['cid'] = $main['cid'];
        $data['u_udid'] = $main['c_udid'];
        $data['u_nickname'] = $main['u_nickname'];
        $data['u_avatar'] = $main['u_avatar'];
        $data['comment'] = $main['c_content'];
        $data['createtime'] = $main['c_createtime'];
        $data['list']=$comment->field('c.c_parent,c.c_content,c.c_createtime,c.c_udid,ud1.u_nickname AS cnickname,c.c_parudid,ud2.u_nickname AS pnickname')->alias('c')
            ->join('UsersDetail ud1','c.c_udid = ud1.id')
            ->join('UsersDetail ud2','c.c_parudid = ud2.id')
            ->where($where)->page($page,20)->order('c.id desc')->select();
        $where['c.c_udid'] = ['neq',$udId];
        $comment->alias('c')->where($where)->update(array('c_status'=>20));
        $num = $comment->alias('c')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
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
             * 预播消息
             */
            case 10:
                $liveList = Db::name('LiveList');
                $llid = $receives[0]['llid'];
                $liveListDb = $liveList->where('id',$llid)->find();
                $title = '预播通知';
                $description = $liveListDb['l_date'].' '.$liveListDb['l_startime'].'有直播，记得开播哦';
                break;
            /**
             * 红包中奖消息
             */
            case 20:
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
             * 实物中奖消息
             */
            case 30:
                $starList = Db::name('StarList');
                $starDb = $starList->where('s_udid',$udId)->find();
                $title = '获奖通知';
                $description = '恭喜您观看直播时候获得由 '.$starDb['s_name'].' 送出的奖品一份。';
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