<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v002\model;

use qlive\Lives;
use qmessage\Messages;
use alipay\AopClient;
use qvideo\Videos;
use think\Db;

class Callbak
{
    /**
     * @param array $array 创建直播室群组
     */
    public function createRoom($array)
    {
        $message = new Messages();
        $message->create_group(array('AVChatRoom',(string)$array['channel'],(string)$array['udId']));
        $starList = Db::name('StarList');
        $class = $starList->where('s_udid',$array['udId'])->find();
        $video = new Videos();
        if(!$class['s_class']){
            $classid = $video->createClass($array['udId']);
            $starList->where('s_udid',$array['udId'])->update(['s_class'=>$classid]);
        }
    }

    /**
     * @param array $array 解散直播室群组/查询录制文件
     */
    public function closeRoom($array)
    {
        $liveSet = new Lives();
        $liveSet->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$array['channel'],0);//关闭推流

        $message = new Messages();
        $message->destroy_group(array($array['group']));//解散群组

        $video = new Videos();
        $plays = $video->describeVodPlayInfo((string)$array['channel']);//依照视频名称前缀获取视频信息
        if(is_array($plays)) {
            $TaskId = $video->concatVideo($plays, $array['group']);//视频拼接
        }else{
            $TaskId = '依照视频名称获取的视频信息不是数组。无法进行视频拼接';
        }
        if(!empty($TaskId)){
            $live = Db::name('Live');
            $where['l_udid'] = $array['udid'];
            $where['l_channel'] = $array['channel'];
            $upData['l_task'] = $TaskId;
            $upData['l_status'] = 5;
            $live->where($where)->update($upData);
        }

    }

    /**
     * 拼接回掉
     */
    public function splice($data)
    {
        if(empty($data['status'])){
            $live = Db::name('Live');
            $where['l_task'] = $data['vodTaskId'];
            $where['l_status'] = 5;
            $liveDb = $live->where($where)->find();
            $video = new Videos();
            $fileId = $data['fileInfo'][0]['fileId'];
            $TaskId = $video->convertVodFile($fileId);//视频转码
            if($data['vodTaskId'] == $liveDb['l_task'])
            {
                $where['id'] = $liveDb['id'];
                $upData['l_status'] = 7;
                $upData['l_task'] = $TaskId;
                $live->where($where)->update($upData);
            }
            $plays = $video->describeVodPlayInfo((string)$liveDb['l_channel']);//依照视频名称前缀获取视频信息
            if(is_array($plays)) {
                foreach ($plays as $k => $v) {
                    $video->deleteVodFile($v['fileId']);//删除视频
                }
            }
        }
    }

    /**
     * 转码回掉
     */
    public function change($data)
    {
        $live = Db::name('Live');
        $where['l_status'] = 7;
        $where['l_task'] = $data['vodTaskId'];
        $liveDb = $live->where($where)->find();
        if($data['vodTaskId'] == $liveDb['l_task'])
        {
            $where['id'] = $liveDb['id'];
            $upData['l_status'] = 9;
            $upData['l_image'] = $data['coverUrl'];
            $upData['l_video'] = $data['fileId'];
            $live->where($where)->update($upData);
        }
        $video = new Videos();
        $starList = Db::name('StarList');
        $starListDb = $starList->where('s_udid',$liveDb['l_udid'])->find();
        $video->modifyVodInfo($data['fileId'],$starListDb['s_class']);//修改视频属性
    }

    /**
     * 检查关闭断流的直播室
     */
    public function liveList()
    {
        $lives = new Lives();
        $lists = $lives->channelList(strtotime(date('Y-m-d H:i'))+300,null,0);
        if(!empty($lists)){
            foreach($lists as $k => $list){
                $groups[$k] = substr($list['channel_id'],5);
            }
            Db::name('Live')->where('l_channel','in',$groups)->update(array('l_status'=>3));
            $message = new Messages();
            foreach ($groups as $group ){
                $lives->channelSetStatus(strtotime(date('Y-m-d H:i'))+300,$group,0);
                $message->destroy_group(array($group));
                $video = new Videos();
                $plays = $video->describeVodPlayInfo((string)$group);//依照视频名称前缀获取视频信息
                if(is_array($plays)) {
                    foreach ($plays as $k => $v) {
                        $video->deleteVodFile($v['fileId']);//删除视频
                    }
                }
                sleep(3);
            }
        }
    }


    public function aliPay($content)
    {
        $aop = new AopClient;
        $aop->alipayrsaPublicKey = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAr5Rl1mZEmdUbuQaGRX8NuVq25u7SvqNjWX21FKVjSHMyJyM3PVqkqAalzq8TlXj7BgEVmrnH4qdCVkyQfOB7fZCPSXDSWFp+94PAzlQhEKvd6MmW94f/t3c2/xid7KPwLpMfeUodD9YBJkqlPJ3NYr6M13+95r929UOupBh9a5TIFD3nXUBOh0Z1ZHB7hkvqqtM5ZffCyqYBT59s2MjBIngY1lRf9+BMl5+zyoZaTgo0Hqph7UsyELN7l6sYg7GWB88C8Yru0w3OHNbF+uT7PDKfPPYbMX4GYciIcx/h65kAc+nIhDzFXhhXUp1TTsabka9oxZCVY3fuwaej2/v7CwIDAQAB';
        $flag = $aop->rsaCheckV1($content, NULL, "RSA2");
        $order = Db::name('Order');
        $where['o_description'] = json_encode($flag);
        $where['o_content'] = json_encode($content);
        $order->insert(json_encode($flag));
        return $flag;
    }

    public function wxPay($content)
    {
        return 0;

    }

}