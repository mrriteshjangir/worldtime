<?php
$thisPage = 'Manage Response';

include('../config.php');

$myDate = date("Y-m-d G:i:s");

if (isset($_POST['send'])) {
    $q = mysqli_real_escape_string($con, $_POST['userid']);

    $my = 'test.extension.team@gmail.com';

    $query = mysqli_query($con, "Select * from responses where id='" . $q . "'");
    while ($row = mysqli_fetch_array($query)) {
        $to = $row['emailId'];
        $name = $row['usrName'];
        $body = $row['msgBody'];
    }
    $message = 'Dear <b>' . $name . '</b> ,';

    $message .= mysqli_real_escape_string($con, $_POST['reply']);

    $subject = 'Query Related to : ' . substr($body, 0, 50);

    $header = "From:" . $my . "\r\n";
    $header .= "MIME-Version: 1.0\r\n";
    $header .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

    $retval = mail($to, $subject, $message, $header);

    if ($retval == TRUE) {
        $query = mysqli_query($con, "UPDATE responses SET replyBody='$message',ReplyDate='$myDate' WHERE id='" . $q . "'");
        if ($query) {
            $msg = "Message send successfully. ";
        } else {
            $error = "Something went wrong . Please try again.";
            
        }
    } else {
        $error = "email issue";
    }
}

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
} else {
    if (isset($_GET['rid'])) {
        if ($_GET['action'] == 'del') {
            $id = intval($_GET['rid']);
            $query = mysqli_query($con, "update responses set Is_Active='0' where id='$id'");
            $msg = "Response deleted ";
        }
        // Code for restore
        if ($_GET['action'] == 'res') {
            $id = intval($_GET['rid']);
            $query = mysqli_query($con, "update responses set Is_Active='1' where id='$id'");
            $msg = "Response restored successfully";
        }

        // Code for Forever deletionparmdel
        if ($_GET['action'] == 'parmdel') {
            $id = intval($_GET['rid']);
            $query = mysqli_query($con, "delete from  responses  where id='$id'");
            $msg = "Response deleted forever";
        }
    }

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>

        <?php include('includes/style.php'); ?>
        <script>
            function show(str) {
                if (str == "") {
                    document.getElementById("show").innerHTML = "";
                    return;
                }
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("show").innerHTML = this.responseText;
                    }
                }
                xmlhttp.open("GET", "includes/show.php?q=" + str, true);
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

            <div class="content-page">
                <!-- Start content -->
                <div class="content">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="page-title-box">
                                    <h4 class="page-title">Manage Response</h4>
                                    <ol class="breadcrumb p-0 m-0">
                                        <li>
                                            <a href="#">Admin</a>
                                        </li>
                                        <li class="active">
                                            Manage Response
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
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Messages</th>
                                                    <th>Recived On</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select * from responses where Is_Active=1 order by id desc");
                                                $cnt = 1;
                                                while ($row = mysqli_fetch_array($query)) {
                                                ?>
                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><?php echo htmlentities($row['usrName']); ?></td>
                                                        <td><?php echo htmlentities($row['emailId']); ?></td>
                                                        <td><?php echo htmlentities($row['msgBody']); ?></td>
                                                        <td><?php echo htmlentities(
                                                            date('d M, Y h:i A',strtotime($row['PostingDate']))
                                                        ); ?></td>
                                                        <td>
                                                            <?php
                                                            if ($row['replyBody'] == NULL) {
                                                            ?>
                                                                <i class="fa fa-reply fa-lg text-warning" title="Reply to this Message"
                                                                data-toggle="modal" data-target="#myModalsend" style="cursor:pointer"></i>

                                                                <form action="" method="post" enctype="multipart/form-data" style="display:inline">
                                                                    <div class="modal fade" id="myModalsend">
                                                                        <div class="modal-dialog modal-lg">
                                                                            <div class="modal-content">

                                                                                <!-- Modal Header -->
                                                                                <div class="modal-header">
                                                                                    <h4 class="modal-title text-center">Type Reply ! </h4>
                                                                                </div>

                                                                                <!-- Modal body -->
                                                                                <div class="modal-body mb-1">
                                                                                    <input type="hidden" class="form-control" name="userid" value="<?php echo $row['id']; ?>">
                                                                                    <textarea class="form-control summernote" name="reply" required> </textarea>
                                                                                </div>
                                                                                <div class="modal-header">

                                                                                </div>
                                                                                <!-- Modal footer -->
                                                                                <div class="modal-footer mt-1">
                                                                                    <button type="submit" name="send" class="btn btn-success">Send</button>
                                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            <?php
                                                            } else {
                                                            ?>
                                                                <i class="fa fa-eye fa-lg text-primary" title="See this Reply"
                                                                data-toggle="modal" onclick="show(<?php echo $row['id']; ?>)"
                                                                data-target="#myModal" style="cursor:pointer"></i>

                                                                <div class='modal fade' id='myModal'>
                                                                    <div class='modal-dialog modal-lg'>
                                                                        <div class='modal-content'>
                                                                            <!-- Modal Header -->
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title text-center">Read Sent Reply ! </h4>
                                                                            </div>
                                                                            <div class='modal-body' id='show'>

                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            <?php
                                                            }
                                                            ?>

                                                            <a href="manage-responses.php?rid=<?php echo htmlentities($row['id']); ?>&&action=del" class="pl-2">
                                                                <i class="fa fa-trash-o fa-lg" style="color: #f05050" title="delete it"></i>
                                                            </a>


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
                                        <h4><i class="fa fa-trash-o"></i> Deleted Response</h4>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table m-0 table-colored-bordered table-bordered-danger">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Messages</th>
                                                    <th>Recived On</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = mysqli_query($con, "Select * from  responses where Is_Active=0 order by id desc");
                                                $cnt = 1;
                                                while ($row = mysqli_fetch_array($query)) {
                                                ?>
                                                    <tr>
                                                        <th scope="row"><?php echo htmlentities($cnt); ?></th>
                                                        <td><?php echo htmlentities($row['usrName']); ?></td>
                                                        <td><?php echo htmlentities($row['emailId']); ?></td>
                                                        <td><?php echo htmlentities($row['msgBody']); ?></td>
                                                        <td><?php echo htmlentities(date('d M, Y h:i A',strtotime($row['PostingDate']))); ?></td>

                                                        <td><a href="manage-responses.php?rid=<?php echo htmlentities($row['id']); ?>&&action=res"><i class="ion-arrow-return-right" title="Restore this category"></i></a>
                                                            &nbsp;<a href="manage-responses.php?rid=<?php echo htmlentities($row['id']); ?>&&action=parmdel" title="Delete forever"> <i class="fa fa-trash-o" style="color: #f05050"></i> </td>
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