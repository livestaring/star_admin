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
    //Live_Wrapper.hide();
    layui.use('layer', function(){
        var layer = layui.layer;
        layer.ready(function(){
            //var load_index = layer.load(0,{shade: [0.2, '#333']});

    var layer_pay_index;
    //付费观看直播
    var viewLive = function(that){
        var live_url = $(that).data("live_url"),
            l_channel = $(that).data("l_channel"),
            s_price = $(that).data("s_price")*100/100;

        var pay_info_html =
            '<div class="pay_info_wra">'+
            '<span class="close_btn fr"></span>'+
            '<h4 class="LB_num">'+s_price+'</h4>'+
            '<p class="LB_tip">观看直播将消耗你'+s_price+'L币</p>'+
            '<p class="balance_acc">账户余额：'+localStorage.u_balance+'L币</p>'+
            '<a class="view_btn" href="javascript:void(0)">确认观看</a>'+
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
            if(s_price>localStorage.u_balance){
                $(".view_btn").html("去充值");
                window.location.href = "../recharge/index.html"
            }else {
                $(".view_btn").html("确认观看");
                $(".view_btn").on("click",function(){
                    //  支付观看直播
                    var live_param = {
                        url:'Homes/payment',
                        data:{
                            channel: l_channel,
                            price: s_price
                        }
                    };

                    //解决拦截弹出式窗口  将window.open()放在click事件中
                    var newWin = window.open();
                    $.JsonRpc(live_param,function(data){
                        if(data.code==200){
                            localStorage.u_balance = data.data.u_balance;
                            layer.close(layer_pay_index);
                            newWin.location = live_url;
                        }
                    });
                });
            }


            $(".close_btn").on("click",function(){
                layer.close(layer_pay_index);
            });
        });
    };
    Live_Wrapper.on("click",".livingBox .listPic",function(){
        viewLive($(this));
    });
    function addStar (){
        $(".add_star_btn").off("click").on("click",function(){
            var btn_now = $(this);
            if(btn_now.hasClass("ajaxDisable")){
                console.log("操作频繁，无效点击");
                return false;
            }else {
                btn_now.addClass("ajaxDisable");
            }
            var shout_param = {
                url:'Gifts/bright',
                data:{
                    shout:$(this).data("s_id")
                }
            };
            //=================================================================================================
            var exchange_content =
                '<div id="exchange_wrap">'+
                '<div class="title">亲，你的 <span class="tips">50次</span>免费加星机会已用光 <span class="close_btn fr"></span></div>'+
                '<p class="cite">L币兑换加星机会</p>'+
                '<ul class="call_gift_wrap clearfix">'+
                '</ul>'+
                '<span class="exchange_btn">立即兑换</span>'+
                '<div class="bot">'+
                '<p class="balance_wrap">账户余额： <span>'+localStorage.u_balance+'</span>L币</p><a href="'+url_r+'" class="recharge_btn">充值</a>'+
                '</div>'+
                '</div>';

            $.JsonRpc(shout_param,function(data){
                btn_now.removeClass("ajaxDisable");
                if(data.code==400){
                    //alert(data.data.message);
                    //呼唤明星兑换礼物
                    //Gifts/giftList
                    layui.use('layer', function(){
                        var layer = layui.layer;
                        layer.ready(function(){
                            var index = layer.open({
                                id:"layer_exchange",
                                type: 1,
                                title: false,
                                closeBtn: 0,
                                shadeClose: false, //开启遮罩关闭
                                area: ['560px', ''],
                                skin: 'layui-layer-molv',
                                content: exchange_content,
                                resize:false,
                                offset:'150px'
                            });
                            //  layer.close(index);
                            //  console.log(index);
                            $("#exchange_wrap .close_btn").on("click",function(){
                                layer.close(index);
                            });
                            var call_gift_wrap = $(".call_gift_wrap");
                            var gift_param = {
                                url:'Gifts/giftList',
                                data:{
                                    type:250
                                }
                            };
                            $.JsonRpc(gift_param,function(result){
                                result = result.data.list;
                                var tpl="";
                                $.each(result,function(k){
                                    var li_text = result[k].c_name.split("LB");
                                    tpl +=
                                        '<li data-cid="'+result[k].cid+'" data-value="'+result[k].c_sort+'" class="call_gift_item fl">'+
                                        '<span class="call_time">'+li_text[1]+'</span>'+
                                        '<span class="exchange_money">'+li_text[0]+'L币</span>'+
                                        '</li>';
                                });
                                call_gift_wrap.html(tpl);

                                $(".call_gift_item").on('click',function(){
                                    $(this).addClass("active").siblings("li").removeClass("active");
                                });
                                /*  $(".call_gift_item").on('hover',function(){
                                 $(this).addClass("active");
                                 },function(){
                                 $(this).removeClass("active");
                                 });*/
                                $(".exchange_btn").off("click").on('click',function(){
                                    var exchange_btn_now = $(this);
                                    if(exchange_btn_now.hasClass("ajaxDisable")){
                                        return false;
                                    }
                                    exchange_btn_now.addClass("ajaxDisable");
                                    if(!$(".call_gift_wrap").children(".active")[0]){
                                        layer.alert('请先选择购买次数', {title:false,closeBtn:0,offset:'200px'}, function(index1){
                                            layer.close(index1);
                                            exchange_btn_now.removeClass("ajaxDisable");
                                            return false;
                                        });
                                    }
                                    if(localStorage.u_balance<call_gift_wrap.children(".active").data("value")){
                                        layer.alert('L币不足，请点击充值', {title:false,closeBtn:0,offset:'200px'}, function(index2){
                                            layer.close(index2);
                                            exchange_btn_now.removeClass("ajaxDisable");
                                            return false;
                                        });
                                    }
                                    var exchange_param = {
                                        url:'Recharges/pay',
                                        data:{
                                            type:40,
                                            cid:call_gift_wrap.children(".active").data("cid"),
                                            amount:call_gift_wrap.children(".active").data("value")
                                        }
                                    };
                                    $.JsonRpc(exchange_param,function(data){
                                        console.log(data);
                                        if(data.code==200){
                                            //layer.close(index);
                                            layer.closeAll();
                                            layer.alert(data.data.message,{title:false,closeBtn:0,offset:'150px'}, function(index3){
                                                var u_balance_new = iService.accSub(localStorage.u_balance,call_gift_wrap.children(".active").data("value"));
                                                localStorage.u_balance = u_balance_new;
                                                $(".balance_wrap span").html(u_balance_new);
                                                exchange_btn_now.removeClass("ajaxDisable");
                                                layer.close(index3);
                                                return false;
                                            });
                                        }
                                    });
                                });
                            });
                        });
                    });
                }else if(data.code==200){
                    var s_number_wrap = btn_now.parents(".call_item").find(".s_number");
                    var add_num = btn_now.parents(".call_item").find(".add_num");
                    data = data.data;
                    var time_total;
                    if(data.status == 10){
                        time_total = data.number;
                        s_number_wrap.html(time_total);
                        add_num.html("+&nbsp;"+data.num);
                        layui.use('layer', function(){
                            var layer = layui.layer;
                            layer.ready(function(){
                                layer.msg('加星成功',{icon: 1,offset:'150px',time: 2*1000,shadeClose: false});
                            })
                        });
                    }else if(data.status == 20){
                        /* time_rest = data.number; //剩余次数
                         alert(data.message+"剩余次数："+time_rest);
                         s_number_wrap.html(parseInt(s_number_wrap.html())-1);*/
                    }
                }
            });
        });
    }

    var living_box = $(".livingBox"),
        call_box = $(".callBox"),
        back_box = $(".backBox"),
        live_more = $(".live_more"),
        call_more = $(".call_more"),
        back_more = $(".back_more"),
        load_mark = $(".layui-flow-more"),
        live_null_html = '<div class="null-tips"><a href="javascript:;"><i>当前没有明星直播！</i></a></div>',
        call_null_html = '<div class="null-tips"><a href="javascript:;"><i>当前没有明星！</i></a></div>',
        back_null_html = '<div class="null-tips"><a href="javascript:;"><i>当前没有回放！</i></a></div>';

    var getHomeData = function(){
        var param = {
            url:'Homes/homeList',
            data:{
                page:'1',
                live:'9',
                advance:'0',
                play:'9',
                shout:'6'
            }
        };

        $.JsonRpc(param,function(data) {
            console.log(data);
            var live_data = data.data.live,
                shout_data = data.data.shout,
                playback_data = data.data.play,
                advance_data = data.data.advance;
                //live_data.num =0;
            if(!live_data.num){
                live_more.html("已经加载全部").addClass("disabled");
                living_box.html(live_null_html);
            }else {
                var tpl_live = "";
                var live_num= live_data.num;
                var live_list = live_data.list;
                var liveNowPage = live_data.page;
                if(Math.ceil(live_num/live_list.length)==liveNowPage){
                    live_more.html("已经加载全部").addClass("disabled");
                }else {
                    live_more.html("加载更多");
                }
                $.each(live_list,function(i){
                    tpl_live += pushLiveHtml(live_list,i,liveNowPage);
                });
                load_mark.eq(0).before(tpl_live);
                listMove();
                load_mark.eq(0).hide();
            }
            if(!shout_data.num){
                call_more.html("已经加载全部").addClass("disabled");
                call_box.html(call_null_html);
            }else {
                var tpl_call = "";
                var call_num= shout_data.num;
                var call_list = shout_data.list;
                var callNowPage = shout_data.page;
                if(Math.ceil(call_num/call_list.length)==callNowPage){
                    call_more.html("已经加载全部").addClass("disabled");
                }else {
                    call_more.html("加载更多");
                }
                $.each(call_list,function(i){
                    tpl_call += pushCallHtml(call_list,i,callNowPage);
                });
                load_mark.eq(1).before(tpl_call);
                addStar();
                load_mark.eq(1).hide();
            }
            if(!playback_data.num){
                back_more.html("已经加载全部").addClass("disabled");
                back_box.html(back_null_html);
            }else {
                var tpl_back = "";
                var back_num= playback_data.num;
                var back_list = playback_data.list;
                var backNowPage = playback_data.page;
                if(Math.ceil(back_num/back_list.length)==backNowPage){
                    back_more.html("已经加载全部").addClass("disabled");
                }else {
                    back_more.html("加载更多");
                }
                $.each(back_list,function(i){
                    tpl_back += pushBackHtml(back_list,i,backNowPage);
                });
                load_mark.eq(2).before(tpl_back);
                listMove();
                load_mark.eq(2).hide();
            }
        });
    };


    function pushLiveHtml(list_data,i){
        var liveTime = String(list_data[i].l_createtime).split(":");
        var live_html =
            '<div class="listBox">'+
            '<div class="listPic"  data-l_channel = "'+list_data[i].l_channel+'" data-s_price="'+list_data[i].s_price+'"  data-live_url="../Live/living?roomid='+list_data[i].l_channel+'&suid='+list_data[i].l_udid+'">'+
            '<a href="javascript:void(0)">'+
            '<img src="'+list_data[i].s_image+'" alt="">'+
            '<p class="time">已开播'+liveTime[0]+'小时'+liveTime[1]+'分</p>'+
            '<span class="play_layer"><i></i></span>'+
            '</a>'+
            '</div>'+
            '<div class="list_user_info clearfix">'+
            '<span class="fl list_user_name">'+list_data[i].s_name+'</span>'+
            '<p class="fr num">'+
            '<span>'+list_data[i].l_click+'</span>'+
            '<i></i>'+
            '</p>'+
            '</div>'+
            '</div>';
        return live_html;
    }
    function pushCallHtml(list_data,i,nowPage){
        var call_html =
            '<div class="call_item clearfix">'+
            '<i class="rank_num fl">'+((nowPage-1)*6+i+1)+'</i>'+
            '<img class="fl" src="'+list_data[i].s_image+'" alt="">'+
            '<div class="info fl">'+
            '<h3>'+list_data[i].s_name+'</h3>'+
            '<p>'+
            '<i class="ic_l_star"></i><span class="s_number">'+list_data[i].s_number+'</span>'+
            '<span><span class="num s_comment">'+list_data[i].s_comment+'</span>留言</span>'+
            '</p>'+
            '</div>'+
            '<div class="fr add_star_wrap">'+
            '<span data-s_id = "'+list_data[i].sid+'" class="add_star_btn">加星</span>'+
            '<p>已为Ta<span class="add_num">+&nbsp;<b>'+list_data[i].num+'</b></span><i class="ic_g_star"></i></p>'+
            '</div>'+
            '</div>';
        return call_html;
    }
    function pushBackHtml(list_data,i){
        var back_html =
            '<div class="listBox">'+
            '<div class="listPic" data-l_channel = "'+list_data[i].l_channel+'" data-s_price="'+list_data[i].s_price+'"  data-back_url="../playback/index?roomid='+list_data[i].l_channel+'&suid='+list_data[i].l_udid+'">'+
            '<a href="../playback/index?roomid='+list_data[i].l_channel+'&suid='+list_data[i].l_udid+'">'+
            '<img src="'+list_data[i].s_image+'" alt="">'+
            '<p class="time">回放</p>'+
            '<span class="play_layer"><i></i></span>'+
            '</a>'+
            '</div>'+
            '<div class="list_user_info clearfix">'+
            '<span class="fl list_user_name">'+list_data[i].s_name+'</span>'+
            '<p class="fr num">'+
            '<span>'+list_data[i].l_viewing+'</span>'+
            '<i></i>'+
            '</p>'+
            '</div>'+
            '</div>';
        return back_html;
    }

    //点击加载更多获取列表数据  start
    function getListData(list_now,index){
        var param = {
            url:list_now.interface_now,
            data:{
                page:list_now.page_now,
                amount:list_now.amount
            }
        };
        load_mark.eq(index).show();
        $.JsonRpc(param,function(data) {
            //list_now.pushData(data.data);
            var amount = data.content.amount;
            data = data.data;
            var tpl_now = "";
            var list_num= data.num;
            var list_data = data.list;
            var nowPage = data.page;
            if(Math.ceil(list_num/data.list.length)==nowPage){
                list_now.btn_more.html("已经加载全部").addClass("disabled");
            }else {
                list_now.btn_more.html("加载更多");
            }
            $.each(list_data,function(i){
                tpl_now += list_now.pushHtml(list_data,i,nowPage);
            });
            load_mark.eq(index).before(tpl_now);
            if(index!=1){
                listMove();
            }else {
                addStar();
            }
            load_mark.eq(index).hide();
            if(data.page==Math.ceil(data.num/amount)){
                list_now.btn_more.html("已经加载全部").addClass("disabled");
            }
        });
    }
    var arr_home_init = [
        {
            btn_more:live_more,
            page_now:1,
            amount:9,
            interface_now:"Homes/liveList",
            getData:getListData,
            pushHtml:pushLiveHtml
        },
        {
            btn_more:call_more,
            page_now:1,
            amount:6,
            interface_now:"Homes/shoutList",
            getData:getListData,
            pushHtml:pushCallHtml

        },
        {
            btn_more:back_more,
            page_now:1,
            amount:9,
            interface_now:"Homes/playBackList",
            getData:getListData,
            pushHtml:pushBackHtml
        }
    ];
    $.each(arr_home_init,function(i){
        arr_home_init[i].btn_more.on("click",function(){
            if(!$(this).hasClass("disabled")){
                arr_home_init[i].page_now +=1;
                getListData(arr_home_init[i],i);
            }else{
                return false;
            }
        });
    });
    //点击加载更多获取列表数据  end

    getHomeData();













   /* var getLiveData = function(pageNum,ListNum,navIndex,callback){
        //var url = 'http://192.168.1.111:8080/v002/Homes/homeList';
        var param = {
            url:'Homes/homeList',
            data:{
              /!*  udid:'12',
                token:'e661ac84b480997cbf24fe9a9bc5c9d861c19812',*!/
                page:pageNum,
                live:ListNum,
                advance:'9',
                play:'9',
                shout:'12'
            }
        };

        $.JsonRpc(param,function(data){
            console.log(data);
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
                        '<li data-l_channel = "'+liveData[i].l_channel+'" data-s_price="'+liveData[i].s_price+'" data-live_url="../Live/living?roomid='+liveData[i].l_channel+'&suid='+liveData[i].l_udid+'">'+
                        '<a href="javascript:void(0)">'+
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
                        '<div class="listPic"  data-l_channel = "'+liveData[i].l_channel+'" data-s_price="'+liveData[i].s_price+'"  data-live_url="../Live/living?roomid='+liveData[i].l_channel+'&suid='+liveData[i].l_udid+'">'+
                        '<a href="javascript:void(0)">'+
                        '<img src="'+liveData[i].s_image+'" alt="">'+
                        '<p class="time">已开播'+liveTime[0]+'小时'+liveTime[1]+'分</p>'+
                        '<span class="play_layer"><i></i></span>'+
                        '</a>'+
                        '</div>'+
                        '<div class="list_user_info clearfix">'+
                        '<span class="fl list_user_name">'+liveData[i].s_name+'</span>'+
                        '<p class="fr num">'+
                        '<span>'+liveData[i].l_click+'</span>'+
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
                        //getLiveData(nowPage,ListNum,navIndex);
                    }
                });
                $(".liveTitle .page_prev").on("click",function(){
                    if(nowPage <= 1){
                        return false;
                    }else {
                        $(".livingWrapper li").remove();
                        console.log(1);
                        nowPage -= 1;
                        //getLiveData(nowPage,ListNum,navIndex);
                    }
                });
            };
            getLivePage();

            //$(liveHtml).appendTo(".livingBox");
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
            //console.log(callDataArray);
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
                        '<span data-s_id = "'+callDataArray[i].sid+'" class="add_star_btn">加星</span>'+
                        '<p>已为Ta<span class="add_num">+&nbsp;<b>'+callDataArray[i].num+'</b></span><i class="ic_g_star"></i></p>'+
                        '</div>'+
                        '</div>';
                }
                $(tpl).appendTo(".callBox");
                $(".add_star_btn").off("click").on("click",function(){
                    var btn_now = $(this);
                    if(btn_now.hasClass("ajaxDisable")){
                        console.log("操作频繁，无效点击");
                        return false;
                    }else {
                        btn_now.addClass("ajaxDisable");
                    }
                    var shout_param = {
                        url:'Gifts/bright',
                        data:{
                            shout:$(this).data("s_id")
                        }
                    };
                    //=================================================================================================
                    var exchange_content =
                        '<div id="exchange_wrap">'+
                        '<div class="title">亲，你的 <span class="tips">50次</span>免费加星机会已用光 <span class="close_btn fr"></span></div>'+
                        '<p class="cite">L币兑换加星机会</p>'+
                        '<ul class="call_gift_wrap clearfix">'+
                        '</ul>'+
                        '<span class="exchange_btn">立即兑换</span>'+
                        '<div class="bot">'+
                            '<p class="balance_wrap">账户余额： <span>'+localStorage.u_balance+'</span>L币</p><a href="'+url_r+'" class="recharge_btn">充值</a>'+
                        '</div>'+
                        '</div>';

                    $.JsonRpc(shout_param,function(data){
                        btn_now.removeClass("ajaxDisable");
                        if(data.code==400){
                            //alert(data.data.message);
                            //呼唤明星兑换礼物
                            //Gifts/giftList
                            layui.use('layer', function(){
                                var layer = layui.layer;
                                layer.ready(function(){
                                    var index = layer.open({
                                        id:"layer_exchange",
                                        type: 1,
                                        title: false,
                                        closeBtn: 0,
                                        shadeClose: false, //开启遮罩关闭
                                        area: ['560px', ''],
                                        skin: 'layui-layer-molv',
                                        content: exchange_content,
                                        resize:false,
                                        offset:'150px'
                                    });
                                    //  layer.close(index);
                                    //  console.log(index);
                                    $("#exchange_wrap .close_btn").on("click",function(){
                                        layer.close(index);
                                    });
                                    var call_gift_wrap = $(".call_gift_wrap");
                                    var gift_param = {
                                        url:'Gifts/giftList',
                                        data:{
                                            type:250
                                        }
                                    };
                                    $.JsonRpc(gift_param,function(result){
                                        result = result.data.list;
                                        var tpl="";
                                        $.each(result,function(k){
                                            var li_text = result[k].c_name.split("LB");
                                            tpl +=
                                                '<li data-cid="'+result[k].cid+'" data-value="'+result[k].c_sort+'" class="call_gift_item fl">'+
                                                '<span class="call_time">'+li_text[1]+'</span>'+
                                                '<span class="exchange_money">'+li_text[0]+'L币</span>'+
                                                '</li>';
                                        });
                                        call_gift_wrap.html(tpl);

                                        $(".call_gift_item").on('click',function(){
                                            $(this).addClass("active").siblings("li").removeClass("active");
                                        });
                                        /!*  $(".call_gift_item").on('hover',function(){
                                         $(this).addClass("active");
                                         },function(){
                                         $(this).removeClass("active");
                                         });*!/
                                        $(".exchange_btn").off("click").on('click',function(){
                                            var exchange_btn_now = $(this);
                                            if(exchange_btn_now.hasClass("ajaxDisable")){
                                                return false;
                                            }
                                            exchange_btn_now.addClass("ajaxDisable");
                                            if(!$(".call_gift_wrap").children(".active")[0]){
                                                layer.alert('请先选择购买次数', {title:false,closeBtn:0,offset:'200px'}, function(index1){
                                                    layer.close(index1);
                                                    exchange_btn_now.removeClass("ajaxDisable");
                                                    return false;
                                                });
                                            }
                                            if(localStorage.u_balance<call_gift_wrap.children(".active").data("value")){
                                                layer.alert('L币不足，请点击充值', {title:false,closeBtn:0,offset:'200px'}, function(index2){
                                                    layer.close(index2);
                                                    exchange_btn_now.removeClass("ajaxDisable");
                                                    return false;
                                                });
                                            }
                                            var exchange_param = {
                                                url:'Recharges/pay',
                                                data:{
                                                    type:40,
                                                    cid:call_gift_wrap.children(".active").data("cid"),
                                                    amount:call_gift_wrap.children(".active").data("value")
                                                }
                                            };
                                            $.JsonRpc(exchange_param,function(data){
                                                console.log(data);
                                                if(data.code==200){
                                                    //layer.close(index);
                                                    layer.closeAll();
                                                    layer.alert(data.data.message,{title:false,closeBtn:0,offset:'150px'}, function(index3){
                                                        var u_balance_new = iService.accSub(localStorage.u_balance,call_gift_wrap.children(".active").data("value"));
                                                        localStorage.u_balance = u_balance_new;
                                                        $(".balance_wrap span").html(u_balance_new);
                                                        exchange_btn_now.removeClass("ajaxDisable");
                                                        layer.close(index3);
                                                        return false;
                                                    });
                                                }
                                            });
                                        });
                                    });
                                });
                            });
                        }else if(data.code==200){
                            var s_number_wrap = btn_now.parents(".call_item").find(".s_number");
                            var add_num = btn_now.parents(".call_item").find(".add_num");
                            data = data.data;
                            var time_total;
                            if(data.status == 10){
                                time_total = data.number;
                                s_number_wrap.html(time_total);
                                add_num.html("+&nbsp;"+data.num);
                                layui.use('layer', function(){
                                    var layer = layui.layer;
                                    layer.ready(function(){
                                        layer.msg('加星成功',{icon: 1,offset:'150px',time: 2*1000,shadeClose: false});
                                    })
                                });
                            }else if(data.status == 20){
                                /!* time_rest = data.number; //剩余次数
                                 alert(data.message+"剩余次数："+time_rest);
                                 s_number_wrap.html(parseInt(s_number_wrap.html())-1);*!/
                            }
                        }
                    });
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
            //console.log(data);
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
                        '<div class="listPic" data-l_channel = "'+playData[i].l_channel+'" data-s_price="'+playData[i].s_price+'"  data-back_url="../playback/index?roomid='+playData[i].l_channel+'&suid='+playData[i].l_udid+'">'+
                        '<a href="../playback/index?roomid='+playData[i].l_channel+'&suid='+playData[i].l_udid+'">'+
                        '<img src="'+playData[i].s_image+'" alt="">'+
                        '<p class="time">回放</p>'+
                        '<span class="play_layer"><i></i></span>'+
                        '</a>'+
                        '</div>'+
                        '<div class="list_user_info clearfix">'+
                        '<span class="fl list_user_name">'+playData[i].s_name+'</span>'+
                        '<p class="fr num">'+
                        '<span>'+playData[i].l_viewing+'</span>'+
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
            $(playHtml).appendTo(".backBox");
            listMove();
            if(callback&&navIndex==0){
                var pageNum=1,ListNum=6;
                callback(pageNum,ListNum,navIndex);
            }
            //$(".layui-flow-more").hide();
            Live_Wrapper.show();
            /!*layer.close(load_index);
            Live_Wrapper.show();*!/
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
            //console.log(result);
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
            liveListNum = 6;
            playPageNum = 1;
            playListNum = 6;
            getAdvanceData(advancePageNum,advanceListNum);
        }

        //getLiveData(livePageNum,liveListNum,navIndex,getPlayData);

        //getPlayData(playPageNum,playListNum,navIndex);
        listMove();
        advance_more.on("click",function(){
            advancePageNum += 1;
            getAdvanceData(advancePageNum,advanceListNum);
        });

        /!*live_more.on("click",function(){
            livePageNum += 1;
            getLiveData(livePageNum,liveListNum);
        });*!/

        back_more.on("click",function(){
            playPageNum += 1;
            getPlayData(playPageNum,playListNum);
        });
    };
    init();*/



        });

    });

//    layer_end

});
































