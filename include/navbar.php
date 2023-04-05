<div style="background-color: black;">
  <div class="container">
    <div id="google_translate_element" class="g-lang"></div>
  </div>
</div>
<header id="header">
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light">
      <div class="navbar-top">
        <div class="d-flex justify-content-between align-items-center">
          <ul class="navbar-top-left-menu">
            <li class="nav-item">
              <a href="about.php" class="nav-link">About Us</a>
            </li>
            <li class="nav-item">
              <a href="contact.php" class="nav-link">Contact Us</a>
            </li>
            <li class="nav-item">
              <a href="team.php" class="nav-link">Meet our Team</a>
            </li>
          </ul>
          <ul class="navbar-top-right-menu">
            <form name="search" action="search.php" method="post">
              <div class="input-group">
                <input type="text" name="searchtitle" class="form-control" style="padding: 5px 8px;height: 30px;" placeholder="Search for..." required="">
                <span class="input-group-btn ml-1">
                  <button class="btn btn-light" type="submit" style="padding: 7px 8px;"><i class="mdi mdi-magnify"></i></button>
                </span>
              </div>
            </form>
          </ul>
        </div>
      </div>
      <div class="navbar-bottom">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <a class="navbar-brand" href="index.php"><img src="assets/images/logo.svg" alt="" /></a>
          </div>
          <div>
            <button class="navbar-toggler" type="button" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-collapse justify-content-center collapse" id="navbarSupportedContent">
              <ul class="navbar-nav d-lg-flex justify-content-between" style="text-align:left">
                <li>
                  <button class="navbar-close">
                    <i class="mdi mdi-close"></i>
                  </button>
                </li>

                <div class="nav-up">
                  <form name="search" action="search.php" method="post">
                    <div class="input-group">
                      <input type="text" name="searchtitle" class="form-control" style="padding: 5px 8px;height: 30px;border-radius:5px" placeholder="Search for..." required="">
                      <span class="input-group-btn ml-1">
                        <button class="btn btn-light" type="submit" style="padding: 7px 8px; height: 30px;border-radius:5px"><i class="mdi mdi-magnify"></i></button>
                      </span>
                    </div>
                  </form>
                  <li class="nav-item">
                    <a href="about.php" class="nav-link">About Us</a>
                  </li>
                  <li class="nav-item">
                    <a href="contact.php" class="nav-link">Contact Us</a>
                  </li>
                  <li class="nav-item">
                    <a href="team.php" class="nav-link">Meet our Team</a>
                  </li>
                </div>
                <li class="nav-item active">
                  <a class="nav-link" href="index.php">Home</a>
                </li>
                <?php
                $result = $con->query("SELECT * FROM categorys WHERE Is_Active=1 ORDER BY id ASC LIMIT 6");
                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    echo '<li class="nav-item">
                            <a class="nav-link" href="category.php?catid=' . htmlentities($row["id"]) . '">
                              ' . htmlentities($row["CategoryName"]) . '
                      </a>
                    </li>';
                  }
                }
                ?>
              </ul>
            </div>
          </div>
          <ul class="social-media">
            <li>
              <a href="#">
                <i class="mdi mdi-facebook"></i>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="mdi mdi-youtube"></i>
              </a>
            </li>
            <li>
              <a href="#">
                <i class="mdi mdi-twitter"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
</header>


<?php
if (isset($_GET["pageno"])) {
  $pageno = $_GET["pageno"];
} else {
  $pageno = 1;
}
$no_of_records_per_page = 8;
$offset = ($pageno - 1) * $no_of_records_per_page;

$total_pages_sql = "SELECT COUNT(*) FROM newsposts";
$result = mysqli_query($con, $total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);
?>


<!-- partial -->
<div class="flash-news-banner">
  <div class="container">
    <div class="d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <span class="badge badge-dark mr-3">Flash news</span>
        <marquee onmouseover="this.stop();" onmouseout="this.start();" style="width:740px">
          <p class="mb-0">
            <?php
            $result = $con->query("SELECT * FROM newsposts WHERE Is_Active=1 ORDER BY id DESC LIMIT 10");
            if ($result->num_rows > 0) {

              while ($row = $result->fetch_assoc()) {
                echo '<a href="news-details.php?nid=' . htmlentities($row["id"]) . '" target="_blank">
                    ' . htmlentities($row["PostTitle"]) . '
                  </a>
                <span class="mb-0" style="margin-left:5px;margin-right:5px">|</span>';
              }
            }
            ?>
          </p>
        </marquee>
      </div>
      <div class="d-flex">
        <?php echo "<span class='mr-3 text-danger'>" .
          date("D, M d, Y") .
          "</span>"; ?>
      </div>
    </div>
  </div>
</div>