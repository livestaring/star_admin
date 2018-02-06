<?php
// +----------------------------------------------------------------------
// | ThinkCMF [ WE CAN DO IT MORE SIMPLE ]
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2017 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Author: 老猫 <zxxjjforever@163.com>
// +----------------------------------------------------------------------

// [ 入口文件 ]

// 调试模式开关
define("APP_DEBUG", false);

// 定义CMF根目录,可更改此目录
define('CMF_ROOT', __DIR__ . '/../');

// 定义应用目录
define('APP_PATH', CMF_ROOT . 'app/');

// 定义CMF核心包目录
define('CMF_PATH', CMF_ROOT . 'simplewind/cmf/');

// 定义插件目录
define('PLUGINS_PATH', __DIR__ . '/plugins/');

// 定义扩展目录
define('EXTEND_PATH', CMF_ROOT . 'simplewind/extend/');
define('VENDOR_PATH', CMF_ROOT . 'simplewind/vendor/');

// 定义应用的运行时目录
define('RUNTIME_PATH', CMF_ROOT . 'data/runtime/');

// 定义CMF 版本号
define('THINKCMF_VERSION', '5.0');

if (PATH_SEPARATOR==':') {
    define("HTTP_WEB", 'https://star.api.livestaring.com/v005/');
    define("HTTP_IMG", 'http://star.img.livestaring.com/');
    define('VERSION_LIVESTAR', 'v005');
    define('IMG_LIVESTAR', '../img_livestar/');
    define('BUCKET', 'livestar');
} else {
    define("HTTP_WEB", 'http://192.168.1.111:8020/v005/');
    define("HTTP_IMG", 'http://img.livestaring.com/');
    define('VERSION_LIVESTAR', 'v005');
    define('IMG_LIVESTAR', '../Live-IMG/');
    define('BUCKET', 'img');
}

define("PLAY_UEL", 'https://5853.liveplay.myqcloud.com/live/5853_');

// 加载框架基础文件
require CMF_ROOT . 'simplewind/thinkphp/base.php';

// 执行应用
\think\App::run()->send();
