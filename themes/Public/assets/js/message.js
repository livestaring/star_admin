/**
 * Created by asus on 2017/5/4.
 */


    //消息列表
    $(function(){
        var ms_content = $(".ms_content");
        var param = {
            url:'Messages/center'
        };
        $.JsonRpc(param,function(obj){
            var data = obj.data;
            var ms_title =$(".ms_title");

            if(data.bulletin.list.length>0){
                ms_content.eq(0).html(data.bulletin.list[0].b_title);
            }

            if(data.obtain.list.length>0){

                if(data.obtain.list[0].o_type==10){
                    ms_content.eq(1).html(data.obtain.list[0].u_nickname+"送了你一个"+data.obtain.list[0].o_money+"元的红包");

                }else if(data.obtain.list[0].o_type==20){
                    ms_content.eq(1).html(data.obtain.list[0].u_nickname+"送了你一个"+data.obtain.list[0].g_name);
                }
            }

            if(data.private.list.length>0){
                ms_content.eq(2).html(data.private.list[0].m_title);
            }
            if(data.stay.list.length>0){
                ms_content.eq(3).html(data.stay.list[0].m_title);
            }
            //data.bulletin.list[0].b_title
        },false);


        //评论列表
        var req = {
            url:'Circles/comList',
            data:{}
        };

        $.JsonRpc(req,function(obj){
            var data = obj.data;
            console.log(data);
            if(data.num>0){
                ms_content.eq(1).html(data.list[0].u_nickname+"回复了你");
            }
        });



    });



