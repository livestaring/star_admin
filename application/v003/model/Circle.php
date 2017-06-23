<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-25
 * Time: 9:53
 */

namespace app\v003\model;

use think\Db;

class Circle
{
    public function circleList($udId,$suid,$page)
    {
        $circle = Db::name('Circle');
        if($suid){
            $where['c_udid'] = $suid;
        }
        $where['c_status'] = 10;
        $data['list'] = $circle->field('c.id as cid,c.c_udid,c.c_content,ifnull(c.c_images, "") as c_images,c.c_like,c.c_share,c.c_comment,c.c_createtime,ifnull(s.s_status, 20) as booked,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('Subscribe s','c.id = s.s_follow AND s.s_udid = '.$udId.' AND s.s_type = 40','LEFT')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where($where)->page($page,20)->order('c.c_createtime desc')->select();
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
        $subscribeDb = $subscribe->where($where)->find();
        $status = 0;
        if($subscribeDb){
            $status = $subscribeDb['s_status'];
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
                $where['s_status'] = 10;
                $subscribe->insert($where);
                $usersDetail = Db::name('UsersDetail');
                $usersDetail->where('id',$udId)->setInc('u_score');
                $circle = Db::name('Circle');
                $circle->where('id',$cid)->setInc('c_like');
                break;
        }
        $circleDb = $circle->where('id',$cid)->find();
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

    public function comSend($udId,$description,$cid,$parent,$pudid,$type)
    {
        if(empty($description)){
            $msg['code'] = '400';
            $msg['message'] = '暂时不可发布Emoji表情';
        }else{
            $comment = Db::name('Comment');
            $where['c_cid'] = $cid;
            $where['c_udid'] = $udId;
            $where['c_parent'] = $parent;
            $where['c_parudid'] = $pudid;
            $where['c_content'] = $description;
            $where['c_status'] = 10;
            $where['c_type'] = $type;
            $id = $comment->insertGetId($where);
            $msg['comment'] = $comment->field('c.id as cid,c.c_cid,c.c_udid,ud.u_nickname,ud.u_avatar,c.c_content,c.c_createtime,c.c_parent,c.c_parudid')->alias('c')
                ->join('UsersDetail ud','c.c_udid = ud.id')
                ->where('c.id',$id)
                ->find();
            $msg['message'] = '发送成功';
            switch ($type)
            {
                case 20:
                    if(empty($parent) && empty($pudid)){
                        $circle = Db::name('Circle');
                        $circle->where('id',$cid)->setInc('c_comment');
                    }
                    break;
                case 50:
                    if(empty($parent) && empty($pudid)){
                        $live = Db::name('Live');
                        $live->where('id',$cid)->setInc('l_comment');
                    }
                    break;
            }
            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setInc('u_score',6);
            if($type == 10){
                $shoutList = Db::name('ShoutList');
                $shoutList->where('id',$cid)->setInc('s_comment');
            }
        }
        return $msg;
    }

    public function comList($cid,$type,$udId,$page)
    {
        if($type == 20){
            $circle = Db::name('Circle');
            $data = $circle->field('c.id as cid,c.c_udid,c.c_content,ifnull(c.c_images, "") as c_images,c.c_like,c.c_share,c.c_comment,c.c_createtime,ifnull(s.s_status, 20) as booked,ud.u_nickname,ud.u_avatar')->alias('c')
                ->join('Subscribe s','c.id = s.s_follow AND s.s_udid = '.$udId.' AND s.s_type = 40','LEFT')
                ->join('UsersDetail ud','c.c_udid = ud.id')
                ->where('c.id',$cid)->find();
        }
        $comment = Db::name('Comment');
        $where['c.c_cid'] = $cid;
        $where['c.c_parent'] = 0;
        $where['c.c_status'] = ['lt',30];
        $where['c.c_type'] = $type;
        $num = $comment->alias('c')->where($where)->count();
        $comment1=$comment->field('c.id as cid,c.c_udid,c.c_content,c.c_createtime,ud.u_nickname,ud.u_avatar')->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')->where($where)->order('c.id desc')->page($page,20)->select();
        if(!empty($comment1)){
            $parent = null;
            foreach ($comment1 as $k => $v){
                $parent[$k] = $v['cid'];
            }
            $where['c.c_parent'] = ['in',$parent];
            $comment2=$comment->field('c.id as cid,c.c_udid,ud1.u_nickname as cnickname,ud1.u_avatar as cavatar,c.c_content,c.c_createtime,c.c_parent,c.c_parudid,ud2.u_nickname as pnickname,ud2.u_avatar as pavatar')->alias('c')
                ->join('UsersDetail ud1','c.c_udid = ud1.id')->join('UsersDetail ud2','c.c_parudid = ud2.id')->order('c.id asc')->where($where)->select();
            foreach ($comment1 as $k1=>$v1){
                $data['list'][$k1] = $v1;
                if(!empty($comment2)) {
                    foreach ($comment2 as$k2 => $v2) {
                        if ($v1['cid'] == $v2['c_parent']) {
                            $data['list'][$k1]['children'][] = $v2;
                        }
                    }
                }else{
                    $data['list'][$k1]['children'] = [];
                }
            }
        }else{
            $data['list'] = [];
        }
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function myCom($udId,$page)
    {
        $comment = Db::name('Comment');
        $where['c.c_parudid'] = $udId;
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

    public function shareCircle($udId,$cid)
    {
        $circle = Db::name('Circle');
        $circle->where('id',$cid)->setInc('c_share');
        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udId)->setInc('u_score',10);
        return $msg['message'] = '分享成功';
    }
}