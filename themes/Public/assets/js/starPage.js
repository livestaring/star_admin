/**
 * Created by asus on 2017/5/8.
 */

//明星主页

$(function(){

    layui.use('element', function(){
        var element = layui.element();
        //一些事件监听
        element.on('tab(tab_star)', function(data){
            console.log(data);
        });
        element.on('tab(tab_gift)', function(data){
            console.log(data);
        });


    });


});