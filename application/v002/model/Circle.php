<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-25
 * Time: 9:53
 */

namespace app\v002\model;


class Circle
{
    public function movingList()
    {
        return null;
    }

    public function release($udId,$description,$path,$file)
    {
        if($path && $file){
            $model = new Model();
            $image = $liveList->field('s_image')->where('s_udid',$udId)->find();
            $imgUrl = parse_url($image['s_image']);
            $hostUrl = parse_url(HTTP_WEB);
            if($imgUrl['host'] == $hostUrl['host']){
                $model->deleteImg($imgUrl['path']);
            }
            $model->moveImg($path,$file,1);
            $data['s_image'] = HTTP_WEB.DS.$path.$file;
        }
    }
}