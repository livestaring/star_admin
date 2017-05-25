<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006-2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 流年 <liu21st@gmail.com>
// +----------------------------------------------------------------------

// 应用公共文件
//$debug = \think\Env::get('app_debug');

define('VERSION_LIVESTAR', 'v002');
define('IMG_LIVESTAR', '..\testimg_livestar'.DS);
define('LEVEL', '10000');

if(getenv('RUNTIME_ENVIROMENT')){
    define("APP_ENV", getenv('RUNTIME_ENVIROMENT'));
}else {
    define("APP_ENV", "LOCAL");
}

if (APP_ENV == 'ONLINE') {
    define('HTTP_LIVESTAR', 'http://test.api.livestaring.com/');
    define('HTTP_WEB', 'http://test.img.livestaring.com/');
} else {
    define('HTTP_LIVESTAR', 'http://'.$_SERVER['HTTP_HOST'].'/');
    define('HTTP_WEB', 'http://192.168.1.111:8083/');
}


