<?php
    $thisPage='Add Post';
    
    
    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        // For adding post  
    if (isset($_POST['submit'])) {

        $posttitle = mysqli_real_escape_string($con, $_POST['posttitle']);
        
        $catid = $_POST['category'];
        if (!isset($_POST['subcategory'])) {
            $subcatid = 0;
        } else {
            $subcatid = $_POST['subcategory'];
        }

        $postauthor = mysqli_real_escape_string($con, $_POST['postauthor']);
        
        $posttype = $_POST['posttype'];
        
        $postdetails = mysqli_real_escape_string($con, $_POST['postdescription']);
        
        $myDate = date("Y-m-d G:i:s");
        
        $imgfile = $_FILES["postimage"]["name"];
        $extension = substr($imgfile, strlen($imgfile) - 4, strlen($imgfile));
        $allowed_extensions = array(".jpg", "jpeg", ".png", ".gif");
        
        if (!in_array($extension, $allowed_extensions)) {
            echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
        } else {
            $imgnewfile = "POST-".round(microtime(true)) . $extension;
            
            move_uploaded_file($_FILES["postimage"]["tmp_name"], "postimages/" . $imgnewfile);

            $query = mysqli_query($con, "insert into newsposts(PostTitle,CategoryId,SubCategoryId,PostAuthor,PostType,PostDetails,Is_Active,PostImage,PostingDate) values('$posttitle',$catid,$subcatid,'$postauthor','$posttype','$postdetails',1,'$imgnewfile','$myDate')");
            if ($query) {
                $msg = "Post successfully added ";
            } else {
                // $error="Something went wrong . Please try again.";  
                echo "Error: " . $query . "<br>" . $con->error;
            }
        }
    }
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include('includes/style.php'); ?>
        <script>
            function getSubCat(str) {
                if (str == "") {
                    document.getElementById("subcategory").innerHTML = "";
                    return;
                }
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("subcategory").innerHTML = this.responseText;
                    }
                }
                xmlhttp.open("GET", "get_subcategory.php?catid=" + str, true);
                xmlhttp.send();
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
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Add Post </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Post</a>
                                        </li>
                                        <li>
                                            <a href="#">Add Post </a>
                                        </li>
                                        <li class="active">
                                            Add Post
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <div class="row mb-1">
                            <div class="col-md-10 col-md-offset-1">
                                <?php include('includes/alertMsg.php'); ?>
                                <form name="addpost" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        
                                        <div class="form-group m-b-20 col-md-12">
                                            <label for="exampleInputEmail1">Post Title</label>
                                            <input type="text" class="form-control" id="posttitle" name="posttitle" placeholder="Enter title" required>
                                        </div>
                                        <div class="form-group m-b-20 col-md-6">
                                            <label for="exampleInputEmail1">Category</label>
                                            <select class="form-control" name="category" id="category" onChange="getSubCat(this.value);" required>
                                                <option value="">Select Category </option>
                                                <?php
                                                // Feching active categories
                                                $ret = mysqli_query($con, "select id,CategoryName from  categorys where Is_Active=1");
                                                while ($result = mysqli_fetch_array($ret)) {
                                                ?>
                                                    <option value="<?php echo htmlentities($result['id']); ?>"><?php echo htmlentities($result['CategoryName']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group m-b-20 col-md-6">
                                            <label for="exampleInputEmail1">Sub Category</label>
                                            <select class="form-control" name="subcategory" id="subcategory">
                                            </select>
                                        </div>
                                        <div class="form-group m-b-20 col-md-6">
                                            <label for="exampleInputEmail1">Author</label>
                                            <input type="text" class="form-control" id="postauthor" name="postauthor" placeholder="Enter author name" required>
                                        </div>
                                        <div class="form-group m-b-20 col-md-6">
                                            <label for="exampleInputEmail1">Post Type</label>
                                            <select class="form-control" name="posttype" id="posttype" required>
                                                <option value="">Select Post Type </option>
                                                <option value="banner">Banner News </option>
                                                <option value="top">Top News </option>
                                                <option value="latest">Latest Updates </option>
                                            </select>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card-box">
                                                <h4 class="m-b-30 m-t-0 header-title"><b>Post Details</b></h4>
                                                <textarea class="summernote" name="postdescription" required></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card-box">
                                                <h4 class="m-b-30 m-t-0 header-title"><b>Feature Image</b></h4>
                                                <input type="file" class="form-control" id="postimage" name="postimage" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12" style="margin-bottom:1%">
                                            <button type="submit" name="submit" class="btn btn-success waves-effect waves-light">Save and Post</button>
                                            <button type="button" class="btn btn-danger waves-effect waves-light">Discard</button>
                                        </div>
                                    </div>
                                </form>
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
            <!-- ============================================================== -->
            <!-- End Right content here -->
            <!-- ============================================================== -->
        </div>
        <?php include('includes/script.php'); ?>

    </body>

    </html>
<?php } ?>