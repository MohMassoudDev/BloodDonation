

    
      <!-- start navbar -->
<nav style="direction: <?php echo $diretion ?>;" class="navbar fixed-top">
  <div class="container-fluid">
    
    <a class="navbar-brand" href="./"><?php echo $data['main_link'] ?></a>
    <div class="nav-section">
    <button id="Login" type="submit" class="btn btn-success"><?php echo $data['login'] ?><i class="bi bi-person"></i></button>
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
                <?php //echo $data['language'] ?>
                <i class="bi bi-translate"></i>
              </button>
              <ul class="dropdown-menu">
                <form action="<?php echo $_SERVER['PHP_SELF'] ;?>" method="post">
                  <li ><button  class="drop-item" id="ar" type="submit" name="ar"><?php echo $lang['Arabic']; ?></button></li>
                  <li ><button class="drop-item" id="en" type="submit" name="en"><?php echo $lang['English']; ?></button></li>
                </form>
              </ul>
            </div>
            <!--  end drop down -->
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        
      </div>
      <div class="offcanvas-body">
      <img class="nav_img" src="asset/img/donation_icon_1.png" alt="...">  

        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link" href="Register/"><?php echo $data['register']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-dismiss="offcanvas" href="#about_us"><?php echo $data['about_us']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-bs-dismiss="offcanvas" href="#about_us"><?php echo $data['spec_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login/"><?php echo $data['check_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#best_card"><?php echo $data['centers_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#carousels"><?php echo $carousel['title']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#important_information"><?php echo $important_information['title']; ?></a>
          </li>
        </ul>
        <ul class="navbar-list justify-content-end flex-grow-1 pe-3">
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="#contact"><?php echo $data['Contact']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="help.php"><?php echo $data['help']; ?></a>
          </li>
        </ul>
        <div class="head-nav">
        <div class="social-links mt-3">
          <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
      </div>
    </div>
  </div>
</nav>

<!-- end navbar -->