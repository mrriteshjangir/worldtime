<?php
    $thisPage='Manage Sub Category';

    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if(isset($_GET['scid']) || isset($_GET['rid'])){
            $myDate = date("Y-m-d G:i:s");
            if ($_GET['action'] == 'del') {
                $id = intval($_GET['scid']);
                $query = mysqli_query($con, "update  subcategorys set Is_Active='0',UpdationDate='$myDate' where SubCategoryId='$id'");
                $msg = "Sub Category deleted ";
            }
            // Code for restore
            if ($_GET['action'] == 'res') {
                $id = intval($_GET['rid']);
                $query = mysqli_query($con, "update  subcategorys set Is_Active='1',UpdationDate='$myDate' where SubCategoryId='$id'");
                $msg = "Sub Category restored successfully";
            }

            // Code for Forever deletionparmdel
            if ($_GET['action'] == 'perdel') {
                $id = intval($_GET['scid']);
                $query = mysqli_query($con, "delete from subcategorys  where SubCategoryId='$id'");
                $msg = "Sub Category deleted forever";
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
                <div class="content">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Manage SubCategories</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">SubCategory </a>
                                        </li>
                                        <li class="active">
                                            Manage SubCategories
                                        </li>
                                    </ol>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <?php include('includes/alertMsg.php'); ?>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="demo-box m-t-20">
                                    <div class="m-b-30">
                                        <a href="add-subcategory.php">
                                            <button id="addToTable" class="btn btn-success waves-effect waves-light">Add <i class="mdi mdi-plus-circle-outline"></i></button>
                                        </a>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-primary">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th> Category</th>
                                                    <th>Sub Category</th>
                                                    <th>Description</th>

                                                    <th>Posting Date</th>
                                                    <th>Last updation Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select categorys.CategoryName as catname,subcategorys.Subcategory as subcatname,subcategorys.SubCatDescription as SubCatDescription,subcategorys.PostingDate as subcatpostingdate,subcategorys.UpdationDate as subcatupdationdate,subcategorys.SubCategoryId as subcatid from subcategorys join categorys on subcategorys.CategoryId=categorys.id where subcategorys.Is_Active=1");
                                                $cnt = 1;
                                                $rowcount = mysqli_num_rows($query);
                                                if ($rowcount == 0) {
                                                ?>
                                                    <tr>

                                                        <td colspan="7" align="center">
                                                            <h3 style="color:red">No record found</h3>
                                                        </td>
                                                    <tr>
                                                        <?php
                                                    } else {

                                                        while ($row = mysqli_fetch_array($query)) {
                                                        ?>


                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><?php echo htmlentities($row['catname']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatname']); ?></td>
                                                        <td><?php echo htmlentities($row['SubCatDescription']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatpostingdate']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatupdationdate']); ?></td>
                                                        <td><a href="edit-subcategory.php?scid=<?php echo htmlentities($row['subcatid']); ?>"><i class="fa fa-pencil" style="color: #29b6f6;"></i></a>
                                                            &nbsp;<a href="manage-subcategories.php?scid=<?php echo htmlentities($row['subcatid']); ?>&&action=del"> <i class="fa fa-trash-o" style="color: #f05050"></i></a> </td>
                                                    </tr>
                                            <?php
                                                            $cnt++;
                                                        }
                                                    } ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="demo-box m-t-20">
                                    <div class="m-b-30">

                                        <h4><i class="fa fa-trash-o"></i> Deleted SubCategories</h4>

                                    </div>

                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-danger">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th> Category</th>
                                                    <th>Sub Category</th>
                                                    <th>Description</th>

                                                    <th>Posting Date</th>
                                                    <th>Last updation Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select categorys.CategoryName as catname,subcategorys.Subcategory as subcatname,subcategorys.SubCatDescription as SubCatDescription,subcategorys.PostingDate as subcatpostingdate,subcategorys.UpdationDate as subcatupdationdate,subcategorys.SubCategoryId as subcatid from subcategorys join categorys on subcategorys.CategoryId=categorys.id where subcategorys.Is_Active=0");
                                                $cnt = 1;
                                                $rowcount = mysqli_num_rows($query);
                                                if ($rowcount == 0) {
                                                ?>
                                                    <tr>

                                                        <td colspan="7" align="center">
                                                            <h3 style="color:red">No record found</h3>
                                                        </td>
                                                    <tr>
                                                        <?php
                                                    } else {

                                                        while ($row = mysqli_fetch_array($query)) {
                                                        ?>

                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><?php echo htmlentities($row['catname']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatname']); ?></td>
                                                        <td><?php echo htmlentities($row['SubCatDescription']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatpostingdate']); ?></td>
                                                        <td><?php echo htmlentities($row['subcatupdationdate']); ?></td>
                                                        <td><a href="manage-subcategories.php?rid=<?php echo htmlentities($row['subcatid']); ?>&&action=res"><i class="ion-arrow-return-right" title="Restore this SubCategory"></i></a>
                                                            &nbsp;<a href="manage-subcategories.php?scid=<?php echo htmlentities($row['subcatid']); ?>&&action=perdel"> <i class="fa fa-trash-o" style="color: #f05050"></i></a> </td>
                                                    </tr>
                                            <?php
                                                            $cnt++;
                                                        }
                                                    } ?>
                                            </tbody>

                                        </table>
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