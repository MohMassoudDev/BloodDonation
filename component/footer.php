
<!-- start footer -->
<div id="footer" class="footer">
    <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-4 col-sm-4">
            <div class="logo_footer">
              <img src="asset/img/donation_icon_2.png" alt="Image Logo">
              <h5><?php echo $data['main_link']; ?></h5>
            </div>
            <div id="footer_body" class="footer_body" style="text-align: <?php echo $text_align ?>;">
                <div class="container">
                  <div class="row">
                    <div class="col">
                      <ul>
                        <li><a href="login/"><?php echo $data['login']; ?></a></li>
                        <li><a href="Register/"><?php echo $data['register']; ?></a></li>
                        <li><a href=""><?php echo $data["emergency_bation"]; ?></a></li>
                      </ul>
                    </div>
                    <div class="col">
                      <ul>                       
                         <li><a href="/#about_us"><?php echo $data['about_us']; ?></a></li>
                        <li><a href="help.php"><?php echo $data["help"]; ?></a></li>
                        <li><a href=""><?php echo $data["Contact"]; ?></a></li>
                      </ul>
                    </div>
                    <div class="col">
                      <ul>
                        <li><a href="<?php echo 'loginDashboard/'; ?>"><?php echo $data["centers_for_donate"]; ?></a></li>
                        <li><a href=""><?php echo $data["social_media"]; ?></a></li>
                        <li><a href=""><?php echo $data['developer']; ?></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </div>
        <div class="row">
            <div class="col">
              <h6> Designed By : Eng.Mohammed A. Massoud ,Copyright © 2024 - <?php echo date("Y") . " Ltd. جميع الحقوق محفوظة." . $data['main_link'] ;?></h6>
            </div>
        </div>
    </div>
</div>
<!-- end footer -->