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
    public function index()
    {
        $channel = input('get.channel');
        $title = input('get.title');
        $content = input('get.content');
        $where['l_channel'] = $channel;
        $star = Db::name('Live')->field("l.l_viewing,ud.u_avatar,sl.s_udid,sl.s_name,sl.s_booked")->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where($where)->find();
        switch ($star['l_status']){
            case 1:
                $url = $this->getPlayUrl($channel);
                $code ='10';
                $data[0]['img'] ='http://misc.360buyimg.com/mtd/pc/index/home/images/logo.v2.png';
                $data[0]['url'] = 'https://www.jd.com/';
                $data[0]['title'] = 'A';
                $data[1]['img'] ='https://img.alicdn.com/tfs/TB1MaLKRXXXXXaWXFXXXXXXXXXX-480-260.png';
                $data[1]['url'] = 'https://www.tmall.com/';
                $data[1]['title'] = 'B';
                $data[2]['img'] ='http://image2.suning.cn/uimg/cms/img/149260278208811058.png';
                $data[2]['url'] = 'https://www.suning.com/';
                $data[2]['title'] ='C';
                $data[3]['img'] ='__TMPL__public/assets/img/cabrida_img.jpg';
                $data[3]['url'] = 'http://test.shop.livestaring.com/html/';
                $data[3]['title'] = 'D';
                $this->assign("mall", $data);
                break;
            case 9:
                $star['msg'] ='观看回放';
                $code ='20';
                $url = $this->getVideoInfo($star['l_video']);
                break;
            default:
                $star['msg'] ='直播已结束。';
                $code ='30';
                $url ='http://test.livestaring.com';
        }

        $this->assign("title", $title);
        $this->assign("content", $content);
        $this->assign("star", $star);
        $this->assign("code", $code);
        $this->assign("url", $url);
        return $this->fetch();
    }

    public function getPlayUrl($streamId,$bizId = 5853)
    {
        $livecode = $bizId.'_'.$streamId; //直播码
        $url = array(
            'rtmp://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode,
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.flv',
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.m3u8'
        );
        return $url;
    }

    public function checkAuth ()
    {
        $date = [
            'SecretId' => 'AKIDtgYUGtVaisvoaU8CVt6tWzIfGl5TMuyr',
            'Timestamp' => strtotime(date('Y-m-d H:i'))+300,
            'Nonce' => rand(1000,9999),
            'Region' => 'bj',
            'SignatureMethod' => 'HmacSHA256',
        ];
        return $date;
    }

    /**
     * 获取视频信息V2
     * @param string $fileId 希望获取的视频的ID
     * @return string $json 返回结果
     */
    public function getVideoInfo($fileId)
    {
        $data = array(
            'Action' => 'GetVideoInfo',
            'fileId' =>$fileId,
        );
        $data =array_merge($this->checkAuth(),$data);
        ksort($data);
        $str = 'POSTvod.api.qcloud.com/v2/index.php?'.http_build_query($data);
        $signature = base64_encode(hash_hmac('sha256', $str, 'uegcT9f09JNGyX0ITTJzUoMWXcYL0Ubg', true));
        $data2 = array(
            'Signature' => $signature,
        );
        $data =array_merge($data,$data2);
        $result = $this->httpPost('https://vod.api.qcloud.com/v2/index.php?', $data);
        if ($result) {
            $json = json_decode($result, true);
            if ($json['code']) {
                return $json['message'];
            }
            return $json['transcodeInfo'];
        }
        return false;
    }
}