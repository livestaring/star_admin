<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-7-19
 * Time: 15:57
 */

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\Db;
use think\Validate;

class DynamicController extends AdminBaseController
{
    public function index()
    {
        $param    = $this->request->param();
        $c_content = isset($param['c_content']) ? $param['c_content'] : '';
        $where = null;
        if($c_content){ $where['c_content'] = ['like', "%$c_content%"];}else{ unset($param['c_content']);}
        $circle = Db::name('circle')
            ->field('c.id,sl.s_name,c.c_content,c.c_like,c.c_share,c.c_comment,c.c_status,c.c_createtime')
            ->alias('c')
            ->join('star_list sl','c.c_udid = sl.s_udid')
            ->where($where)
            ->order(["c.c_status" => "ASC","c.id" => "DESC"])
            ->paginate(20);
        $circle->appends($param);
        $page = $circle->render();
        $this->assign("c_content", $c_content);
        $this->assign("circle", $circle);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function info()
    {
        $param    = $this->request->param();
        $circle = DB::name('circle')
            ->field('c.id,sl.s_name,c.c_images,c.c_content,c.c_createtime')
            ->alias('c')
            ->join('star_list sl','c.c_udid = sl.s_udid')
            ->where(["c.id" => $param['id']])
            ->find();
        $comment = DB::name('comment')
            ->field('c1.id,c1.c_content,c1.c_createtime,c1.c_status,count(c2.c_parent) as c_comment,ud1.u_nickname as cnickname')
            ->alias('c1')
            ->join('comment c2','c1.id = c2.c_parent','LEFT')
            ->join('UsersDetail ud1','c1.c_udid = ud1.id')
            ->where(["c1.c_cid" => $param['id'],'c1.c_type'=>20,'c1.c_parent'=>0,'c1.c_parudid'=>0])
            ->order(["c1.c_status" => "ASC","c1.id" => "DESC"])
            ->group('c1.id')
            ->paginate(20);
        $comment->appends($param);
        $page = $comment->render();
        $this->assign("circle", $circle);
        $this->assign("comment", $comment);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function child()
    {
        $param    = $this->request->param();
        $comment = DB::name('comment')
            ->field('c.id,c.c_content,c.c_createtime,c.c_status,ud1.u_nickname as cnickname,ud2.u_nickname as pnickname')
            ->alias('c')
            ->join('UsersDetail ud1','c.c_udid = ud1.id')
            ->join('UsersDetail ud2','c.c_parudid = ud2.id')
            ->where(["c.c_cid" => $param['cid'],'c.c_type'=>20,'c.c_parent'=>$param['parent']])
            ->order(["c.c_status" => "ASC","c.id" => "DESC"])
            ->paginate(20);
        $comment->appends($param);
        $page = $comment->render();
        $this->assign("cid", $param['cid']);
        $this->assign("comment", $comment);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function enabled()
    {
        $id    = $this->request->param('id', 0, 'intval');
        $shout = DB::name('circle')->where(["id" => $id])->find();
        switch ($shout['c_status']){
            case 20:
                DB::name('circle')->where(["id" => $id])->setField('c_status', 30);
                $this->success('您已关闭此动态');
                break;
            case 30:
                DB::name('circle')->where(["id" => $id])->setField('c_status', 20);
                $this->success('您已开启此动态');
                break;
            default:
                DB::name('circle')->where(["id" => $id])->setField('c_status', 30);
                $this->error('未知的状态,已置为停用');
        }
    }

    public function disabled()
    {
        $id    = $this->request->param('id', 0, 'intval');
        $shout = DB::name('comment')->where(["id" => $id])->find();
        switch ($shout['c_status']){
            case 20:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 30);
                $this->success('您已屏蔽此评论');
                break;
            case 30:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 20);
                $this->success('您已显示此评论');
                break;
            default:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 30);
                $this->error('未知的状态,已置为屏蔽');
        }
    }
}