<?php
/**
 *      _______ _     _       _     _____ __  __ ______
 *     |__   __| |   (_)     | |   / ____|  \/  |  ____|
 *        | |  | |__  _ _ __ | | _| |    | \  / | |__
 *        | |  | '_ \| | '_ \| |/ / |    | |\/| |  __|
 *        | |  | | | | | | | |   <| |____| |  | | |
 *        |_|  |_| |_|_|_| |_|_|\_\\_____|_|  |_|_|
 */

namespace Portal\Controller;
use Common\Controller\HomebaseController; 

class HomesController extends HomebaseController {

	public function liveList()
    {
        $date['udid'] = session('user.udid');
        $date['token'] = session('token');
        $postList = $this->httpPost(HTTP_WEB.'Homes/liveList',$date);
        if($postList['code'] == 200){
            $this->assign('lives', $postList['data']['list']);
            $this->display(":liveList");
        }else{
            $msg = $postList['data']['message'];
            $this->error($msg,U('Login/index'));
        }

    }

    public function leaveRoom()
    {
        $date['udid'] = session('user.udid');
        $date['token'] = session('token');
        $date['channel'] = I('get.channel');
        $date['price'] = I('get.price');
        $payment = HTTP_WEB.'Homes/payment';
        $postRoom = $this->httpPost($payment,$date);
        if($postRoom['code'] == 200){
            $msg = $postRoom['data']['message'];
            $this->success($msg,U('Homes/live',array('channel'=>I('get.channel'),'group'=>I('get.group'))));
        }else{
            $msg = $postRoom['data']['message'];
            $this->error($msg,U('Login/index'));
        }
    }
    public function live()
    {
        $userSig = session('user.tim');
        $date['udid'] = session('user.udid');
        $date['token'] = session('token');
        $date['channel'] = I('get.channel');
        $date['group'] = I('get.group');
        $date['status'] = 1;
        $editRoom = HTTP_WEB.'Homes/editRoom';
        $postRoom = $this->httpPost($editRoom,$date);
        $channel = I('get.channel');
        $this->assign('lists', PLAY_UEL.$channel);
        $this->assign('group', $postRoom['content']['group']);
        $this->assign('userSig',$userSig);
        $this->assign('user',session('user'));
        $this->display(":live");
    }
}


