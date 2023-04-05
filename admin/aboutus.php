<?php
    $thisPage='About Us';
    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['update'])) {
            $pagetype = 'aboutus';
            $pagetitle = mysqli_real_escape_string($con, $_POST['pagetitle']);
            $pagedetails = mysqli_real_escape_string($con, $_POST['pagedescription']);

            $query = mysqli_query($con, "update webpages set PageTitle='$pagetitle',Description='$pagedetails',UpdationDate=now() where PageName='$pagetype' ");
            if ($query) {
                $msg = "About us  page successfully updated ";
            } else {
                $error = "Something went wrong . Please try again.";
            }
        }
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include('includes/style.php'); ?>
    </head>

    <body class="fixed-left">
        <!-- Begin page -->
        <div id="wrapper">
            <!-- Top Bar Start -->
            <?php include('includes/topheader.php'); ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php include('includes/leftsidebar.php'); ?>
            <!-- Left Sidebar End -->
            
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">About Page </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Pages</a>
                                        </li>
                                        <li class="active">
                                            About us
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <?php include('includes/alertMsg.php'); ?>
                        <?php
                        $pagetype = 'aboutus';
                        $query = mysqli_query($con, "select PageTitle,Description from webpages where PageName='$pagetype'");
                        while ($row = mysqli_fetch_array($query)) {

                        ?>
                            <div class="row">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="p-6">
                                        <div class="">
                                            <form name="aboutus" method="post">
                                                <div class="form-group m-b-20">
                                                    <label for="exampleInputEmail1">Page Title</label>
                                                    <input type="text" class="form-control" id="pagetitle" name="pagetitle" value="<?php echo htmlentities($row['PageTitle']) ?>" required>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="card-box">
                                                            <h4 class="m-b-30 m-t-0 header-title"><b>Page Details</b></h4>
                                                            <textarea class="summernote" name="pagedescription" required><?php echo htmlentities($row['Description']) ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <button type="submit" name="update" class="btn btn-success waves-effect waves-light mb-1">Update and Post</button>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- end p-20 -->
                                </div>
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                    </div>
                    <!-- container -->
                </div>
                <!-- content -->
                <?php include('includes/footer.php'); ?>
            </div>
        </div>
        <?php include('includes/script.php'); ?>

    </body>

    </html>
<?php } ?>