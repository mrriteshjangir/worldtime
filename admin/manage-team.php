<?php
    $thisPage = 'Manage Team Member';

    include('../config.php');
    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        if (isset($_GET['rid'])) {
            $myDate = date("Y-m-d G:i:s");
            if ($_GET['action'] == 'del') {
                $id = intval($_GET['rid']);
                $query = mysqli_query($con, "update members set Is_Active='0',UpdationDate='$myDate' where id='$id'");
                $msg = "Team member deleted ";
            }
            // Code for restore
            if ($_GET['action'] == 'res') {
                $id = intval($_GET['rid']);
                $query = mysqli_query($con, "update members set Is_Active='1',UpdationDate='$myDate' where id='$id'");
                $msg = "Team member restored successfully";
            }

            // Code for Forever deletion par mdel
            if ($_GET['action'] == 'parmdel') {
                $id = intval($_GET['rid']);

                unlink($_GET['file']);

                $query = mysqli_query($con, "delete from members  where id='$id'");
                $delmsg = "Team member deleted forever";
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
                                    <h4 class="page-title">Manage Team</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">Team</a>
                                        </li>
                                        <li class="active">
                                            Manage Team Members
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
                                        <a href="add-team.php">
                                            <button id="addToTable" class="btn btn-success waves-effect waves-light">Add
                                                <i class="mdi mdi-plus-circle-outline"></i></button>
                                        </a>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-primary">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Profile Image</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>
                                                    <th>Posting Date</th>
                                                    <th>Last updation Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select id,Image,Name,Designation,PostingDate,UpdationDate from members WHERE Is_Active=1");
                                                $cnt = 1;
                                                while ($row = mysqli_fetch_array($query)) {
                                                ?>

                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><img src="postimages/<?php echo $row['Image']; ?>" style="height:100px;width:150px" /></td>
                                                        <td><?php echo htmlentities($row['Name']); ?></td>
                                                        <td><?php echo htmlentities($row['Designation']); ?></td>
                                                        <td><?php echo htmlentities($row['PostingDate']); ?></td>
                                                        <td><?php echo htmlentities($row['UpdationDate']); ?></td>
                                                        <td><a href="edit-team.php?pid=<?php echo htmlentities($row['id']); ?>"><i class="fa fa-pencil" style="color: #29b6f6;"></i></a>
                                                            &nbsp;<a href="manage-team.php?rid=<?php echo htmlentities($row['id']); ?>&&action=del">
                                                                <i class="fa fa-trash-o" style="color: #f05050"></i></a>
                                                        </td>
                                                    </tr>
                                                <?php
                                                    $cnt++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-md-12">
                                <div class="demo-box m-t-20">
                                    <div class="m-b-30">
                                        <h4><i class="fa fa-trash-o"></i> Deleted Team Members</h4>

                                    </div>
                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-danger">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Profile Image</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>
                                                    <th>Posting Date</th>
                                                    <th>Last updation Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select id,Image,Name,Designation,PostingDate,UpdationDate from members WHERE Is_Active=0");
                                                $cnt = 1;
                                                while ($row = mysqli_fetch_array($query)) {
                                                ?>
                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><img src="postimages/<?php echo $row['Image']; ?>" style="height:100px;width:150px" /></td>
                                                        <td><?php echo htmlentities($row['Name']); ?></td>
                                                        <td><?php echo htmlentities($row['Designation']); ?></td>
                                                        <td><?php echo htmlentities($row['PostingDate']); ?></td>
                                                        <td><?php echo htmlentities($row['UpdationDate']); ?></td>
                                                        <td><a href="manage-team.php?rid=<?php echo htmlentities($row['id']); ?>&&action=res"><i class="ion-arrow-return-right" title="Restore this category"></i></a>
                                                            &nbsp;<a href="manage-team.php?rid=<?php echo htmlentities($row['id']); ?>&&action=parmdel&&file=postimages/<?php echo $row['Image']; ?>" title="Delete forever"> <i class="fa fa-trash-o" style="color: #f05050"></i> </td>
                                                    </tr>
                                                <?php
                                                    $cnt++;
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