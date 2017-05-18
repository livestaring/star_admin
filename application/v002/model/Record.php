<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-5-2
 * Time: 16:16
 */

namespace app\v002\model;

use think\Db;

class Record
{

    public function buy($udId,$page)
    {
        $order = Db::name('Order');
        $data['list'] = $order->field('o.id as o_id,o_number,c_name,o_money,o_type,o_status,o_createtime,o_lasttime,o_description')->alias('o')
            ->join('Config c','o.o_cid = c.id')
            ->where('o.o_udid',$udId)->page($page,20)->order('o.id desc')->select();
        $num = $order->where('o_udid',$udId)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function watch($udId,$page)
    {
        $payment = Db::name('Payment');
        $data['list'] = $payment->field('p_price,p.p_receive,p.p_createtime,sl.s_name,sl.s_image')->alias('p')
            ->join('starList sl','p.p_receive = sl.s_udid')
            ->where('p.p_udid',$udId)->page($page,20)->order('p.p_createtime desc')->select();
        $num = $payment->where('p_udid',$udId)->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }

    public function sendList($udId,$type,$page){
        $issue = Db::name('Issue');
        $where['i.i_udid'] = $udId;
        $where['i.i_type'] = $type;
        switch ($type){
            case 10:
                $data['list'] = $issue->field('sum(i.i_number * i.i_amount)/100 as int money ,i.i_channel,i.i_createtime,l.l_image')->alias('i')
                    ->join('Live l','i.i_channel = l.l_channel')
                    ->where($where)->page($page,20)->group('i_channel')->order('i.id desc')->select();
                break;
            case 20:
                $data['list'] = $issue->field('gl.g_name,i.i_amount,i.i_channel,i.i_createtime,l.l_image')->alias('i')
                    ->join('GiftList gl','i.i_amount = gl.id')
                    ->join('Live l','i.i_channel = l.l_channel')
                    ->where($where)->page($page,20)->order('i.id desc')->select();
                break;
            default:
                $data['list'] = null;
        }
        $num = $issue->where($where)->alias('i')->count();
        $data['num'] = $num;
        $data['page'] = $page;
        return $data;
    }


    public function prizes($udId,$page)
    {
        $where['o_receive'] = $udId;
        $where['o_type'] = 20;
        $obtain = Db::name('Obtain');
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_money,o.o_type,o.o_createtime,gl.g_name,gl.g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->join('GiftList gl','o.o_money = gl.id')
            ->where($where)->page($page,20)
            ->order('o.o_createtime desc')->select();

        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        return $data;
    }

    public function packs($udId,$page)
    {
        $where['o_receive'] = $udId;
        $where['o_type'] = 10;
        $obtain = Db::name('Obtain');
        $data['list'] = $obtain->field('ud.u_nickname,ud.u_avatar,o.o_money,o.o_type,o.o_createtime,o.o_createtime as g_name,o.o_createtime as g_sponsor')->alias('o')
            ->join('UsersDetail ud','o.o_udid = ud.id')
            ->where($where)->page($page,20)
            ->order('o.o_createtime desc')->select();
        $data['num'] = $obtain->where($where)->count();
        $data['page'] = $page;
        $money = $obtain->where($where)->sum('o_money');
        if(!$money){
            $money = 0;
        }
        $data['obtain'] = $money;
        return $data;
    }

    public function obtain($udId,$page)
    {
        $prizes = $this->prizes($udId,$page);
        $packs = $this->packs($udId,$page);
        $list = array_merge($prizes['list'], $packs['list']);
        $model = new Model();
        $data['list'] = $model->listOrder($list,'o_createtime','desc');
        $data['num'] = count($data['list']);
        $data['page'] = $page;
        return $data;
    }
}