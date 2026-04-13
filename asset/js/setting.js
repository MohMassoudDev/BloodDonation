$(document).ready(function(){

    $('#alerts').fadeOut(500,function(){
      $('#alerts').fadeIn(4000, function(){
        $('#alerts').hide(500);
      });
    });

    $("#btn_change_click1").click('click', function(){
        $("#title_name").hide(500);
            $("#all_names").hide(500);
                $('#btn_change_click1').hide(500);
                    $(".form_names").show(1000);
    });


    $("#btn_change_click2").click('click', function(){
        $("#title-state").hide(500);
        $("#state").hide(500);
        $('#btn_change_click2').hide(500);
        $(".form_state").show(1000);
    });
  
    $("#btn_change_click3").click('click', function(){
      $("#city_title").hide(500);
      $("#city_text").hide(500);
      $('#btn_change_click3').hide(500);
      $(".form_city").show(1000);
    });

    $("#btn_change_click4").click('click', function(){
      $("#title_address").hide(500);
      $("#address_text").hide(500);
      $('#btn_change_click4').hide(500);
      $(".form_address").show(1000);
    });

    $("#btn_change_click5").click('click', function(){
      $("#pass_text").hide(500);
      $('#btn_change_click5').hide(500);
      $(".form_password").show(1000);
    });

    $("#btn_change_click6").click('click', function(){
      $("#phone_text").hide(500);
      $('#btn_change_click6').hide(500);
      $(".form_phone").show(1000);
    });
    
  
  });