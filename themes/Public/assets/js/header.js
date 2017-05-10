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
    var nav = $("#headerWrapper ul li.nav_click");
    nav.eq(index).children("a").addClass("active").siblings("i").removeClass("displayNone");
    nav.hover(function(){
        $(this).children("a").siblings("i").stop().removeClass("displayNone");
        $(this).children("a").addClass("active");
        //$(this).siblings("i").stop().fadeIn("fast").animateCss("fadeInDown");
    },function(){
        $(this).children("a").siblings("i").stop().addClass("displayNone");
        $(this).children("a").removeClass("active");
        nav.eq(index).children("a").addClass("active").siblings("i").removeClass("displayNone");
    });
    var addr_info = nav.eq(index).html();
    if(index==6){
        addr_info = "消息中心";
        $("#icon_message").addClass("ic_message");
    }else if(index==7){
        addr_info = "个人中心";
    }
    if(index!=6){
        $("#icon_message").parent("li").hover(function(){
            $(this).children("#icon_message").addClass("ic_message");
        },function(){
            $(this).children("#icon_message").removeClass("ic_message");
        });
    }
    var user_addr = '<p class="user_site">您的位置：<span>'+addr_info+'</span></p>';
    $(".navWrapper").after(user_addr);
    //$(user_addr).prependTo(".navWrapper");
    $("#headerWrapper").find("#personal,#down_load_btn,#message_btn").hover(function(){
        $(this).find("div").stop().slideDown("fast");
    },function(){
        $(this).find("div").stop().slideUp("fast");
    });
};

//取出用户信息
$(function(){
    var login_cookie = $.cookie("get", {
        name: 'login'
    });
    login_cookie = $.parseJSON(login_cookie);
    console.log(login_cookie);
    $(".user_name").html(login_cookie.data.u_nickname);
    $(".user_img").attr("src",login_cookie.data.u_avatar);

    $(".logout").on("click",function(){
        $.cookie("delete", {
            name: 'login'
        });
        var login_flag = $.cookie("exist", {
            name: 'login_flag'
        });
        if(login_flag){
            $.cookie("delete", {
                name: 'login_flag'
            });
        }
    });

    //用户L币余额

    /*var u_balance = $(".u_balance");
    u_balance.html(login_cookie.data.u_balance);*/

    //用户经验
    var score_param = {
        url:'Users/score'
    };
    $.JsonRpc(score_param,function(data) {
        var　u_score =  data.data.u_score;
        //用户等级
        // 1    3000   18000  40000   100000
        // 1     2      3       4       5
        var u_leval = null;
        var u_leval_mark = null;
        if(u_score<3000){
            u_leval = 1;
            u_leval_mark = "user_leval_1";
        }else if(u_score>=3000&&u_score<18000){
            u_leval = 2;
            u_leval_mark = "user_leval_2";
        }else if(u_score>=18000&&u_score<40000){
            u_leval = 3;
            u_leval_mark = "user_leval_3";
        }else if(u_score>=40000&&u_score<100000){
            u_leval = 4;
            u_leval_mark = "user_leval_4";
        }else if(u_score>=100000){
            u_leval = 5;
            u_leval_mark = "user_leval_5";
        }
        var user_leval_mark = $(".user_leval_mark");
        user_leval_mark.addClass(u_leval_mark);

    });








    //是否有新的消息
    var param = {
        url:'Messages/unread'
    };
    $.JsonRpc(param,function(data){
        console.log(data);
        if(data.data.num!=0){
            $("#icon_message").children(".ic_cir").show();
        }else {
            $("#icon_message").children(".ic_cir").hide();
        }
    });

    /*document.onkeydown = function(e){
        var ev = document.all ? window.event : e;
        if(ev.keyCode==13) {
            //$('#FormId).submit();
        }
    };*/

    var open_search_wra = function(){
        var searchHtml =
            '<div id="search_list_wra">'+
            '<div class="search_top clearfix">'+
            '<div id="form_wra" class="fl">'+
            '<form id="search_form" action="#" onsubmit="return false;">'+
            '<input class="secrch_key fl" type="search" name="search" autocomplete="off"id="J_search" placeholder="搜索" value="">'+
            '<input type="submit" class="submit fr" value="">'+
            '</form>'+
            '</div>'+
            '<span class="cancel_btn fr">取消</span>'+
            '</div>'+
            '<div class="search_title">搜索</div>'+
            '<ul class="search_list">'+
            '<li class="clearfix">'+
            '<a href="##"><img class="star_img fl" src="" alt=""></a>'+
            '<a href="##" class="info fl">'+
            '<h5>刘涛</h5>'+
            '<p>10000人关注</p>'+
            '</a>'+
            '<a class="focus_btn fr" href="javascript:void(0)">'+
            '<i class="ic_follow"></i>关注'+
            '</a>'+
            '</li>'+
            '</ul>'+
            '</div>';

        layer.ready(function(){
            var index = layer.open({
                type: 1,
                title: false,
                closeBtn: 0,
                shadeClose: false, //开启遮罩关闭
                area: ['560px', ''],
                skin: 'layui-layer-molv',
                content: searchHtml,
                resize:true,
                offset:'150px'
            });
            //  layer.close(index);
            //  console.log(index);
            $(".cancel_btn").on("click",function(){
                  layer.close(index);
            });

        });
    };



    $('#search').keydown(function(e) {
        if (e.keyCode == 13) {
            open_search_wra();
            console.log("enter");
            //$('#FormId).submit(); //处理事件
        }
    });

    $(".searchIcon").on("click",function(){
        open_search_wra();
    });


  /*  layer.ready(function(){
        var search_layer = function(){
            var index = layer.open({
                type: 1,
                title: false,
                closeBtn: 0,
                shadeClose: false, //开启遮罩关闭
                area: ['560px', '264px'],
                skin: 'layui-layer-molv',
                content: $("#search_list_wra").html()
            });
        };
//  layer.close(index);
//  console.log(index);

    });
*/



});























