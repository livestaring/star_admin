/**
 * Created by asus on 2017/4/21.
 */

$.fn.extend({
    animateCss: function (animationName) {
        var animationEnd = 'webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend';
        this.addClass('animated ' + animationName).one(animationEnd, function() {
            $(this).removeClass('animated ' + animationName);
        });
    }
});

jQuery.extend({

    //ajax扩展
    JsonRpc: function(param, successFunc, async){
      /*  param.data.udid="12";
        param.data.token='e661ac84b480997cbf24fe9a9bc5c9d861c19812';
        */
        var param_c = {
                udid:'12',
                token:'e661ac84b480997cbf24fe9a9bc5c9d861c19812'
        };
        param = {
            url: param.url,
            data: $.extend(param.data, param_c)
        };

        //$.extend(param.data,param_c);
        console.log(param);

        $.ajax({
            type:"post",
            url:'index/postData',
            //url: 'http://www.baidu.com',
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
