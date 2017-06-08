/**
 * Created by asus on 2017/4/24.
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
 /*   var user_addr = '<p class="user_site">您的位置：<span>'+addr_info+'</span></p>';
    $(".navWrapper").after(user_addr);*/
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
    $(".user_name").html(login_cookie.data.u_nickname);
    $(".user_img").attr("src",login_cookie.data.u_avatar);

    //退出登录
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
        localStorage.clear();
        window.location.href="../../Login/index.html"
    });

    //是否有新的消息
    var param = {
        url:'Messages/unread'
    };
    $.JsonRpc(param,function(data){
        if(data.data.num!=0){
            $("#icon_message").children(".ic_cir").show();
        }else {
            $("#icon_message").children(".ic_cir").hide();
        }
    });


});























