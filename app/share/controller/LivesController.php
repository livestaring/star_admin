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
        $where['l_channel'] = $channel;
        $star = Db::name('Live')->field("l.l_image,l.l_video,l.l_viewing,l.l_status,ud.u_avatar,sl.s_udid,sl.s_name,sl.s_booked")->alias('l')
            ->join('UsersDetail ud','l.l_udid = ud.id')
            ->join('StarList sl','l.l_udid = sl.s_udid')
            ->where($where)->find();
        switch ($star['l_status']){
            case 1:
                $code = '10';
                $url = $this->getPlayUrl($channel);
                $mall = Db::name('Advertising')
                    ->field('a_title,a_url,a_image')
                    ->where(['a_digital'=>VERSION_LIVESTAR,'a_type'=>20,'a_udid'=>$star['s_udid'],'a_status'=>$code])
                    ->order('a_sort asc,id desc')
                    ->select();
                $this->assign("mall", $mall);
                break;
            case 9:
                $code ='20';
                $url = $this->getVideoInfo($star['l_video']);
                break;
            default:
                $code = '30';
                $star['msg'] ='直播已结束。';
                $url = 'http://test.livestaring.com';
        }

        $this->assign("star", $star);
        $this->assign("code", $code);
        $this->assign("url", $url);
        $this->assign("title", input('get.title'));
        $this->assign("content", input('get.content'));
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


    /**
     * 获取视频信息V2
     * @param string $fileId 希望获取的视频的ID
     * @return string $json 返回结果
     */
    public function getVideoInfo($fileId)
    {
        $data = array(
            'SecretId' => 'AKIDtgYUGtVaisvoaU8CVt6tWzIfGl5TMuyr',
            'Timestamp' => strtotime(date('Y-m-d H:i'))+300,
            'Nonce' => rand(1000,9999),
            'Region' => 'bj',
            'SignatureMethod' => 'HmacSHA256',
            'Action' => 'GetVideoInfo',
            'fileId' =>$fileId,
        );
        ksort($data);
        $str = 'POSTvod.api.qcloud.com/v2/index.php?'.http_build_query($data);
        $signature = base64_encode(hash_hmac('sha256', $str, 'uegcT9f09JNGyX0ITTJzUoMWXcYL0Ubg', true));
        $data2 = array(
            'Signature' => $signature,
        );
        $data =array_merge($data,$data2);
        $result = $this->hPost('https://vod.api.qcloud.com/v2/index.php?', $data);
        if ($result) {
            $json = json_decode($result, true);
            if ($json['code']) {
                return $json['message'];
            }
            return $json['transcodeInfo'];
        }
        return false;
    }

    public function hPost($url,$param,$post_file=false)
    {
        $oCurl = curl_init();
        if(stripos($url,"https://")!==FALSE){
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($oCurl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($oCurl, CURLOPT_SSLVERSION, 1);
        }
        if (is_string($param) || $post_file) {
            $strPOST = $param;
        } else {
            $aPOST = array();
            foreach($param as $key=>$val){
                $aPOST[] = $key."=".urlencode($val);
            }
            $strPOST =  join("&", $aPOST);
        }
        curl_setopt($oCurl, CURLOPT_URL, $url);
        curl_setopt($oCurl, CURLOPT_RETURNTRANSFER, 1 );
        curl_setopt($oCurl, CURLOPT_POST,true);
        curl_setopt($oCurl, CURLOPT_POSTFIELDS,$strPOST);
        $sContent = curl_exec($oCurl);
        $aStatus = curl_getinfo($oCurl);
        curl_close($oCurl);
        if(intval($aStatus["http_code"])==200){
            return $sContent;
        }else{
            return $sContent;
        }
    }
}