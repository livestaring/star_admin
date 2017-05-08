<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Callbak;
use think\Log;

class Callbacks extends Controller
{

    public function createRoom()
    {
        $call = new Callbak();
        $call->createRoom(input('post.'));
    }

    public function closeRoom()
    {
        $call = new Callbak();
        $call->closeRoom(input('post.'));
    }

    public function liveList()
    {
        $call = new Callbak();
        $call->liveList();
    }

    public function videoList()
    {
        $call = new Callbak();
        $call->videoList(input('post.'));

    }

    public function video()
    {
        $call = new Callbak();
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
        $call = new Callbak();
        $call->aliPay(input('post.'));
    }

    public function wxPay()
    {
        $call = new Callbak();
        $call->wxPay(input('post.'));
    }

}