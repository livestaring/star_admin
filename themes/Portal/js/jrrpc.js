/**
 * Created by asus on 2017/4/21.
 */

//ajax扩展
jQuery.extend({
    JsonRpc: function(url, param, successFunc, async){
        $.ajax({
            url: url,
            type:"POST",
            datatype: "JSON",
            data: param,
            async: async != false,
            success: function(obj){
                if(obj.code==300){
                    //清除浏览器缓存数据 跳转登录页面，
                    alert(obj.data.message);
                    return false;
                }
                if(typeof(obj) == "object"){
                        successFunc(obj);
                }else{
                    var response = $.parseJSON(obj);
                    successFunc(response);
                }
            },
            error:function(){
                //alert('F')
            }
        });
    }

});