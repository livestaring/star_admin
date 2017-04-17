<?php

namespace Portal\Controller;
use Common\Controller\HomebaseController;
/**
 * 首页
 */
class TestController extends HomebaseController {
	public function index() {
	echo 111;
    	$this->display(":test");
    }

}


