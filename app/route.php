<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-6-30
 * Time: 13:42
 */

if (file_exists(CMF_ROOT . "data/conf/route.php")) {
    $runtimeRoutes = include CMF_ROOT . "data/conf/route.php";
} else {
    $runtimeRoutes = [];
}

return $runtimeRoutes;