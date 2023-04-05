<?php
    $thisPage='Change Password';
    
    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['submit'])) {

            //Current Password hashing 
            $password = $_POST['password'];
            $adminid = $_SESSION['login'];
            
            $myDate = date("Y-m-d G:i:s");
            
            // new password hashing 
            $newpassword = mysqli_real_escape_string($con, $_POST['newpassword']);
            $newhashedpass = md5($newpassword);

            $sql = mysqli_query($con, "SELECT AdminPassword FROM  admins where AdminUserName='$adminid' || AdminEmailId='$adminid'");
            $num = mysqli_fetch_array($sql);
            if ($num > 0) {
                if (md5($password)== $num['AdminPassword']) {
                    $con = mysqli_query($con, "UPDATE admins SET AdminPassword='$newhashedpass', updationDate='$myDate' WHERE AdminUserName='$adminid'");
                    $msg = "Password Changed Successfully !!";
                }else{
                    $error = "Old Password not match !!";
                }
            } 
        }
?>  
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include('includes/style.php'); ?>
        <script type="text/javascript">
            function valid() {
                if (document.chngpwd.password.value == "") {
                    alert("Current Password Filed is Empty !!");
                    document.chngpwd.password.focus();
                    return false;
                } else if (document.chngpwd.newpassword.value == "") {
                    alert("New Password Filed is Empty !!");
                    document.chngpwd.newpassword.focus();
                    return false;
                } else if (document.chngpwd.confirmpassword.value == "") {
                    alert("Confirm Password Filed is Empty !!");
                    document.chngpwd.confirmpassword.focus();
                    return false;
                } else if (document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
                    alert("Password and Confirm Password Field do not match  !!");
                    document.chngpwd.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>
    </head>

    <body class="fixed-left">

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Top Bar Start -->
            <?php include('includes/topheader.php'); ?>
            <!-- Top Bar End -->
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
                                    <h4 class="page-title">Chnage Password</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>

                                        <li class="active">
                                            Change Password
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <?php include('includes/alertMsg.php'); ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                    <h4 class="m-t-0 header-title"><b>Change Password </b></h4>
                                    <hr />
                                    <div class="row">
                                        <div class="col-md-10">
                                            <form class="form-horizontal" name="chngpwd" method="post" onSubmit="return valid();">

                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Current Password</label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" value="" name="password" required>
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">New Password</label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" value="" name="newpassword" required>
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">Confirm Password</label>
                                                    <div class="col-md-8">
                                                        <input type="text" class="form-control" value="" name="confirmpassword" required>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-md-4 control-label">&nbsp;</label>
                                                    <div class="col-md-8">
                                                        <button type="submit" class="btn btn-custom waves-effect waves-light btn-md" name="submit">
                                                            Submit
                                                        </button>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include('includes/footer.php'); ?>
            </div>
        </div>
        <?php include('includes/script.php'); ?>
    </body>

    </html>
<?php } ?>