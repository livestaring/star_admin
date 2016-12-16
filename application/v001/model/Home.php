<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 16/12/15
 * Time: 20:46
 */

namespace app\v001\model;


class Home
{
    public function starType(){
        $config = db('Config');
        $where['c_type'] = 3;
        $where['c_enabled'] = 1;
        $config_db = $config->field('c_name,c_value,c_sort')->where($where)->select();
        return $config_db;
    }

    public function starList($date,$udid){
        $starlist = db('StarList');
        $where['s_type'] = $date;
        $starlist_db = $starlist->field('s_udid,s_name')->where($where)->select();
        return $starlist_db;
    }

    public function attention($udid,$follow){
        $attention = db('Attention');
        $where['a_udid'] = $udid;
        $where['a_udid'] = $follow;
        if($attention->where($where)->find()){
            $attention_db['message'] = '您已关注过此用户';
        }else{
            $where['a_status'] = 1;
            $attention->insertGetId($where);
            $attention_db['message'] = '关注成功';
        }
        return $attention_db;
    }

    public function unsubscribe($udid,$follow){
        $attention = db('Attention');
        $where['a_udid'] = $udid;
        $where['a_udid'] = $follow;

        if($attention->where($where)->find()){
            $attention_db['message'] = '您已尚未关注此用户';
        }else{
            $attention->where($where)->update(array('a_status'=>0));
            $attention_db['message'] = '您已取消关注';
        }
        return $attention_db;
    }
}