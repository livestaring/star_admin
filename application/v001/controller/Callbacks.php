<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-3-14
 * Time: 14:38
 */

namespace app\v001\controller;

use app\v001\model\Callbak;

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
}