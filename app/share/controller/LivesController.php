<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-4-21
 * Time: 14:15
 */

namespace app\share\controller;

use cmf\controller\HomeBaseController;
use think\Db;

class LivesController extends HomeBaseController
{
    const BIZID = '5853';

    public function index()
    {
        $channel = input('get.channel');
        $title = input('get.title');
        $content = input('get.content');
        $where['l_channel'] = $channel;
        $where['l_status'] = 1;
        $star = Db::name('Live')->field("l.l_viewing,ud.u_avatar,sl.s_udid,sl.s_name,sl.s_booked")->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where($where)->find();
        if(empty($star)){
            $star['msg'] ='直播已结束。';
        }

        $data[0]['img'] ='http://misc.360buyimg.com/mtd/pc/index/home/images/logo.v2.png';
        $data[0]['url'] = 'https://www.jd.com/';
        $data[0]['title'] = '京东';
        $data[1]['img'] ='https://img.alicdn.com/tfs/TB1MaLKRXXXXXaWXFXXXXXXXXXX-480-260.png';
        $data[1]['url'] = 'https://www.tmall.com/';
        $data[1]['title'] = '天猫';
        $data[2]['img'] ='http://image2.suning.cn/uimg/cms/img/149260278208811058.png';
        $data[2]['url'] = 'https://www.suning.com/';
        $data[2]['title'] ='苏宁';
        $data[3]['img'] ='__TMPL__public/assets/img/cabrida_img.jpg';
        $data[3]['url'] = 'http://test.shop.livestaring.com/html/';
        $data[3]['title'] = 'cabrida';
        $this->assign("mall", $data);
        $url = $this->getPlayUrl($channel);
        $this->assign("url", $url);
        $this->assign("title", $title);
        $this->assign("content", $content);
        $this->assign("star", $star);

        return $this->fetch();
    }

    public function getPlayUrl($streamId,$bizId = self::BIZID)
    {
        $livecode = $bizId.'_'.$streamId; //直播码
        $url = array(
            'rtmp://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode,
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.flv',
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.m3u8'
        );
        return $url;
    }
}