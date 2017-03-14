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
        $group = null;
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,null,0);
        if(!empty($lists)){
            foreach($lists as $k => $list){
                $groups[$k] = substr($list['channel_id'],5);
            }
            db('Live')->where('l_channel','in',$groups)->update(array('l_status'=>3));
            $message = new Messages();
            foreach ($groups as $group ){
                $lives->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$group,0);
                $message->destroy_group(array($group));
                sleep(3);
            }
        }
    }
}