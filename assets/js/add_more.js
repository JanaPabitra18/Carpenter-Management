$(document).ready(function(){

    //group add limit

    var maxGroup = 1000;
    //add more fields group

    $(".add_button").click(function(){

        if($('body').find('.field_wrapper').length < maxGroup){
            var fieldHTML = $('.field_wrapper_copy').html();

            $('body').find('.add_here:last').before(fieldHTML);
			var cntMain=document.getElementsByClassName("rate_cal").length-2;
			var list = document.getElementsByClassName("rate_cal")[cntMain];
    		$(list.getElementsByClassName("select2")[0]).select2();
    		$(list.getElementsByClassName("select2")[2]).select2();
        }else{

            alert('Maximum '+maxGroup+' groups are allowed.');

        }

    });


    //add more fields group

    //remove fields group
    $("body").on("click",".remove_button",function(){ 
        $(this).parents(".remove_this").remove();
    });

});
