<?php
    $thisPage = 'Edit Category';

    include('../config.php');
    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_POST['submit'])) {
            $catid = intval($_GET['cid']);
            $category = mysqli_real_escape_string($con, $_POST['category']);
            $description = mysqli_real_escape_string($con, $_POST['description']);
            $myDate = date("Y-m-d G:i:s");
            $query = mysqli_query($con, "Update  categorys set CategoryName='$category',Description='$description',UpdationDate='$myDate' where id='$catid'");
            if ($query) {
                $msg = "Category Updated successfully ";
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
                                    <h4 class="page-title">Edit Category</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">Category </a>
                                        </li>
                                        <li class="active">
                                            Edit Category
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card-box">
                                    <h4 class="m-t-0 header-title"><b>Edit Category </b></h4>
                                    <hr />
                                    <?php include('includes/alertMsg.php'); ?>
                                    <?php
                                    $catid = intval($_GET['cid']);
                                    $query = mysqli_query($con, "Select id,CategoryName,Description,PostingDate,UpdationDate from  categorys where Is_Active=1 and id='$catid'");
                                    $cnt = 1;
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <form class="form-horizontal" name="category" method="post">
                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Category</label>
                                                        <div class="col-md-10">
                                                            <input type="text" class="form-control" value="<?php echo htmlentities($row['CategoryName']); ?>" name="category" required>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="col-md-2 control-label">Category Description</label>
                                                        <div class="col-md-10">
                                                            <textarea class="form-control" rows="5" name="description" required><?php echo htmlentities($row['Description']); ?></textarea>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <div class="form-group">
                                                    <label class="col-md-2 control-label">&nbsp;</label>
                                                    <div class="col-md-10">

                                                        <button type="submit" class="btn btn-custom waves-effect waves-light btn-md" name="submit">
                                                            Update
                                                        </button>
                                                    </div>
                                                </div>

                                                </form>
                                            </div>

                                        </div>

                                </div>
                            </div>
                        </div>
                    </div> <!-- container -->

                </div> <!-- content -->

                <?php include('includes/footer.php'); ?>

            </div>
        </div>
        <?php include('includes/script.php'); ?>
    </body>

    </html>
<?php } ?>