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

if (PATH_SEPARATOR==':') {
    define('HTTP_LIVESTAR', 'http://test.api.livestaring.com/');
    define('HTTP_WEB', 'http://test.img.livestaring.com/');
    define('VERSION_LIVESTAR', 'v003');
} else {
    define('HTTP_LIVESTAR', 'http://192.168.1.111:8080/');
    define('HTTP_WEB', 'http://192.168.1.111:8083/');
    define('VERSION_LIVESTAR', 'v004');
}

define('IMG_LIVESTAR', '..'.DS.'testimg_livestar'.DS);
define('LEVEL', '10000');
define('WARNING_LIVE', '温馨提示：倡导绿色文明直播，积极建立向上向善的网络生态环境，平台严禁摄政、涉枪、涉毒、涉保、涉黄、及谩骂等铭感词汇，网警24小时巡查，违规者将终身封号移交公安机关处理');

