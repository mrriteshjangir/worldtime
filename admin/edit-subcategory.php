<?php
    $thisPage='Edit Sub Category';
    include('../config.php');
    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['sucatdescription'])) {
            $subcatid = intval($_GET['scid']);
            $categoryid = $_POST['category'];
            $subcatname = mysqli_real_escape_string($con, $_POST['subcategory']);
            $myDate = date("Y-m-d G:i:s");
            $subcatdescription = mysqli_real_escape_string($con, $_POST['sucatdescription']);
            $query = mysqli_query($con, "update subcategorys set CategoryId='$categoryid',Subcategory='$subcatname',SubCatDescription='$subcatdescription',UpdationDate='$myDate' where SubCategoryId='$subcatid'");
            if ($query) {
                $msg = "Sub-Category Upadated ";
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
                                    <h4 class="page-title">Update Sub-Category</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">Category </a>
                                        </li>
                                        <li class="active">
                                            Update Sub-Category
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
                                    <h4 class="m-t-0 header-title"><b>Add Sub-Category </b></h4>
                                    <hr />

                                    <?php
                                    //fetching Category details
                                    $subcatid = intval($_GET['scid']);
                                    $query = mysqli_query($con, "Select categorys.CategoryName as catname,categorys.id as catid,subcategorys.Subcategory as subcatname,subcategorys.SubCatDescription as SubCatDescription,subcategorys.PostingDate as subcatpostingdate,subcategorys.UpdationDate as subcatupdationdate,subcategorys.SubCategoryId as subcatid from subcategorys join categorys on subcategorys.CategoryId=categorys.id where subcategorys.Is_Active=1 and  SubCategoryId='$subcatid'");
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {

                                    ?>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <form class="form-horizontal" name="category" method="post">
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Category</label>
                                                        <div class="col-md-10">
                                                            <select class="form-control" name="category" required>
                                                                <option value="<?php echo htmlentities($row['catid']); ?>"><?php echo htmlentities($row['catname']); ?></option>
                                                                <?php
                                                                // Feching active categories
                                                                $ret = mysqli_query($con, "select id,CategoryName from  categorys where Is_Active=1");
                                                                while ($result = mysqli_fetch_array($ret)) {
                                                                ?>
                                                                    <option value="<?php echo htmlentities($result['id']); ?>"><?php echo htmlentities($result['CategoryName']); ?></option>
                                                                <?php } ?>

                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Sub-Category</label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" value="<?php echo htmlentities($row['subcatname']); ?>" name="subcategory" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Sub-Category Description</label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" rows="5" name="sucatdescription" required><?php echo htmlentities($row['SubCatDescription']); ?></textarea>
                                                        </div>
                                                    </div>

                                                <?php } ?>

                                                <div class="form-group">
                                                    <label class="col-md-2 control-label">&nbsp;</label>
                                                    <div class="col-md-10">

                                                        <button type="submit" class="btn btn-custom waves-effect waves-light btn-md" name="submitsubcat">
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
                    <?php include('includes/footer.php'); ?>
                </div>
            </div>
            <?php include('includes/script.php'); ?>
        </body>
                                                               
    </html>
<?php } ?>