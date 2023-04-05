<?php
    include('../config.php');
    $thisPage='Add Sub Category';
    
    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['submitsubcat'])) {
            $categoryid = $_POST['category'];
            $subcatname = mysqli_real_escape_string($con, $_POST['subcategory']);
            $subcatdescription = mysqli_real_escape_string($con, $_POST['sucatdescription']);
            $myDate = date("Y-m-d G:i:s");
            $status = 1;
            $query = mysqli_query($con, "insert into subcategorys(CategoryId,Subcategory,SubCatDescription,Is_Active,PostingDate) values('$categoryid','$subcatname','$subcatdescription','$status','$myDate')");
            if ($query) {
                $msg = "Sub-Category created ";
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
        <div id="wrapper">

            <!-- Top Bar Start -->
            <?php include('includes/topheader.php'); ?>
            <!-- Top Bar End -->

            <!-- ========== Left Sidebar Start ========== -->
            <?php include('includes/leftsidebar.php'); ?>
            <!-- Left Sidebar End -->

            <div class="content-page">
                <div class="content">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Add Sub-Category</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">Category </a>
                                        </li>
                                        <li class="active">
                                            Add Sub-Category
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                    <h4 class="m-t-0 header-title"><b>Add Sub-Category </b></h4>
                                    <hr />
                                    <?php include('includes/alertMsg.php'); ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <form class="form-horizontal" name="category" method="post">
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label">Category</label>
                                                    <div class="col-md-10">
                                                        <select class="form-control" name="category" required>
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
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-md-2 control-label">Sub-Category</label>
                                                    <div class="col-md-10">
                                                        <input type="text" class="form-control" value="" name="subcategory" required>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="col-md-2 control-label">Sub-Category Description</label>
                                                    <div class="col-md-10">
                                                        <textarea class="form-control" rows="5" name="sucatdescription" required></textarea>
                                                    </div>
                                                </div>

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
                </div>
                <?php include('includes/footer.php'); ?>
            </div>
        </div>
        <?php include('includes/script.php'); ?>
    </body>

    </html>
<?php } ?>