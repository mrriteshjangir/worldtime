<?php
    $thisPage='Edit Team Member';
    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['update'])) {
            $Name = mysqli_real_escape_string($con, $_POST['Name']);

            $Designation = mysqli_real_escape_string($con, $_POST['Designation']);
            
            $myDate = date("Y-m-d G:i:s");
            
            $status = 1;
            $id = intval($_GET['pid']);
            $query = mysqli_query($con, "update members set Name='$Name',Designation='$Designation',Is_Active='$status',UpdationDate='$myDate' where id='$id'");
            if ($query) {
                $msg = "Team member updated ";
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
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content ">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Edit Team Member </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#"> Team Member </a>
                                        </li>
                                        <li class="active">
                                            Edit Team Member
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <?php include('includes/alertMsg.php'); ?>
                        <?php
                            $id = intval($_GET['pid']);
                            $query = mysqli_query($con, "select members.id as id,members.Image as Image,members.Name as Name,members.Designation as Designation from members where members.id='$id' and members.Is_Active=1 ");
                            while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <div class="row">
                            <div class="col-md-10 col-md-offset-1">
                                <div class="p-6">
                                    <div class="">
                                        <form name="addpost" method="post">
                                            <div class="form-group m-b-20">
                                                <label for="exampleInputEmail1">Full Name</label>
                                                <input type="text" class="form-control" id="Name" value="<?php echo htmlentities($row['Name']); ?>" name="Name" placeholder="Enter Name" required>
                                            </div>
                                            <div class="form-group m-b-20">
                                                <label for="exampleInputEmail1">Designation</label>
                                                <input type="text" class="form-control" id="Designation" value="<?php echo htmlentities($row['Designation']); ?>" name="Designation" placeholder="Enter Designation" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Profile Image</b></h4>
                                                        <img src="postimages/<?php echo htmlentities($row['Image']); ?>" width="300" />
                                                        <br />
                                                        <a href="change-profile.php?pid=<?php echo htmlentities($row['id']); ?>&&file=<?php echo htmlentities($row['Image']); ?>">Update Image</a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <button type="submit" name="update" class="btn btn-success waves-effect waves-light">Update </button>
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
                <br>
                <!-- content -->
                <?php include('includes/footer.php'); ?>
            </div>
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->
        </div>
        <?php include('includes/script.php'); ?>
    </body>

    </html>
<?php } ?>