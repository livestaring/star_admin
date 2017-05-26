/**
 * Created by asus on 2017/4/19.
 */

$(function(){
    //直播列表动效
    var listMove = function(){
        var listPic = $(".listPic");
        var liveListBox = $(".livingBox .listBox");
        var backListBox = $(".backBox .listBox");

        $.each(liveListBox,function(index){
            if((index+1)%3 == 0){
                $(this).addClass("tripleBox");
            }
        });

        $.each(backListBox,function(index){
            if((index+1)%3 == 0){
                $(this).addClass("tripleBox");
            }
        });
        listPic.hover(function(){
            $(this).find(".play_layer").stop().show();
            //$(this).find("img").animate({width:"340px"});
            $(this).find("img").addClass("big")
        },function(){
            $(this).find(".play_layer").stop().hide();
            //$(this).find("img").animate({width:"340px"});
            $(this).find("img").removeClass("big")

        });
    };
    var Live_Wrapper = $(".Live_Wrapper");
    var layer_pay_index;
    Live_Wrapper.on("click",".listPic",function(){

        var pay_info_html =
            '<div class="pay_info_wra">'+
            '<span class="close_btn fr"></span>'+
            '<h4 class="LB_num">5</h4>'+
            '<p class="LB_tip">观看直播将消耗你5L币</p>'+
            '<p class="balance_acc">账户余额：12L币</p>'+
            '<a class="view_btn" href="##">确认观看</a>'+
            '</div>';
        //<!--<p class="balance_acc_no">余额不足</p>-->
        //<!--<a class="view_btn" href="##">L币充值</a>-->
        //layer.ready(function(){

        layui.use('layer', function(){
            var layer = layui.layer;
            layer_pay_index = layer.open({
                type: 1,
                title: false,
                closeBtn: 0,
                shadeClose: false, //开启遮罩关闭
                area: ['434px', '324px'],
                skin: 'layui-layer-molv',
                content: pay_info_html,
                resize: true,
                //fixed:true,
                //scrollbar:false,
                offset: '150px',
                id: "212"
            });
            //console.log(layer_pay_index);
            $(".close_btn").on("click",function(){
                layer.close(layer_pay_index);
                //index = null;
            });
        });
    });

    var getLiveData = function(pageNum,ListNum,navIndex,callback){
        //var url = 'http://192.168.1.111:8080/v002/Homes/homeList';
        var param = {
            url:'Homes/homeList',
            data:{
              /*  udid:'12',
                token:'e661ac84b480997cbf24fe9a9bc5c9d861c19812',*/
                page:pageNum,
                live:ListNum,
                advance:'0',
                play:'0'
            }
        };

        $.JsonRpc(param,function(data){
            //console.log(data);
            var result = data;
            var liveHtml = "";
            var liveNum= result.data.live.num;
            var liveData = result.data.live.list;
            if(liveData.length==0){
                $(".live_more").html("已经加载全部");
            }else {
                $(".live_more").html("加载更多");
            }
            $.each(liveData,function(i){
                var liveTime = String(liveData[i].l_createtime).split(":");
                if(navIndex==1){
                    //直播预告右侧边栏
                    var page_len = $(".liveTitle .page_len");
                    page_len.html(pageNum+'/'+Math.ceil(liveNum/ListNum));
                    var l_createtime = String(liveData[i].l_createtime).split(":");
                    liveHtml +=
                        '<li>'+
                        '<a href="../Live/living?roomid='+liveData[i].l_channel+'&suid='+liveData[i].l_udid+'">'+
                        '<img class="fl" src="'+liveData[i].u_avatar+'" alt="">'+
                        '<div class="fl">'+
                        '<h4 class="star_name">'+liveData[i].s_name+'</h4>'+
                        '<p class="live_time">已开播'+l_createtime[0]+'小时'+l_createtime[1]+'分</p>'+
                        '</div>'+
                        '<span class="fr live_but">直播中</span>'+
                        '</a>'+
                        '</li>';
                    $(liveHtml).prependTo(".livingWrapper");
                }else {

                    liveHtml +=
                        '<div class="listBox">'+
                        '<div class="listPic">'+
                        '<a href="../Live/living?roomid='+liveData[i].l_channel+'&suid='+liveData[i].l_udid+'">'+
                        '<img src="'+liveData[i].s_image+'" alt="">'+
                        '<p class="time">已开播'+liveTime[0]+'小时'+liveTime[1]+'分</p>'+
                        '<span class="play_layer"><i></i></span>'+
                        '</a>'+
                        '</div>'+
                        '<div class="list_user_info clearfix">'+
                        '<span class="fl list_user_name">'+liveData[i].s_name+'</span>'+
                        '<p class="fr num">'+
                        '<span>26657</span>'+
                        '<i></i>'+
                        '</p>'+
                        '</div>'+
                        '</div>';
                }

            });

            //    分页
            var getLivePage = function(){
                var nowPage = pageNum;
                $(".liveTitle .page_next,.liveTitle .page_prev").off("click");
                $(".liveTitle .page_next").on("click",function(){
                    if(nowPage >= Math.ceil(liveNum/ListNum)){
                        return false;
                    }else {
                        $(".livingWrapper li").remove();
                        nowPage += 1;
                        getLiveData(nowPage,ListNum,navIndex);
                    }
                });
                $(".liveTitle .page_prev").on("click",function(){
                    if(nowPage <= 1){
                        return false;
                    }else {
                        $(".livingWrapper li").remove();
                        console.log(1);
                        nowPage -= 1;
                        getLiveData(nowPage,ListNum,navIndex);
                    }
                });
            };
            getLivePage();

            $(liveHtml).appendTo(".livingBox");
            listMove();
            if(callback){
                var playPageNum,playListNum;
                if(navIndex==0){
                    playPageNum = 1;
                    playListNum = 9;
                    callback(playPageNum,playListNum,navIndex,getCallData);
                }else  if(navIndex==1){
                    playPageNum = 1;
                    playListNum = 6;
                    callback(playPageNum,playListNum,navIndex);
                }
            }
        });
    };

    var getCallData = function(pageNum,ListNum,navIndex){

        var page_t = function(){
            var page_total,time_rest;
            var param = {
                url:'Homes/shoutList',
                data:{
                    page:pageNum
                }
            };
            $.JsonRpc(param,function(data){
                data = data.data;
                page_total = Math.ceil(data.num/20);
                time_rest = data.number;//剩余次数
                return page_total;
            },false);
            return page_total;
        };
        var page_total = page_t();


        var callList = function(callDataArray){
            console.log(callDataArray);
            //呼唤列表数据
            var pushEveryCall = function(le){
                var tpl="";
                for(var i=le*6;i<le*6+ListNum&&i<callDataArray.length;i++){
                    tpl +=
                        '<div class="call_item clearfix">'+
                        '<i class="rank_num fl">'+(i+1)+'</i>'+
                        '<img class="fl" src="'+callDataArray[i].s_image+'" alt="">'+
                        '<div class="info fl">'+
                        '<h3>'+callDataArray[i].s_name+'</h3>'+
                        '<p>'+
                        '<i class="ic_l_star"></i><span class="s_number">'+callDataArray[i].s_number+'</span>'+
                        '<span><span class="num s_comment">'+callDataArray[i].s_comment+'</span>留言</span>'+
                        '</p>'+
                        '</div>'+
                        '<div class="fr add_star_wrap">'+
                        '<span data-s_id = "'+callDataArray[i].s_id+'" class="add_star_btn">加星</span>'+
                        '<p>已为Ta<span class="add_num">+&nbsp;1</span><i class="ic_g_star"></i></p>'+
                        '</div>'+
                        '</div>';
                }
                $(tpl).appendTo(".callBox");
                $(".add_star_btn").off("click").on("click",function(){
                    var btn_now = $(this);
                    var shout_param = {
                        url:'Homes/shout',
                        data:{
                            shout:$(this).data("s_id")
                        }
                    };
                    $.JsonRpc(shout_param,function(data){
                        var s_number_wrap = btn_now.parents(".call_item").find(".s_number");
                        data = data.data;
                        var time_rest;
                        if(data.status == 10){
                            time_rest = data.number; //剩余次数
                            alert(data.message+"剩余次数："+time_rest);
                            s_number_wrap.html(parseInt(s_number_wrap.html())+1);
                        }else if(data.status == 20){
                            time_rest = data.number; //剩余次数
                            alert(data.message+"剩余次数："+time_rest);
                            s_number_wrap.html(parseInt(s_number_wrap.html())-1);
                        }
                    })
                });

            };
            var k = 0;
            $(".call_more").on("click",function(){
                var clickTime = Math.ceil(callDataArray.length/6);
                if (k<clickTime){
                    pushEveryCall(k++);
                }else {
                    $(this).html("已经加载全部");
                }
            });
            $(".call_more").trigger("click");
        };

        var callData = [];
        for(var i = 1;i<=page_total;i++){
            var param = {
                url: 'Homes/shoutList',
                data: {
                    page: i
                }
            };
            $.JsonRpc(param,function(data){
                for(var j=0;j<data.data.list.length;j++){
                    callData.push(data.data.list[j]);
                }

            },false);
            if(i==page_total){
                //将数据放到页面
                callList(callData);
            }
        }

    };

    //setTimeout(getCallData,3000);

    //getCallData();
    var getPlayData = function(pageNumPlay,ListNumPlay,navIndex,callback){
        var param = {
            url:'Homes/homeList',
            data:{
                page:pageNumPlay,
                play:ListNumPlay
            }
        };
        $.JsonRpc(param,function(data){
            console.log(data);
            var result = data;
            var liveHtml = "";
            var playHtml = "";
            var playData = result.data.play.list;
            var playNum = result.data.play.num;
            if(playData.length==0){
                $(".back_more").html("已经加载全部");
            }else {
                $(".back_more").html("加载更多");
            }

            $.each(playData,function(i){
                //var liveTime = String(liveData[i].l_createtime).split(":");

                if(navIndex==1){
                    //直播预告右侧边栏 精彩回放
                    var tripleBox ="";
                    ((i+1)%3 == 0)?tripleBox="tripleBox":tripleBox="";
                    var page_len = $(".playTitle .page_len");
                    page_len.html(pageNumPlay+'/'+Math.ceil(playNum/ListNumPlay));
                    //var l_createtime = String(playData[i].l_createtime).split(":");
                    playHtml +=
                        '<li class="'+tripleBox+'">'+
                        '<a href="javascript:void(0)">'+
                        '<img src="'+playData[i].s_image+'" alt="">'+
                        '<i></i>'+
                        '</a>'+
                        '<b>'+playData[i].s_name+'</b>'+
                        '</li>';
                }else {
                    playHtml +=
                        '<div class="listBox">'+
                        '<div class="listPic">'+
                        '<a href="javascript:void(0)">'+
                        '<img src="'+playData[i].s_image+'" alt="">'+
                        '<p class="time">回放</p>'+
                        '<span class="play_layer"><i></i></span>'+
                        '</a>'+
                        '</div>'+
                        '<div class="list_user_info clearfix">'+
                        '<span class="fl list_user_name">'+playData[i].s_name+'</span>'+
                        '<p class="fr num">'+
                        '<span>26657</span>'+
                        '<i></i>'+
                        '</p>'+
                        '</div>'+
                        '</div>';
                }
            });
            $(playHtml).prependTo(".playWrapper");

            //    分页
            var getPlayPage = function(){
                var nowPage = pageNumPlay;
                $(".playTitle .page_next,.playTitle .page_prev").off("click");
                $(".playTitle .page_next").on("click",function(){
                    if(nowPage >= Math.ceil(playNum/ListNumPlay)){
                        return false;
                    }else {
                        $(".playWrapper li").remove();
                        nowPage += 1;
                        getPlayData(nowPage,ListNumPlay,navIndex);
                    }
                });
                $(".playTitle .page_prev").on("click",function(){
                    if(nowPage <= 1){
                        return false;
                    }else {
                        $(".playWrapper li").remove();
                        console.log(1);
                        nowPage -= 1;
                        getPlayData(nowPage,ListNumPlay,navIndex);
                    }
                });
            };
            getPlayPage();
            $(playHtml).appendTo(".backBox ");
            listMove();
            if(callback&&navIndex==0){
                var pageNum=1,ListNum=6;
                callback(pageNum,ListNum,navIndex);
            }
        });
    };

    //直播预告
    var getAdvanceData = function(advancePageNum,advanceListNum){
        var param = {
            url:'Homes/homeList',
            data:{
                page:advancePageNum,
                live:0,
                advance:advanceListNum,
                play:'0'
            }
        };


        $.JsonRpc(param,function(data){
            var result = data.data.advance.list;
            var advanceNum = data.data.advance.num;
            console.log(result);
            var advanceHtml = '';
            var timeHtml = '';

            $.each(result,function(i){
                var dateArray = result[i].l_date.split("-");
                var liveDate = dateArray[1]+"-"+dateArray[2];
                //var date = "07/17/2014";    //此处也可以写成 17/07/2014 一样识别    也可以写成 07-17-2014  但需要正则转换
                //var day = new Date(Date.parse(result[i].l_date));   //需要正则转换的则 此处为 ：
                var day = new Date(Date.parse(result[i].l_date.replace(/-/g, '/')));
                var today = new Array('星期日','星期一','星期二','星期三','星期四','星期五','星期六');
                var week = today[day.getDay()];
                var booked;
                //booked,20没有预定,10已预定
                (result[i].booked==10)?booked="已订阅":booked="订阅";
                var l_package="";
                var l_gift = "";
                (result[i].l_package==10)?l_package = '<span class="l_package fl"><i></i>红包</span>':l_package="";
                (result[i].l_gift==10)?l_gift = '<span class="l_gift fl"><i></i>礼品</span>':l_gift="";

                timeHtml +=
                    '<li>'+
                        '<span class="month">'+liveDate+'</span>'+
                        '<i></i>'+
                        '<span class="week">'+week+'</span>'+
                    '</li>';

                var start_time = String(result[i].l_startime).split(":");
                advanceHtml +=
                    '<li>'+
                    '<span class="fl time">'+start_time[0]+":"+start_time[1]+'</span>'+
                    '<img class="fl starImg" src="'+result[i].s_image+'" alt="头像">'+
                    '<div class="fl txtInfo">'+
                    '<h4 class="">'+result[i].s_name+'</h4>'+
                    '<span class="fl booked_num">'+result[i].l_booked+'人已订阅</span>'+
                    l_package+l_gift+
                    '</div>'+
                    '<span class="fr viewPlace" data-l_id="'+result[i].l_id+'" data-status="'+result[i].booked+'">'+booked+'</span>'+
                    '</li>';
            });

            $(timeHtml).appendTo($(".advanceWrapper .timeLine"));
            $(advanceHtml).appendTo($(".advanceWrapper .advanceList"));

            var advance_more = $(".advance_more");

            if(advanceNum<=param.advance||advanceNum<=$(".advanceList li").length){
                advance_more.html("更多预告敬请期待");
                advance_more.off("click");
            }else {
                advance_more.html("加载更多");
            }

            $(".viewPlace").hover(function(){
                //$(this).addClass("viewPlace_hover");
                //$(this).animate({width:"100px"},500,"linear");
            },function(){
                //$(this).removeClass("viewPlace_hover");
                //$(this).animate({width:"82px"},500,"linear");
            });

            //已经订阅的status为10，否则为20，悬浮效果，以后分别写两个方法再引用
            var bookHover = function(){
                $(".viewPlace").each(function(){
                    if($(this).data("status")==10){
                        var thisView = $(this);
                        thisView.addClass("viewPlace_add");
                        thisView.hover(function(){
                            thisView.html("取消订阅");
                        },function(){
                            thisView.html("已订阅");
                        });
                    }
                })
            };
            bookHover();

            $(".viewPlace").on("click",function(){
                var l_id = $(this).data("l_id");
                var thisView = $(this);
                console.log(l_id);
                var req = {
                    url:'Homes/booked',
                    data:{
                        udid:"12",
                        token:"e661ac84b480997cbf24fe9a9bc5c9d861c19812",
                        follow:$(this).data("l_id")
                    }
                };
                $.JsonRpc(req,function(data){
                    var status = data.data.status;
                    console.log(data);
                    thisView.unbind('mouseenter').unbind('mouseleave');
                    if(status==10){
                        //订阅成功
                        thisView.html("已订阅");
                        thisView.addClass("viewPlace_add");
                        thisView.hover(function(){
                            thisView.html("取消订阅");
                        },function(){
                            thisView.html("已订阅");
                        });
                    }else if(status==20){
                        thisView.removeClass("viewPlace_add");
                        thisView.html("订阅");
                    }

                })

            })

        });


    };

    var init = function(){
        var live_more = $(".live_more"),
        back_more = $(".back_more"),
        advance_more = $(".advance_more"),
        livePageNum,
        liveListNum,
        playPageNum,
        playListNum,
        advancePageNum,
        advanceListNum,
        navIndex = $("#headerWrapper ul li a").index($(".active"));

        //首页或直播预告
        if(navIndex==0){
            livePageNum = 1;
            liveListNum = 9;
            playPageNum = 1;
            playListNum = 9;
        }else  if(navIndex==1){
            advancePageNum = 1;
            advanceListNum = 10;
            livePageNum = 1;
            liveListNum = 1;
            playPageNum = 1;
            playListNum = 6;
            getAdvanceData(advancePageNum,advanceListNum);
        }

        getLiveData(livePageNum,liveListNum,navIndex,getPlayData);

        //getPlayData(playPageNum,playListNum,navIndex);
        listMove();
        advance_more.on("click",function(){
            advancePageNum += 1;
            getAdvanceData(advancePageNum,advanceListNum);
        });

        live_more.on("click",function(){
            livePageNum += 1;
            getLiveData(livePageNum,liveListNum);
        });

        back_more.on("click",function(){
            playPageNum += 1;
            getPlayData(playPageNum,playListNum);
        });
    };
    init();
});
































