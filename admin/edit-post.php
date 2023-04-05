<?php
    $thisPage='Edit Post';
    
    include('../config.php');
    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['update'])) {
            $posttitle = mysqli_real_escape_string($con, $_POST['posttitle']);
            
            $catid = $_POST['category'];
            
            if (!isset($_POST['subcategory'])) {
                $subcatid = 0; // or 'NULL' for SQL
            } else {
                $subcatid = $_POST['subcategory'];
            }
            
            $postauthor = mysqli_real_escape_string($con, $_POST['postauthor']);
            $posttype = $_POST['posttype'];
            $postdetails = mysqli_real_escape_string($con, $_POST['postdescription']);
            
            $myDate = date("Y-m-d G:i:s");
           
            $postid = intval($_GET['pid']);
            
            $query = mysqli_query($con, "update newsposts set PostTitle='$posttitle',CategoryId='$catid',SubCategoryId='$subcatid',PostAuthor='$postauthor',PostType='$posttype',PostDetails='$postdetails',Is_Active=1,UpdationDate='$myDate' where id='$postid'");
            if ($query) {
                $msg = "Post updated ";
            } else {
                $error = "Something went wrong . Please try again.";
                
                echo $con->error;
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
                                    <h4 class="page-title">Edit Post </h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#"> Posts </a>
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
                        <?php include('includes/alertMsg.php'); ?>
                        <?php
                        $postid = intval($_GET['pid']);
                        $query = mysqli_query($con, "select newsposts.id as postid,newsposts.PostImage,newsposts.PostType as posttype,newsposts.PostAuthor as postauthor,newsposts.PostTitle as title,newsposts.PostDetails,categorys.CategoryName as category,categorys.id as catid,newsposts.SubCategoryId as subcatid,subcategorys.Subcategory as subcategory from newsposts left join categorys on categorys.id=newsposts.CategoryId left join subcategorys on subcategorys.SubCategoryId=newsposts.SubCategoryId where newsposts.id='$postid' and newsposts.Is_Active=1 ");
                        while ($row = mysqli_fetch_array($query)) {
                        ?>
                            <div class="row">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="p-6">
                                        <form name="addpost" method="post">
                                            <div class="form-group m-b-20 col-md-12">
                                                <label for="exampleInputEmail1">Post Title</label>
                                                <input type="text" class="form-control" id="posttitle" value="<?php echo htmlentities($row['title']); ?>" name="posttitle" placeholder="Enter title" required>
                                            </div>
                                            <div class="form-group m-b-20 col-md-6">
                                                <label for="exampleInputEmail1">Category</label>
                                                <select class="form-control" name="category" id="category" onChange="getSubCat(this.value);" required>
                                                    <option value="<?php echo htmlentities($row['catid']); ?>"><?php echo htmlentities($row['category']); ?></option>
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
                                                    <option value="<?php echo htmlentities($row['subcatid']); ?>"><?php echo htmlentities($row['subcategory']); ?></option>
                                                </select>
                                            </div>
                                            <div class="form-group m-b-20 col-md-6">
                                                <label for="exampleInputEmail1">Post Author</label>
                                                <input type="text" class="form-control" id="postauthor" value="<?php echo htmlentities($row['postauthor']); ?>" name="postauthor" placeholder="Enter Author" required>
                                            </div>
                                            <div class="form-group m-b-20 col-md-6">
                                                <label for="exampleInputEmail1">Post Type</label>
                                                <select class="form-control" name="posttype" id="posttype">
                                                    <option value="<?php echo htmlentities($row['posttype']); ?>"><?php echo htmlentities($row['posttype']); ?></option>

                                                    <option value="banner">Banner News </option>
                                                    <option value="top">Top News </option>
                                                    <option value="latest">Latest Updates </option>
                                                </select>
                                            </div>
                                            <div class="row col-md-12">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Post Details</b></h4>
                                                        <textarea class="summernote" name="postdescription" required><?php echo htmlentities($row['PostDetails']); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row col-md-12">
                                                <div class="col-sm-12">
                                                    <div class="card-box">
                                                        <h4 class="m-b-30 m-t-0 header-title"><b>Post Image</b></h4>
                                                        <img src="postimages/<?php echo htmlentities($row['PostImage']); ?>" width="300" />
                                                        <br />
                                                        <a href="change-image.php?pid=<?php echo htmlentities($row['postid']); ?>&&file=<?php echo $_GET['file']; ?>">Update Image</a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-md-12" style="margin-bottom:1%">
                                            <button type="submit" name="update" class="btn btn-success waves-effect waves-light md-1">Update </button>
                                        </div>
                                        </form>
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