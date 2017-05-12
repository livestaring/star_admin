<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-25
 * Time: 9:53
 */

namespace app\v002\model;

use think\Db;

class Circle
{
    public function circleList($suid,$page)
    {
        $circle = Db::name('Circle');
        if($suid){
            $where['c_udid'] = $suid;
        }
        $where['c_status'] = 10;
        $data['list'] = $circle->field('c.id as cid,c_udid,c_content,c_images,c_like,c_share,c_comment,c_createtime,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where($where)->page($page,20)->select();
        $num = $circle->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function likeCircle($udId,$cid)
    {
        $subscribe = Db::name('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $cid;
        $where['s_type'] = 40;
        $Subscribe = $subscribe->where($where)->find();
        $status = 0;
        if($Subscribe){
            $status = $Subscribe['s_status'];
        }
        switch ($status){
            case 10:
                $msg['message'] = '您已取消点赞';
                $msg['status'] = '20';
                $subscribe->where($where)->setField('s_status', 20);
                $circle = Db::name('Circle');
                $circle->where('id',$cid)->setDec('c_like');
                break;
            case 20:
                $msg['message'] = '点赞成功';
                $msg['status'] = '10';
                $subscribe->where($where)->setField('s_status', 10);
                $circle = Db::name('Circle');
                $circle->where('id',$cid)->setInc('c_like');
                break;
            default:
                $msg['message'] = '点赞成功';
                $msg['status'] = '10';
                $where['s_status'] = 40;
                $subscribe->insert($where);
                $circle = Db::name('Circle');
                $circle->where('id',$cid)->setInc('c_like');
                $usersDetail = Db::name('UsersDetail');
                $usersDetail->where('id',$udId)->setInc('u_score');
                break;
        }
        $circleDb = $circle->where('id',$cid)->find();
        if($status != 10){
            $message = new Message();
            $receives[]['udid'] =$circleDb['c_udid'];
            $message->msgSends($udId,$receives,70);
        }
        $msg['cid'] = $circleDb['id'];
        $msg['number'] = $circleDb['c_like'];
        return $msg;

    }

    public function dynamic($udId,$description,$path,$file)
    {
        $circle = Db::name('Circle');

        $where['c_udid'] = $udId;
        $where['c_content'] = $description;
        $where['c_status'] = 10;
        if($path && $file){
            $path = json_decode($path,true);
            $file = json_decode($file,true);
            $filePath = null;
            if(count($path) && count($file)){
                $model = new Model();
                foreach ($path as $k => $v){
                    $filePath[$k] = $model->moveImg($v,$file[$k],3);
                }
                $where['c_images'] = implode(',',$filePath);
            }
        }
        $circle->insert($where);
        $msg['message'] = '动态已发送。';
        return $msg;
    }

    public function comSend($udId,$description,$cid,$parent,$pudid)
    {
        $comment = Db::name('Comment');

        $where['c_cid'] = $cid;
        $where['c_udid'] = $udId;
        $where['c_parent'] = $parent;
        $where['c_parudid'] = $pudid;
        $where['c_content'] = $description;
        $where['c_status'] = 10;
        $where['c_type'] = 20;

        if(!$comment->where($where)->find()){
            $comment->insert($where);
            $msg['message'] = '评论已发送。';
            $circle = Db::name('Circle');
            $circleDb = $circle->where('id',$cid)->setInc('c_comment');
                $message = new Message();
                $receives[]['udid'] =$circleDb['c_udid'];
                $message->msgSends($udId,$receives,80);
            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setInc('u_score',6);
        }else{
            $msg['message'] = '请勿重复发送消息。';
            $msg['code'] = 400;
        }
        return $msg;
    }

    public function comList($cid,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_cid'] = $cid;
        $where['c.c_status'] = 10;
        $where['c.c_parent'] = 0;
        $where['c.c_type'] = 20;
        $num = $comment->alias('c')->where($where)->count();
        $comment1=$comment->field('c.id as cid,c.c_udid,c.c_content,c.c_createtime,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')->where($where)->page($page,20)->select();
        $parent = null;
        foreach ($comment1 as $k => $v){
            $parent[$k] = $v['cid'];
        }
        $where['c.c_parent'] = ['in',$parent];
        $comment2=$comment->field('c.id as cid,c.c_udid,ud.u_nickname as cnickname,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud.u_nickname as pnickname')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')->where($where)->select();
        if(!empty($comment1)){
            foreach ($comment1 as $k1=>$v1){
                $data['list'][$k1] = $v1;
                if(!empty($comment2)) {
                    foreach ($comment2 as$k2 => $v2) {
                        if ($v1['cid'] == $v2['c_parent']) {
                            $data['list'][$k1]['children'][] = $v2;
                        }
                    }
                }else{
                    $data['list'][$k1]['children'] = 0;
                }
            }
        }
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function myCom($cid,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_cid'] = $cid;
        $where['c.c_status'] = 10;
        $where['c.c_type'] = 20;
        $data['list'] = $comment->field('c.id as cid,c.c_udid,c.c_content,c.c_createtime,ud.u_nickname,ud.u_score,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where($where)->page($page,20)->select();
        $num = $comment->alias('c')->where($where)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function shareCircle($udId,$cid)
    {
        $circle = Db::name('Circle');
        $circle->where('id',$cid)->setInc('c_share');
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udId)->setInc('u_score',10);
        return $msg['msg'] = '分享成功';

    }
}