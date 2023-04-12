<?php
    $thisPage='Manage Approved Comments';
    include('../config.php');

    if (strlen($_SESSION['login']) == 0) {
        header('location:index.php');
    } else {
        
        $myDate = date("Y-m-d G:i:s");
        
        if (isset($_GET['disid'])) {
            $id = intval($_GET['disid']);
            $query = mysqli_query($con, "UPDATE comments SET Is_Active='0' WHERE id='$id'");
            $msg = "Comment unapproved ";
        }
        // Code for restore
        if (isset($_GET['appid'])) {
            $id = intval($_GET['appid']);
            $query = mysqli_query($con, "UPDATE comments set Is_Active='1' where id='$id'");
            $msg = "Comment approved";
        }

        // Code for deletion
        if (isset($_GET['rid'])) {
            $id = intval($_GET['rid']);
            $query = mysqli_query($con, "DELETE FROM  comments  WHERE id='$id'");
            $delmsg = "Category deleted forever";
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
                                    <h4 class="page-title">Manage Approved Comments</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li>
                                            <a href="#">Comments </a>
                                        </li>
                                        <li class="active">
                                            Approved Comments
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
                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-primary">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th> Name</th>
                                                    <th>Email Id</th>
                                                    <th width="300">Comment</th>
                                                    <th>Status</th>
                                                    <th>Post / News</th>
                                                    <th>Posting Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select comments.id,comments.Is_Active,comments.name,comments.email,comments.PostingDate,comments.comment,newsposts.id as postid,newsposts.PostTitle from  comments join newsposts on newsposts.id=comments.postId where comments.Is_Active=1");
                                                $cnt = 1;
                                                while ($row = mysqli_fetch_array($query)) {
                                                ?>

                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><?php echo htmlentities($row['name']); ?></td>
                                                        <td><?php echo htmlentities($row['email']); ?></td>
                                                        <td><?php echo htmlentities($row['comment']); ?></td>
                                                        <td><?php $st = $row['Is_Active'];
                                                            if ($st == '0') :
                                                                echo "Wating for approval";
                                                            else :
                                                                echo "Approved";
                                                            endif;
                                                            ?></td>
                                                        <td><a href="edit-post.php?pid=<?php echo htmlentities($row['postid']); ?>"><?php echo htmlentities($row['PostTitle']); ?></a> </td>
                                                        <td><?php echo htmlentities($row['PostingDate']); ?></td>
                                                        <td>
                                                            <?php if ($st == 0) : ?>
                                                                <a href="manage-comments.php?disid=<?php echo htmlentities($row['id']); ?>" title="Disapprove this comment"><i class="ion-arrow-return-right" style="color: #29b6f6;"></i></a>
                                                            <?php else : ?>
                                                                <a href="manage-comments.php?appid=<?php echo htmlentities($row['id']); ?>" title="Approve this comment"><i class="ion-arrow-return-right" style="color: #29b6f6;"></i></a>
                                                            <?php endif; ?>

                                                            &nbsp;<a href="manage-comments.php?rid=<?php echo htmlentities($row['id']); ?>"> <i class="fa fa-trash-o" style="color: #f05050"></i></a>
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
                        </div>
                        <!--- end row -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="demo-box m-t-20">
                                    <div class="m-b-30">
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