/**
 * Created by asus on 2017/4/27.
 */
$(function(){

    //用户余额
    var balance_param = {
        url:'Users/balance'
    };
    $.JsonRpc(balance_param,function(data) {
        var　u_balance_val =  data.data.u_balance;
        var u_balance = $(".u_balance");
        u_balance.html(u_balance_val+"L币");
    });

    // 用户信息
    var login_cookie = $.cookie("get", {
        name: 'login'
    });
    login_cookie = $.parseJSON(login_cookie);
    var u_nickname = login_cookie.data.u_nickname;
    var u_sex = login_cookie.data.u_sex;
    (u_sex==1)?u_sex="男":u_sex="女";
    var u_age = login_cookie.data.u_age;
    var u_province = login_cookie.data.u_province;
    var u_city = login_cookie.data.u_city;
    var u_region = login_cookie.data.u_region;

    var user_info_html =
    '<li>'+
    '<span>昵称：</span>'+
    '<span>'+u_nickname+'</span>'+
    '</li>'+
    '<li>'+
    '<span>性别：</span>'+
    '<span>'+u_sex+'</span>'+
    '</li>'+
    '<li>'+
    '<span>年龄：</span>'+
    '<span>'+u_age+'</span>'+
    '</li>'+
    '<li>'+
    '<span>城市：</span>'+
    '<span>'+u_province+u_city+u_region+'</span>'+
    '</li>';

    $(".ic_user_info_wra").html(user_info_html);

   //修改信息

    $("#user_card_save").on("click",function(){
        var focus_param = {
            url:'Users/edit',
            data:{
            }
        };
        var user_nickname_val = $(".user_nickname").val();
        if(user_nickname_val&&user_nickname_val!=""){
            focus_param.data.nickname = user_nickname_val;
        }
        var sex_val = $("input[name=sex]:checked").val();
        if(sex_val&&sex_val!="undefined"){
            focus_param.data.sex = sex_val;
        }
        var user_province_val = $("#user_province :selected").val();
        var user_city_val = $("#user_city :selected").val();
        var user_area_val = $("#user_area :selected").val();

        if(user_province_val&&user_city_val&&user_area_val){
            focus_param.data.province = user_province_val;
            focus_param.data.city = user_city_val;
            focus_param.data.region = user_area_val;
        }

        $.JsonRpc(focus_param,function(data){
            if(data.code==200){
                var login_cookie = $.cookie("get", {
                    name: 'login'
                });
                login_cookie = $.parseJSON(login_cookie);
                console.log(login_cookie);

                if(focus_param.data.nickname){
                    login_cookie.data.u_nickname = focus_param.data.nickname;
                }
                if(focus_param.data.sex){
                    login_cookie.data.u_sex = focus_param.data.sex;
                }
                if(focus_param.data.age){
                    login_cookie.data.u_age = focus_param.data.age;
                }
                if(focus_param.data.province&&focus_param.data.city&&focus_param.data.region){
                    login_cookie.data.u_province = focus_param.data.province;
                    login_cookie.data.u_city = focus_param.data.city;
                    login_cookie.data.u_region = focus_param.data.region;
                }
                login_cookie = JSON.stringify(login_cookie);
                $.cookie("set", {
                    duration: 365,
                    name: 'login',
                    value: login_cookie
                });

                //login_cookie.data.u_nickname
                location.reload();

            }
        });

    });




   /* //用户经验
    var score_param = {
        url:'Users/score'
    };
    $.JsonRpc(score_param,function(data) {
        var　u_score_val =  data.data.u_score;
        var u_balance = $(".u_balance");
        u_balance.html(u_score_val);
    });*/

    //关注列表
    var focus_param = {
        url:'Users/mySubscribe',
        data:{
            page:1
        }
    };
    $.JsonRpc(focus_param,function(data){
        data =  data.data.list;
        var tpl="";
        $.each(data,function(i){
            tpl+=
                '<div class="item_focus">'+
                '<img class="user_img fl" src="https://ss1.baidu.com/6ONXsjip0QIZ8tyhnq/it/u=3733189204,1573432604&amp;fm=58" alt="明星头像">'+
                '<div class="item fl">'+
                '<h4 class="star_name">'+data[i].u_nickname+'</h4>'+
                '<ul class="star_status">'+
                '<li>'+
                '<a class="living_btn" href="">正在直播</a>'+
                '<span class="star_status_bg"></span>'+
                '</li>'+
                '<li>'+
                '<i class="num">2</i>'+
                '<a href="#">预告</a>'+
                '<span class="star_status_bg"></span>'+
                '</li>'+
                '<li>'+
                '<i class="num">3</i>'+
                '<a href="#">回放</a>'+
                '<span class="star_status_bg"></span>'+
                '</li>'+
                '<li>'+
                '<i class="num">4</i>'+
                '<a href="#">动态</a>'+
                '<span class="star_status_bg"></span>'+
                '</li>'+
                '</ul>'+
                '</div>'+
                '</div>';
        });



        console.log(data)
    });

    //收到的红包
    var packs_param = {
        url:'Records/packs',
        data:{
            page:1
        }
    };
    $.JsonRpc(packs_param,function(data){
        console.log(data);
        data =  data.data.list;
        var tpl="";
        $.each(data,function(i){
            var o_createtime = data[i].o_createtime.substr(0,10).split("-");
            var time = o_createtime[1]+"."+o_createtime[2];
            tpl+=
                '<li>'+
                '<span>'+data[i].u_nickname+'</span>'+
                '<span>'+data[i].o_money+'</span>'+
                '<span>'+time+'</span>'+
                '</li>';
        });
        $(tpl).appendTo(".pk_list");
    });

    //收到的礼品
    var prize_param = {
        url:'Records/prizes',
        data:{
            page:1
        }
    };
    $.JsonRpc(prize_param,function(data){
        console.log(data);
        data =  data.data.list;
        var tpl="";
        $.each(data,function(i){
            var o_createtime = data[i].o_createtime.substr(0,10).split("-");
            var time = o_createtime[1]+"."+o_createtime[2];
            tpl+=
                '<li>'+
                '<span>'+data[i].u_nickname+'</span>'+
                '<span>'+data[i].g_name+'</span>'+
                '<span>'+time+'</span>'+
                '</li>';
        });
        $(tpl).appendTo(".gift_list");
    });




    });