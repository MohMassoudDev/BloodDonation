$(function(){    

    "use strict";

    $(window).on("scroll", function(){
        var sc = $(window).scrollTop();

        // console.log(sc);
        // show button up 
        if (sc > 560) {
            $("#button_up").fadeIn(500);
        } else {
            $("#button_up").fadeOut(500);
        }

        if (sc > 50) {
            $(".head img").fadeOut(500);
            $(".head h1").fadeOut(500);

        } else {
            $(".head img").fadeIn(500);
            $(".head h1").fadeIn(500);

        }

    });    

});
