
  
  
  <!-- start navbar -->
  <nav style="direction: <?php echo $diretion ?>;" class="navbar fixed-top">
  <div class="container-fluid">
  <a class="navbar-brand" href="../main"><?php echo $data['main_link'] ?></a>

    <div class="nav-section">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <i class="bi bi-border-width"></i>
      </button>
    </div>
   
    <div  style="direction: <?php echo $diretion ?>;" class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><?php echo $data['main_link'] ?></h5>
        <div class="lang">
            <!-- drop down -->
            <div class="dropdown">
              <button class="btn-lang dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-epanded="false">
                <i class="bi bi-translate"></i>
              </button>
              <ul class="dropdown-menu">
                <form action="<?php echo $_SERVER['PHP_SELF'] ;?>" method="POST">
                  <li><button class="drop-item"  id="ar" type="submit" name="ar"><?php echo $lang['Arabic']; ?></button></li>
                </form>
                <form action="<?php echo $_SERVER['PHP_SELF'] ;?>" method="POST">
                  <li><button class="drop-item" id="en" type="submit" name="en"><?php echo $lang['English']; ?></button></li>
                </form> 
              </ul>
  
            </div>
            <!--  end drop down -->
        </div>
        <div class="acount">
          <div class="dropdown">
              <button class="btn-lang dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-epanded="false">
                <i class="bi bi-person-fill"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-left">
                <li style="text-align: <?php echo $text_align ?>;">
                    <a href="../main/profile/" class="dropdown-item"><i class="bi bi-person-fill"></i><?php echo " " . $Acount['profile']; ?></a>
                </li>
                <li style="text-align: <?php echo $text_align ?>;">
                    <a href="../main/setting/" class="dropdown-item"><i class="bi bi-gear-fill"></i><?php echo " " . $Acount['setting']; ?></a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li style="text-align: <?php echo $text_align ?>;">
                    <a href="../script/log_out.php" class="dropdown-item" ><i class="bi bi-door-open-fill"></i><?php echo " " . $Acount['log_out']; ?></a>
                </li>
              </ul>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        
      </div>
      <div class="offcanvas-body">
      <h5><?php echo $data['hi'] . $_SESSION['Name']; ?></h5>
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link" href="donors/"><i class='bi bi-person '></i><?php echo "  "  . $data['donors']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="checkDonation/"><i class='bi bi-clipboard '></i><?php echo "  "  . $data['check_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="centers/"><i class='bi bi-hospital '></i><?php echo "  "  .  $data['centers_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="showEmergency/"><i class='bi bi-person-standing '></i><?php echo "  " . $data['emergency_bation']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="emergency/"><i class='bi bi-person-standing '></i><?php echo "  " . $data['emergency_insert']; ?></a>
          </li>
        </ul>
        <ul class="navbar-list justify-content-end flex-grow-1 pe-3">
        <li class="list-item">
            <a class="list-link" href="tel:+249<?php echo "123456789" ?>"><?php echo $data['Contact']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="help/"><?php echo $data['help']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="#contact"><?php echo $data['developer']; ?></a>
          </li>
        </ul>
        <div class="head-nav">
        <div class="social-links mt-3">
          <a href="#" target="_blank" class="twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
      </div>
    </div>
  </div>
</nav>

<!-- end navbar -->