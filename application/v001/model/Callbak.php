<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-3-14
 * Time: 14:38
 */

namespace app\v001\model;

use qlive\Lives;
use qmessage\Messages;

class Callbak
{
    public function liveList()
    {
        $lives = new Lives();
        $where = $group = null;
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,null,0);
        if(!empty($lists)){
            foreach($lists as $k => $list){
                $where[$k]['l_channel'] = $list['channel_id'];
                $group[$k] = substr($list['channel_id'],5);
            }
            $message = new Messages();
            db('Live')->where($where)->update(array('l_status'=>3));
            $message->destroy_group($group);
        }
    }
}