/**
 * Created by asus on 2017/5/8.
 */

//明星主页
$(function(){

    layui.use('element', function(){
        var element = layui.element();
        //一些事件监听
        element.on('tab(tab_star)', function(data){
            //console.log(data);
        });
        element.on('tab(tab_gift)', function(data){
            //console.log(data);
        });
    });

    function getQueryString(name) {
        var reg = new RegExp('(^|&)' + name + '=([^&]*)(&|$)', 'i');
        var r = window.location.search.substr(1).match(reg);
        if (r != null) {
            return unescape(r[2]);
        }
        return null;
    }
    var u_sid = getQueryString("u_sid");
    var starPage_param = {
        url:'Homes/star',
        data:{
            suid:u_sid
        }
    };

    $.JsonRpc(starPage_param,function(data){
        console.log(data);
        var star_info = data.data.star;
        var tpl =
            '<img class="sp_back_pic" src="'+star_info.s_image+'" alt="背景图片">'+
            '<span class="sp_shade"></span>'+
            '<span id="sp_lsid">LSID：'+data.content.suid+'</span>'+
            '<div id="sp_info_base">'+
            '<div id="sp_head_wra" class="fl">'+
            '<img class="sp_head" src="'+star_info.u_avatar+'" alt="">'+
            '<a class="focus_btn fr" href="javascript:void(0)"><i class="ic_follow"></i>关注</a>'+
            '</div>'+
            '<div class="sp_text_wra fl">'+
            '<h4 class="sp_name">'+star_info.s_name+'</h4>'+
            '<div class="sp_label">'+
            '<span>'+star_info.s_musictype+'</span><span>演员</span>'+
            '</div>'+
            '<div class="sp_popular">'+
            '<span>被关注：<i>'+star_info.s_booked+'</i></span><span>人气：<i>'+star_info.u_obtain+'</i></span>'+
            '</div>'+
            '</div>'+
            '</div>';

    });









});