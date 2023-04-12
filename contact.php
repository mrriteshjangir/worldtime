<?php
include('./config.php');
$AdminEmail = 'extensionitsolutions@gmail.com';

if (isset($_POST['submit'])) {
  $usrName = mysqli_real_escape_string($con, $_POST['Name']);
  $to = mysqli_real_escape_string($con, $_POST['Email']);
  $msgBody = mysqli_real_escape_string($con, $_POST['Message']);
  $myDate = date("Y-m-d G:i:s");

  $body = 'Dear ' . $usrName . ' ,Thank You for connecting with us ! Our team will contect you back shortly.';

  $subject = "Thank You " . $usrName;

  $headers = "From:" . $AdminEmail . "\r\n";

  // send email
  if (mail($to, $subject, $body, $headers)) {
    $query = mysqli_query($con, "INSERT INTO responses (usrName,emailId,msgBody,PostingDate) 
    VALUES ('$usrName','$to','$msgBody','$myDate')");
    if ($query) {
      $msg = "Thank You for connecting with us ! Our team will contect you back shortly. ";
    } else {
      $error = "Something went wrong . Please try again.";
    }
  } else {
    $error = "Email is not correct, Check & Try Agin !";
  }
}

?>
<!DOCTYPE html>
<html lang="eng">

<head>
  <title>World Time | Contact Us</title>
  <?php include('include/head.php'); ?>
</head>

<body>
  <div class="container-scroller">
    <?php include('include/navbar.php'); ?>
    <div class="content-wrapper">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <?php if (isset($msg)) { ?>
              <div class="alert alert-success" role="alert">
                <strong>Hey <?php echo $usrName; ?> !</strong> <?php echo htmlentities($msg); ?>
              </div>
            <?php } ?>
            <!---Error Message--->
            <?php if (isset($error)) { ?>
              <div class="alert alert-danger" role="alert">
                <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
              </div>
            <?php } ?>
            <div class="card" data-aos="fade-up">
              <div class="card-body">
                <div class="aboutus-wrapper">
                  <?php
                  $pagetype = 'contactus';
                  $query = mysqli_query($con, "select PageTitle,Description from webpages where PageName='$pagetype'");
                  while ($row = mysqli_fetch_array($query)) {
                  ?>
                    <h1 class="mt-2 text-center">
                      <?php echo htmlentities($row['PageTitle']) ?>
                    </h1>
                    <div class="post-comment-section">
                      <div class="row">
                        <div class="col-lg-12 mb-5 mb-sm-2">
                          <p><?php echo $row['Description']; ?></p>
                          <h1 class="mt-5 text-center mb-5">
                            Share Feedback
                          </h1>
                          <form class="form-horizontal" name="response" method="post">
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group">
                                  <textarea class="form-control textarea" name="Message" placeholder="Comment *" id="message"></textarea>
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <input type="text" name="Name" class="form-control" id="name" aria-describedby="name" placeholder="Name *" />
                                </div>
                              </div>
                              <div class="col-sm-6">
                                <div class="form-group">
                                  <input type="email" name="Email" class="form-control" id="email" aria-describedby="email" placeholder="Email *" />
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-sm-12">
                                <div class="form-group">
                                  <button type="submit" name="submit" class="btn btn-lg btn-dark font-weight-bold mt-3">Send Message</button>
                                </div>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include('include/footer.php'); ?>
  </div>
  <?php include('include/script.php'); ?>
  <script type="text/javascript">
    $(document).ready(function() {
      $('.alert').delay(5000).fadeOut();
    });
  </script>
</body>

</html>