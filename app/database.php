<?php
/**
 * Created by PhpStorm.
 * User: Powerless
 * Date: 2017-6-30
 * Time: 13:42
 */

if(file_exists(CMF_ROOT."data/conf/database.php")){
    $database=include CMF_ROOT."data/conf/database.php";
}else{
    $database=[];
}

return $database;
