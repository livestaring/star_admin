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

    var getLiveData = function(pageNum,ListNum){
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
            var result = data;
            var liveHtml = "";
            var liveData = result.data.live.list;
            if(liveData.length==0){
                $(".live_more").html("已经加载全部");
            }else {
                $(".live_more").html("加载更多");
            }
            $.each(liveData,function(i){
                var liveTime = String(liveData[i].l_createtime).split(":");
                liveHtml +=
                    '<div class="listBox">'+
                    '<div class="listPic">'+
                    '<a href="#">'+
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
            });
            $(liveHtml).appendTo(".livingBox ");
            listMove();
        });

    };

    var getPlayData = function(pageNum,ListNum){

        var param = {
            url:'Homes/homeList',
            data:{
                page:pageNum,
                play:ListNum
            }
        };

        $.JsonRpc(param,function(data){
            console.log(data);
            var result = data;
            var liveHtml = "";
            var playHtml = "";
            if(result.code=="300"){
                //清除浏览器缓存数据 跳转登录页面，
                alert(result.data.message);
                return false;
            }
            var playData = result.data.play.list;

            if(playData.length==0){
                $(".back_more").html("已经加载全部");
            }else {
                $(".back_more").html("加载更多");
            }

            $.each(playData,function(i){
                //var liveTime = String(liveData[i].l_createtime).split(":");
                playHtml +=
                    '<div class="listBox">'+
                    '<div class="listPic">'+
                    '<a href="#">'+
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
            });
            $(playHtml).appendTo(".backBox ");
            listMove();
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

        /*var url = 'http://192.168.1.111:8080/v002/Homes/advanceList';
        var param = {
            udid:'12',
            token:'e661ac84b480997cbf24fe9a9bc5c9d861c19812',
            page:advancePageNum,
            amount:'10'
        };*/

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

                timeHtml +=
                    '<li>'+
                        '<span class="month">'+liveDate+'</span>'+
                        '<i></i>'+
                        '<span class="week">'+week+'</span>'+
                    '</li>';
                advanceHtml +=
                    '<li>'+
                    '<span class="fl time">'+result[i].l_startime+'</span>'+
                    '<img class="fl starImg" src="'+result[i].s_image+'" alt="头像">'+
                    '<div class="fl txtInfo">'+
                    '<h4 class="">'+result[i].s_name+'</h4>'+
                    '<span class="fl">'+result[i].l_booked+'人已订阅</span>'+
                    '<span class="fl"><img src="" alt="">红包</span>'+
                    '<span class="fl"><img src="" alt="">礼品</span>'+
                    '</div>'+
                    '<span class="fr viewPlace" data-l_id="'+result[i].l_id+'">'+booked+'</span>'+
                    '</li>';
            });

            $(timeHtml).appendTo($(".advanceWrapper .timeLine"));
            $(advanceHtml).appendTo($(".advanceWrapper .advanceList"));

            var advance_more = $(".advance_more");

            if(advanceNum<=param.advance||advanceNum<=$(".advanceList li").length){
                advance_more.html("更多预告敬请期待");
            }else {
                advance_more.html("加载更多");
            }

            $(".viewPlace").on("click",function(){
                var l_id = $(this).data("l_id");
                var thisView = $(this);
                console.log(l_id);

                var view_url = "http://192.168.1.111:8080/v002/Homes/booked";
                var req = {
                    udid:"12",
                    token:"e661ac84b480997cbf24fe9a9bc5c9d861c19812",
                    follow:$(this).data("l_id")
                };
                $.JsonRpc(view_url,req,function(data){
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
            liveListNum = 5;
            playPageNum = 1;
            playListNum = 6;
            getAdvanceData(advancePageNum,advanceListNum);
        }

        getLiveData(livePageNum,liveListNum);
        getPlayData(playPageNum,playListNum);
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


//直播预告































