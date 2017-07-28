<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-7-21
 * Time: 11:20
 */

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\Db;

class LeaveController extends AdminBaseController
{
    public function index()
    {
        $param    = $this->request->param();
        $c_content = isset($param['c_content']) ? $param['c_content'] : '';
        $where['c1.c_type'] = 30;
        $where['c1.c_parent'] = 0;
        $where['c1.c_parudid'] = 0;
        if($c_content){ $where['c1.c_content'] = ['like', "%$c_content%"];}else{ unset($param['c_content']);}
        $comment = DB::name('comment')
            ->field('c1.id,c1.c_cid,c1.c_content,c1.c_createtime,c1.c_status,count(c2.c_parent) as c_comment,sl.s_name,ud.u_nickname')
            ->alias('c1')
            ->join('comment c2','c1.id = c2.c_parent','LEFT')
            ->join('star_list sl','c1.c_cid = sl.s_udid')
            ->join('UsersDetail ud','c1.c_udid = ud.id')
            ->where($where)
            ->order(['c1.c_status' => 'ASC','c1.id' => 'DESC'])
            ->group('c1.id')
            ->paginate(20);
        $comment->appends($param);
        $page = $comment->render();
        $this->assign("c_content", $c_content);
        $this->assign("comment", $comment);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function shout()
    {
        $param    = $this->request->param();
        $c_content = isset($param['c_content']) ? $param['c_content'] : '';
        $where['c1.c_type'] = 10;
        $where['c1.c_parent'] = 0;
        $where['c1.c_parudid'] = 0;
        if($c_content){ $where['c1.c_content'] = ['like', "%$c_content%"];}else{ unset($param['c_content']);}
        $comment = DB::name('comment')
            ->field('c1.id,c1.c_cid,c1.c_content,c1.c_createtime,c1.c_status,count(c2.c_parent) as c_comment,sl.s_name,ud.u_nickname')
            ->alias('c1')
            ->join('comment c2','c1.id = c2.c_parent','LEFT')
            ->join('shout_list sl','c1.c_cid = sl.id')
            ->join('UsersDetail ud','c1.c_udid = ud.id')
            ->where($where)
            ->order(['c1.c_status' => 'ASC','c1.id' => 'DESC'])
            ->group('c1.id')
            ->paginate(20);
        $comment->appends($param);
        $page = $comment->render();
        $this->assign("c_content", $c_content);
        $this->assign("comment", $comment);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function info()
    {
        $param    = $this->request->param();
        $parent = DB::name('comment')
            ->field('ud.u_nickname,c.c_content,c.c_createtime')
            ->alias('c')
            ->join('UsersDetail ud','c.c_udid = ud.id')
            ->where(["c.id" => $param['parent']])
            ->find();
        $comment = DB::name('comment')
            ->field('c.id,c.c_content,c.c_createtime,c.c_status,ud1.u_nickname as cnickname,ud2.u_nickname as pnickname')
            ->alias('c')
            ->join('UsersDetail ud1','c.c_udid = ud1.id')
            ->join('UsersDetail ud2','c.c_parudid = ud2.id')
            ->where(["c.c_cid" => $param['cid'],'c.c_type'=>30,'c.c_parent'=>$param['parent']])
            ->order(['c.c_status' => 'ASC','c.id' => 'DESC'])
            ->paginate(20);
        $comment->appends($param);
        $page = $comment->render();
        $this->assign("parent", $parent);
        $this->assign("comment", $comment);
        $this->assign("page", $page);
        return $this->fetch();
    }

    public function disabled()
    {
        $id    = $this->request->param('id', 0, 'intval');
        $shout = DB::name('comment')->where(["id" => $id])->find();
        switch ($shout['c_status']){
            case 20:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 30);
                $this->success('您已屏蔽此留言');
                break;
            case 30:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 20);
                $this->success('您已显示此留言');
                break;
            default:
                DB::name('comment')->where(["id" => $id])->setField('c_status', 30);
                $this->error('未知的状态,已置为屏蔽');
        }
    }
}