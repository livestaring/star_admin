<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v005\controller;

use app\v005\model\Callback;
use think\Log;

class Callbacks extends Controller
{

    //定时任务
    public function liveList()
    {
        $call = new Callback();
        $call->liveList();
    }

    //定时任务
    public function liveStat()
    {
        $call = new Callback();
        $call->liveStat();
    }

    //直播回调
    public function editRoom()
    {
        $call = new Callback();
        $data = input('post.');
        if($data['event_type'] == 1){
            $call->createRoom($data);
        }
        if($data['event_type'] == 0){
            $call->closeRoom($data);
        }
        echo '{ "code":0 }';
    }

    //IM回调
    public function closeGroup()
    {
        $call = new Callback();
        $call->closeGroup(input('post.'));
    }

    //点播回调
    public function video()
    {
        $call = new Callback();
        $data = input('post.');
        if($data['eventType'] == 'ConcatComplete'){
            $call->splice($data['data']);
        }
        if($data['eventType'] == 'TranscodeComplete'){
            $call->change($data['data']);
        }
    }

    public function aliPay()
    {
        $call = new Callback();
        $call->aliPay(input('post.'));
        $data['Callbacks/aliPay'] = input('post.');
        Log::record(json($data));
    }

    public function wxPay()
    {
        $call = new Callback();
        $call->wxPay(input('post.'));
        $data['Callbacks/wxPay'] = input('post.');
        Log::record(json($data));
    }

}