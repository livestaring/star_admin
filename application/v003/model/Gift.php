<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 * Content: 人有悲欢离合，Bug有阴晴圆缺
 */

namespace app\v003\model;

use think\Db;

class Gift
{
    public function giftList($udId,$type)
    {
        switch ($type){
            /**
             *可以开发不同等级的用户奖品不同。根据用户表的用户类型判断
             */
            case 0:
                $config = Db::name('Config');
                $where['c_parent'] = 100;
                $where['c_type'] = 10;
                $where['c_enabled'] = array('gt',0);
                $msg['list'] = $config->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
                break;
            case 10:
                $config = Db::name('Config');
                $where['c_parent'] = 100;
                $where['c_type'] = 10;
                $where['c_enabled'] = array('gt',0);
                $msg['list'] = $config->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
                break;
            case 20:
                $config = Db::name('Config');
                $where['c_parent'] = 100;
                $where['c_type'] = 11;
                $where['c_enabled'] = array('gt',0);
                $msg['list'] = $config->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
                break;
            case 30:
                $config = Db::name('Config');
                $where['c_parent'] = 100;
                $where['c_type'] = 12;
                $where['c_enabled'] = array('gt',0);
                $msg['list'] = $config->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
                break;
            case 40:
                $config = Db::name('Config');
                $where['c_parent'] = 100;
                $where['c_type'] = 13;
                $where['c_enabled'] = array('gt',0);
                $msg['list'] = $config->field('id as cid,c_name,c_value')->where($where)->order('c_sort asc')->select();
                break;
            case 100:
                $giftStar = Db::name('GiftStar');
                $msg['list'] = $giftStar->field('gs.id as gid,gl.g_name,gl.g_sponsor,(gs.g_amount - gs.g_use) as g_amount')->alias('gs')
                    ->join('GiftList gl','gs.g_glid = gl.id')
                    ->where("g_udid = $udId AND gs.g_amount > gs.g_use")
                    ->limit('0,4')->select();
                if(empty($msg['list'])){
                    $msg['list'] = [];
                }
                break;
            case 250:
                $config = Db::name('Config');
                $where['c_parent'] = 250;
                $where['c_enabled'] = 1;
                $msg['list'] = $config->field('id as cid,c_name,c_value,c_sort')->where($where)->order('c_sort asc')->select();
                break;
            default:
                $msg['list'] = [];
                $msg['message'] = '没有符合的礼品类型';
        }
        return $msg;
    }

    public function starSend($channel,$gid,$amount,$udId)
    {
        $giftStar = Db::name('GiftStar');
        $where['id'] = $gid;
        $where['g_udid'] = $udId;
        $giftStarDb = $giftStar->where($where)->find();
        if($giftStarDb['g_amount'] - $giftStarDb['g_use'] - $amount < 0){
            $msg['message'] = '您所剩的礼品数量不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount,$udId);
            if(!empty($users)){
                $data['i_udid'] = $udId;
                $data['i_number'] = $amount;
                $data['i_amount'] = $giftStarDb['g_glid'];
                $data['i_gsid'] = $gid;
                $data['i_channel'] = $channel;
                $data['i_type'] = 20;
                $issue = Db::name('Issue')->insertGetId($data);

                $list = $detail = null;
                foreach ($users['user'] as $k=>$user){
                    $list[$k]['o_iid'] = $issue;
                    $list[$k]['o_udid'] = $udId;
                    $list[$k]['o_receive'] = $user['p_udid'];
                    $list[$k]['o_channel'] = $channel;
                    $list[$k]['o_money'] = $giftStarDb['g_glid'];
                    $list[$k]['o_type'] = 20;
                    $uID[$k]['udid'] = $user['p_udid'];
                    $detail[$k] = $user['p_udid'];
                }
                Db::name('Obtain')->insertAll($list);
                $message = new Message();
                $message->msgSends($udId,$uID,30);
                $giftList = Db::name('GiftList');
                $giftListDb = $giftList->where('id',$giftStarDb['g_glid'])->find();
                if($users['num'] < $amount){
                    $amount = $users['num'];
                    $msg['message'] = '房间内共'.$amount.'个用户，已全部获得礼物';
                }else{
                    $msg['message'] = '已送出'.$amount.'个'.$giftListDb['g_name'];
                }
                $giftStar = Db::name('GiftStar');
                $giftStar->where('id',$gid)->setInc('g_use',$amount);
                $this->giftPut($udId,$giftStarDb['g_glid'],$issue,$channel,$users['user'],$amount);
                $usersDetail = Db::name('UsersDetail');
                $msg['list'] = $usersDetail->field('id as uid,u_nickname')->where('id','in',$detail)->select();
            }else{
                $msg['message'] = '当前房间内没有用户';
                $msg['code'] = 400;
            }

        }
        $msg['gift'] = $this->giftList($udId,100);
        return $msg;
    }

    public function giftPut($udId,$glid,$issue,$channel,$users,$amount){
        $where['g_udid'] = $udId;
        $where['g_glid'] = $glid;
        $where['g_status'] = 20;
        $giftCard = Db::name('GiftCard');
        $giftCardDb = $giftCard->where($where)->limit($amount)->select();
        $data = null;
        foreach ($giftCardDb as $k =>$v){
            $data['id'] = $v['id'];
            $data['g_iid'] = $issue;
            $data['g_receive'] = $users[$k]['p_udid'];
            $data['g_channel'] = $channel;
            $data['g_status'] = 30;
            $giftCard->update($data);
        }
    }

    public function userSend($channel,$cid,$udId,$receive)
    {
        $where['d_udid'] = $udId;
        $where['d_type'] = 20;
        $where['d_channel'] = $channel;
        $where['d_number'] = ['gt',0];
        $depotDb =  Db::name('Depot')->where($where)->sum('d_number');

        $live = Db::name('Live')->where('l_channel',$channel)->find();
        $configDb = Db::name('Config')->where('id',$cid)->find();
        $starList = Db::name('StarList')->where('s_udid',$receive)->find();
        $users = Db::name('usersDetail');
        $usersDb = $users->where('id',$udId)->find();
        if($live['l_status'] != 1){
            $msg['message'] = '直播已结束';
            $msg['code'] = 400;
        }elseif (!empty($depotDb) && $cid == 101){
            Db::name('Depot')->where($where)->setDec('d_number');
            $msg['message'] = '已向明星送出 1朵 免费鲜花';
            $msg['number'] = $depotDb['d_number'] -1;
        }elseif($usersDb['u_balance'] - $configDb['c_value']*100 < 0){
            $msg['message'] = '您的账户余额不足';
            $msg['code'] = 400;
        }else{
            if(empty($depotDb['d_number'])){
                $msg['number'] = 0;
            }else{
                $msg['number'] = $depotDb['d_number'];
            }
            $users->where('id',$udId)->setDec('u_balance',$configDb['c_value']*100);
            $users->where('id',$udId)->setInc('u_use',$configDb['c_value']*100);
            $users->where('id',$receive)->setInc('u_obtain',$configDb['c_value']*100);
            $users->where('id',$receive)->setInc('u_balance',($configDb['c_value']*100) * ($starList['s_ratio']/100));
            $list['o_udid'] = $udId;
            $list['o_receive'] = $receive;
            $list['o_channel'] = $channel;
            $list['o_cid'] = $configDb['id'];
            $list['o_money'] = $configDb['c_value'];
            $list['o_type'] = 10;
            Db::name('StarPrizes')->insert($list);
            $usersDetail = Db::name('UsersDetail');
            $usersDetail->where('id',$udId)->setInc('u_score',$configDb['c_value']/100*30);
            $msg['message'] = '已向明星送出 '.$configDb['c_name'];
        }
        $user = new User();
        $balance = $user->balance($udId);
        $msg['u_balance'] = $balance['u_balance'];
        return $msg;
    }

    public function redRandom($channel,$money,$amount,$udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetailDb = $usersDetail->where('id',$udId)->find();
        if($usersDetailDb['u_balance']  - ($money*100) <0){
            $msg['message'] = '您的账户余额不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount,$udId);
            if(!empty($users)){
                $data['i_udid'] = $udId;
                $data['i_number'] = $amount;
                $data['i_amount'] = $money*100;
                $data['i_gsid'] = 20;
                $data['i_channel'] = $channel;
                $data['i_type'] = 10;
                $issue = Db::name('Issue')->insertGetId($data);
				$umoneys = $this->redPacks($money, $users['num']);
                $list = $detail = null;
                $moneys = 0;
                foreach ($users['user'] as $k=>$user){
                    $users['user'][$k]['money'] = $umoneys[$k];
                    $users['user'][$k]['udid'] = $user['p_udid'];
                    $moneys = $moneys + $money;
                    $list[$k]['o_iid'] = $issue;
                    $list[$k]['o_udid'] = $udId;
                    $list[$k]['o_receive'] = $user['p_udid'];
                    $list[$k]['o_channel'] = $channel;
                    $list[$k]['o_money'] = $umoneys[$k];
                    $list[$k]['o_type'] = 10;
                    $list[$k]['o_description'] = '随机红包:'.$money;
                    $detail[$k] = $user['p_udid'];
                }
                Db::name('Obtain')->insertAll($list);
                $message = new Message();
                $message->msgSends($udId,$users['user'],20);
                $usersDetail = Db::name('UsersDetail');
                $msg['list'] = $usersDetail->field('id as uid,u_nickname')->where('id','in',$detail)->select();
                $usersDetail->where('id',$udId)->setDec('u_balance',$moneys*100);
                $usersDetail->where('id',$udId)->setInc('u_use',$moneys*100);
                if($users['num'] < $amount){
                    $amount = $users['num'];
                    $msg['message'] = '房间内共'.$amount.'个用户，已全部获得随机金额的红包';
                }else{
                    $msg['message'] = '主播已送出'.$amount.'个随机金额的红包';
                }
            }else{
                $msg['message'] = '当前房间内没有用户';
                $msg['code'] = 400;
            }

        }
        $user = new User();
        $balance = $user->balance($udId);
        $msg['u_balance'] = $balance['u_balance'];
        return $msg;
    }

    public function redFixed($channel,$money,$amount,$udId)
    {
        $usersDetail = Db::name('UsersDetail');
        $usersDetailDb = $usersDetail->where('id',$udId)->find();
        if($usersDetailDb['u_balance']  - ($money *100 * $amount) <0){
            $msg['message'] = '您的账户余额不足';
            $msg['code'] = 400;
        }else{
            $users = $this->giftReceive($channel,$amount,$udId);
            $moneys = 0;
            if(!empty($users)){
                $data['i_udid'] = $udId;
                $data['i_number'] = $amount;
                $data['i_amount'] = $money*100;
                $data['i_gsid'] = 10;
                $data['i_channel'] = $channel;
                $data['i_type'] = 10;
                $issue = Db::name('Issue')->insertGetId($data);
                $obtain = $detail =null;
                foreach ($users['user'] as $k=>$user){
                    $users['user'][$k]['money'] = $money;
                    $users['user'][$k]['udid'] = $user['p_udid'];
                    $moneys = $moneys + $money;
                    $obtain[$k]['o_iid'] = $issue;
                    $obtain[$k]['o_udid'] = $udId;
                    $obtain[$k]['o_receive'] = $user['p_udid'];
                    $obtain[$k]['o_channel'] = $channel;
                    $obtain[$k]['o_money'] = $money;
                    $obtain[$k]['o_type'] = 10;
                    $obtain[$k]['o_description'] = '固定红包:'.$money;
                    $detail[$k] = $user['p_udid'];
                }
                Db::name('Obtain')->insertAll($obtain);
                $message = new Message();
                $message->msgSends($udId,$users['user'],20);
                $usersDetail = Db::name('UsersDetail');
                $msg['list'] = $usersDetail->field('id as uid,u_nickname')->where('id','in',$detail)->select();
                $usersDetail->where('id',$udId)->setDec('u_balance',$moneys*100);
                $usersDetail->where('id',$udId)->setInc('u_use',$moneys*100);
                if($users['num'] < $amount){
                    $amount = $users['num'];
                    $msg['message'] = '房间内共'.$amount.'个用户，已全部获得红包，每个红包为'. $money .'元';
                }else{
                    $msg['message'] = '主播已送出'.$amount.'个红包，每个红包为'. $money .'元';
                }
            }else{
                $msg['message'] = '当前房间内没有用户';
                $msg['code'] = 400;
            }
        }
        $user = new User();
        $balance = $user->balance($udId);
        $msg['u_balance'] = $balance['u_balance'];
        return $msg;
    }
	
	public function redPacks($total, $num)
	{
		$min=0.01;//每个人最少能收到0.01元
		for ($i=1;$i<$num;$i++)
		{
		    $safe_total=($total-($num-$i)*$min)/($num-$i);//随机安全上限
		    $money=rand($min*100,$safe_total*100)/100;
		    $total=$total-$money;
			$data[$i-1] = $money;
		}
			$data[$num-1] = $total;
		return $data;
	}
	
    public function giftReceive($channel,$amount,$receive)
    {
        $payment = Db::name('Payment');
        $where['p_channel'] = $channel;
        $where['p_receive'] = $receive;
        $count = $payment->where($where)->count();
        if($count){
            if($count <= $amount){
                $msg['user'] = $payment->field('id,p_udid')->where($where)->select();
                $msg['num'] = $count;
            }else{
                $rand = rand(0,$count);
                if($rand >= $count - $amount){
                    $rand = ($count-$amount);
                }
                $paymentDb = $payment->field('id,p_udid')->where($where)->select();
                shuffle($paymentDb);
                $receives['user'] = array_slice($paymentDb,$rand,$amount);
                $receives['num'] = $count;
                $msg = $receives;
            }
        }else{
            $msg = 0;
        }
        return $msg;
    }

    /**
     * 免费数检查
     */
    public function bright($udid,$shout)
    {
        $depot = Db::name('Depot');
        $where['d_udid'] = $udid;
        $where['d_type'] = 10;
        $where['d_number'] = ['gt',0];
        $depotDb =  $depot->where($where)->sum('d_number');
        if($depotDb){
            $depot->where($where)->setDec('d_number');
            $msg = $this->shout($udid,$shout);
        }else{
            $user = new User();
            $balance = $user->balance($udid);
            $msg['u_balance'] = $balance['u_balance'];
            $msg['message'] = '没有次数了';
            $msg['code'] = 400;
        }
        return $msg;
    }

    public function shout($udId,$shout)
    {
        $subscribe = Db::name('Subscribe');
        $where['s_udid'] = $udId;
        $where['s_follow'] = $shout;
        $where['s_type'] = 30;
        $where['s_status'] = 10;
        $subscribe->insert($where);

        $msg['num'] = $subscribe->where($where)->count();

        $usersDetail = Db::name('UsersDetail');
        $usersDetail->where('id',$udId)->setInc('u_score',8);

        $shoutList = Db::name('ShoutList');
        $shoutList->where('id',$shout)->setInc('s_number');


        $shoutListDb = $shoutList->where('id',$shout)->find();
        $msg['sid'] = $shout;
        $msg['number'] = $shoutListDb['s_number'] + $shoutListDb['s_virtual'];
        $msg['message'] = '加星成功';
        $msg['status'] = '10';
        return $msg;
    }

}