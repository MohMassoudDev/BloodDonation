$(document).ready(function(){
    $('#alerts').fadeIn(1000, function (){
        $(this).fadeOut(3000);
    });


    $(".Login_form").show(1000, function(){
        $("form").fadeIn(1000);
        $(".h_login").slideUp(10, function(){
            $(".h_login").toggle(1000);
            $("p").fadeOut(500, function(){
                $(this).fadeIn(1000);
            });
            $(".input_form").fadeOut(1000, function(){
                $(this).fadeIn(1000);
            });
        });       
    });
});