<?php
    $thisPage = 'Change Image';

    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['update'])) {

            $imgfile = $_FILES["postimage"]["name"];
            // get the image extension
            $extension = substr($imgfile, strlen($imgfile) - 4, strlen($imgfile));
            // allowed extensions
            $allowed_extensions = array(".jpg", "jpeg", ".png", ".gif");
            // Validation for allowed extensions .in_array() function searches an array for a specific value.
            if (!in_array($extension, $allowed_extensions)) {
                echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
            } else {
                //rename the image file
                
                $imgnewfile = "POST-".round(microtime(true)) . $extension;
                
                // Code for move image into directory
                move_uploaded_file($_FILES["postimage"]["tmp_name"], "postimages/" . $imgnewfile);
                
                $myDate = date("Y-m-d G:i:s");

                $postid = intval($_GET['pid']);
                
                $query = mysqli_query($con, "update newsposts set PostImage='$imgnewfile',UpdationDate='$myDate' where id='$postid'");
                if ($query) {
                    unlink('postimages/' . $_GET['file']);
                    $msg = "Post Feature Image updated ";
                } else {
                    $error = "Something went wrong . Please try again.";
                }
            }
        }
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include('includes/style.php'); ?>
        <script>
            function getSubCat(val) {
                $.ajax({
                    type: "POST",
                    url: "get_subcategory.php",
                    data: 'catid=' + val,
                    success: function(data) {
                        $("#subcategory").html(data);
                    }
                });
            }
        </script>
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
                                    <h4 class="page-title">Update Image </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#"> Posts </a>
                                        </li>
                                        <li>
                                            <a href="#"> Edit Posts </a>
                                        </li>
                                        <li class="active">
                                            Update Image
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <?php include('includes/alertMsg.php'); ?>
                        <form name="addpost" method="post" enctype="multipart/form-data">
                            <?php
                            $postid = intval($_GET['pid']);
                            $query = mysqli_query($con, "select PostImage,PostTitle from newsposts where id='$postid' and Is_Active=1 ");
                            while ($row = mysqli_fetch_array($query)) {
                            ?>
                                <a href="edit-post.php?pid=<?php echo $postid;?>&&file<?php echo $row['PostImage'];?>" class="btn btn-primary text-decoration-none">
                                    Go Back
                                </a><br/>
                                <div class="row">
                                    <div class="col-md-10 col-md-offset-1">
                                        
                                        <div class="p-6">
                                            
                                            <div class="">
                                                <form name="addpost" method="post">
                                                    <div class="form-group m-b-20">
                                                        <label for="exampleInputEmail1">Post Title</label>
                                                        <input type="text" class="form-control" id="posttitle" value="<?php echo htmlentities($row['PostTitle']); ?>" name="posttitle" readonly>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="card-box">
                                                                <h4 class="m-b-30 m-t-0 header-title"><b>Current Post Image</b></h4>
                                                                <img src="postimages/<?php echo htmlentities($row['PostImage']); ?>" width="300" />
                                                                <br />

                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php } ?>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="card-box">
                                                            <h4 class="m-b-30 m-t-0 header-title"><b>New Feature Image</b></h4>
                                                            <input type="file" class="form-control" id="postimage" name="postimage" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="submit" name="update" class="btn btn-success waves-effect waves-light">Update </button>
                                                </form>
                                            </div>
                                        </div> <!-- end p-20 -->
                                    </div> <!-- end col -->
                                </div>
                                <!-- end row -->
                    </div> <!-- container -->

                </div> <!-- content -->

                <?php include('includes/footer.php'); ?>

            </div>

        </div>
        <?php include('includes/script.php'); ?>
    </body>

    </html>
<?php } ?>