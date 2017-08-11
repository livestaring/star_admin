<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-8-7
 * Time: 13:13
 */

namespace app\v005\model;

use qlive\Lives;
use think\Db;

class Flow
{
    public function flowList()
    {
        $where['c_parent'] = 300;
        $where['c_type'] = 10;
        $where['c_enabled'] = 1;
        $msg['list'] = Db::name('Config')->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
        return $msg;
    }

    public function balance()
    {
        $live = new Lives();
    }
}