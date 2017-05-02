/**
 * Created by asus on 2017/4/24.
 */

/*
var getHeader = function(index){
    var headerHtml =
        '<div class="navWrapper">'+
        '<div id="headerWrapper" class="clearfix">'+
        '<img id="logo" class="fl" src="../img/logo.png" alt="">'+
        '<ul class="fl">'+
        '<li><a class="" href="../index.html">首页</a><i class="nav_trangle displayNone"></i></li>'+
        '<li><a href="advance.html">直播预告</a><i class="nav_trangle displayNone"></i></li>'+
        '<li><a href="starCircle.html">星友圈</a><i class="nav_trangle displayNone"></i></li>'+
        '<li><a href="#">星部落</a><i class="nav_trangle displayNone"></i></li>'+
        '</ul>'+
        '<ul class="fr">'+
        '<li class="searchWrapper">'+
        '<i class="searchIcon"></i>'+
        '<input id="search" type="text" placeholder="明星">'+
        '</li>'+
        '<li><a href="#">app下载</a><i class="nav_trangle displayNone"></i></li>'+
        '<li><a href="#">充值</a><i class="nav_trangle displayNone"></i></li>'+
        '<li style="vertical-align: middle">'+
        '<img class="user_mess" src="../img/message.png" alt="" style="vertical-align: middle">'+
        '</li>'+
        '<li>'+
        '<img class="user_img" src="../img/user_img.png" alt="" style="vertical-align: middle">'+
        '</li>'+
        '</ul>'+
        '</div>'+
        '</div>';
    $(headerHtml).prependTo("body");

    var nav = $("#headerWrapper ul li a");
    nav.eq(index).addClass("active").siblings("i").removeClass("displayNone");
    nav.hover(function(){
        $(this).siblings("i").stop().removeClass("displayNone");
        $(this).addClass("active");
        //$(this).siblings("i").stop().fadeIn("fast").animateCss("fadeInDown");
    },function(){
        $(this).siblings("i").stop().addClass("displayNone");
        $(this).removeClass("active");
        nav.eq(index).addClass("active").siblings("i").removeClass("displayNone");
    });

    var user_addr = '<p class="user_addr">您的位置：<span>'+nav.eq(index).html()+'</span></p>';
    $(user_addr).prependTo(".center");

};
*/

var headerMove = function(index){
    var nav = $("#headerWrapper ul li a");
    nav.eq(index).addClass("active").siblings("i").removeClass("displayNone");
    nav.hover(function(){
        $(this).siblings("i").stop().removeClass("displayNone");
        $(this).addClass("active");
        //$(this).siblings("i").stop().fadeIn("fast").animateCss("fadeInDown");
    },function(){
        $(this).siblings("i").stop().addClass("displayNone");
        $(this).removeClass("active");
        nav.eq(index).addClass("active").siblings("i").removeClass("displayNone");
    });
    var addr_info = nav.eq(index).html();
    if(index==6){
        addr_info = "消息中心";
    }else if(index==7){
        addr_info = "个人中心";
    }
    var user_addr = '<p class="user_site">您的位置：<span>'+addr_info+'</span></p>';
    $(".navWrapper").after(user_addr);
    //$(user_addr).prependTo(".navWrapper");
    $("#headerWrapper").find("#personal").hover(function(){
        $(this).find("div").stop().slideDown("fast");
    },function(){
        $(this).find("div").stop().slideUp("fast");
    });
};