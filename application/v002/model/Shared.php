<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-5-10
 * Time: 14:16
 */

namespace app\v002\model;

use think\Db;

class Shared
{
    public function resume($udId){
        $starList = Db::name('StarList');
        $data = $starList->field('sl.s_name,ud.u_nickname,ud.u_province,ud.u_city,ud.u_region,sl.s_language,sl.s_agency,sl.s_musictype,sl.s_debut,sl.s_works,sl.s_record')
            ->alias('sl')
            ->join('UsersDetail ud','sl.s_udid = ud.id')
            ->where('s_udid',$udId)
            ->find();
        return $data;
    }

}