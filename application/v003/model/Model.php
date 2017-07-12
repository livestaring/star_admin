<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 17/4/11
 * Time: 10:05
 */

namespace app\v003\model;

use think\Image;

class Model
{
    /**
     * 用户Token生成并储存
     *
     * @param string $name 用户ID
     * @param string $type 算法
     */
    public function tokenProduce($name, $type = 'sha1')
    {
        $type  = is_callable($type) ? $type : 'md5';
        $token = call_user_func($type, $_SERVER['REQUEST_TIME_FLOAT']);
        cache('User-'.$name, $token, 15*24*60*60);
        return $token;
    }

    /**
     * 销毁对应用户的Token
     *
     * @param string $name 用户ID
     */
    public function tokenDestroy($name)
    {
        cache('User-'.$name,null);
    }

    /**
     * 密码加密算法
     *
     * @param string $password 密码
     */
    public function spPassword($password)
    {
        $prefix = config('database.prefix');
        $result="WZX".sha1($prefix.md5($password));
        return $result;
    }

    /**
     * 生成验证码并返回
     *
     * @param string $phone 需要的手机号
     */
    public function verifyCode($phone)
    {
        $code = rand(1000,9999);
        cache($phone, $code,15*60);
        $result = "提醒您本次操作的验证码是：$code 有效期15分钟。您不告诉别人验证码，也不会被打死哦。目前还没有客服热线【Live Satr】";
        return $result;
    }

    /**
     * 对二维数组进行排序
     * 模拟 数据表记录按字段排序
     *
     * <code>
     *  @list_order($list, $get['orderKey'], $get['orderType']);
     * </code>
     * @param array $array 要排序的数组
     * @param string $orderKey 排序关键字/字段
     * @param string $orderType 排序方式，'asc':升序，'desc':降序
     * @param string $orderValueType 排序字段值类型，'number':数字，'string':字符串
     */
    public function listOrder($array, $orderKey, $orderType = 'asc', $orderValueType = 'string')
    {
        if (is_array($array)) {
            $orderArr = array();
            foreach ($array as $val) {
                $orderArr[] = $val[$orderKey];
            }
            $orderType = ($orderType == 'asc') ? SORT_ASC : SORT_DESC;
            $orderValueType = ($orderValueType == 'string') ? SORT_STRING : SORT_NUMERIC;
            array_multisort($orderArr, $orderType, $orderValueType, $array);
            return $array;
        }
    }

    public function upPath()
    {
        return date('Y/m/');
    }

    public function upName()
    {
        return (microtime (true)*10000);
    }

    public function thumb($path,$file,$width)
    {
        $image = Image::open($path.$file);
        $path = $path.'../thumb-'.$width.'/';
        if($this->checkPath($path)){
            $image->thumb($width,$image->height(),Image::THUMB_SCALING)->save($path.$file);
        }

    }

    public function moveImg($path,$file,$type)
    {
        $root = ROOT_PATH.IMG_LIVESTAR.VERSION_LIVESTAR.DS;
        $original = $root.'Default'.DS.$path.$file;
        switch ($type){
            case 1:
                $address = $root.'Users'.DS.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Users/'.$path.$file;
                break;
            case 2:
                $address = $root.'Stars'.DS.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Stars/'.$path.$file;
                break;
            case 3:
                $address = $root.'Circles'.DS.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Circles/'.$path.$file;
                break;
            case 4:
                $address = $root.'Shout'.DS.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Shout/'.$path.$file;
                break;
            default:
                $address = $root.'Default'.DS.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Default/'.$path.$file;
                break;
        }
        $this->checkPath($address);
        $new = $address.$file;
        rename($original, $new);
        return $filePath;
    }

    public function deleteImg($pathFile)
    {
        $root = ROOT_PATH.IMG_LIVESTAR.$pathFile;
        @unlink($root);
    }

    protected function checkPath($path)
    {
        if (is_dir($path)) {
            return true;
        }
        if (mkdir($path, 0755, true)) {
            return true;
        } else {
            $this->error = "目录 {$path} 创建失败！";
            return false;
        }
    }

    public function share($name)
    {
        $data['title'] =$name.'正在直播';
        $data['content'] = '快来观看直播吧';
        return $data;
    }

    public function mall($udid)
    {
        $data[0]['img'] ='http://misc.360buyimg.com/mtd/pc/index/home/images/logo.v2.png';
        $data[0]['url'] = 'https://www.jd.com/';
        $data[0]['title'] = '京东';
        $data[1]['img'] ='https://img.alicdn.com/tfs/TB1MaLKRXXXXXaWXFXXXXXXXXXX-480-260.png';
        $data[1]['url'] = 'https://www.tmall.com/';
        $data[1]['title'] = '天猫';
        $data[2]['img'] ='http://image2.suning.cn/uimg/cms/img/149260278208811058.png';
        $data[2]['url'] = 'https://www.suning.com/';
        $data[2]['title'] ='苏宁';
        $data[3]['img'] ='http://s.cn.bing.net/th?id=OJ.Zegz6RD3D4x1pA&w=75&h=75&pid=MSNJVFeeds';
        $data[3]['url'] = 'http://test.shop.livestaring.com/html/';
        $data[3]['title'] = 'Cabrida';
        return $data;
    }
}