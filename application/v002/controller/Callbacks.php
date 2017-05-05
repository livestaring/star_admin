<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\controller;

use app\v002\model\Callbak;

class Callbacks extends Controller
{
    public function liveLists()
    {
        $call = new Callbak();
        $call->liveList();
    }

    public function aliPay()
    {
        $call = new Callbak();
        $data = $call->aliPay(input('post.'));
        dump($data);
    }

    public function wxPay()
    {
        $call = new Callbak();
        $data = $call->wxPay(input('post.'));
        dump($data);
    }
}