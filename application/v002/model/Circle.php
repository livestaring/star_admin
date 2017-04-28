<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-4-25
 * Time: 9:53
 */

namespace app\v002\model;

use think\Db;

class Circle
{
    public function CircleList($page)
    {
        $circle = Db::name('Circle');
        $data['list'] = $circle->where('c_status',10)->page($page,20)->select();
        $num = $circle->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function CircleInfo($page)
    {
        $circle = Db::name('Circle');
        $data['list'] = $circle->page($page,20)->select();
        $num = $circle->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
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

    public function likeCircle($cid)
    {
        $circle = Db::name('Live');
        $circle->where('id',$cid)->setInc('l_like');
        $list = $circle->where('id',$cid)->find();
        return $list;
    }
}