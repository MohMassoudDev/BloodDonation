
  
  
  <!-- start navbar -->
  <nav style="direction: <?php echo $diretion ?>;" class="navbar fixed-top">
  <div class="container-fluid">
    
    <a class="navbar-brand" href="../"><?php echo $data['back'] ?></a>
    <div class="nav-section">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
        <i class="bi bi-border-width"></i>
      </button>
    </div>
   
    <div  style="direction: <?php echo $diretion ?>;" class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <img src="../../asset/img/donation_icon_2.png" width="50" height="50" alt="">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><?php echo $data['main_link'] ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button> 
      </div>
      <div class="offcanvas-body">
      <h5><?php echo $data['hi'] . $_SESSION['Name']; ?></h5>
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link" href="../donors/"><i class='bi bi-person '></i><?php echo "  "  . $data['donors']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../checkDonation/"><i class='bi bi-clipboard '></i><?php echo "  "  . $data['check_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../centers/"><i class='bi bi-hospital '></i><?php echo "  "  .  $data['centers_for_donate']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../showEmergency/"><i class='bi bi-person-standing '></i><?php echo "  " . $data['emergency_bation']; ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../emergency/"><i class='bi bi-person-standing '></i><?php echo "  " . $data['emergency_insert']; ?></a>
          </li>
        </ul>
        <ul class="navbar-list justify-content-end flex-grow-1 pe-3">
        <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="tel: +249912345678"><?php echo $data['Contact']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="#contact" disabled><?php echo $data['social_media']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="#contact"><?php echo $data['help']; ?></a>
          </li>
          <li class="list-item">
            <a class="list-link" data-bs-dismiss="offcanvas" href="#contact"><?php echo $data['developer']; ?></a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- end navbar -->