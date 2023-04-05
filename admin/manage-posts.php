<?php 
    $thisPage='Manage Post';

    include('../config.php');
    if(strlen($_SESSION['login'])==0)
    { 
        header('location:index.php');
    }
    else
    {
        if(isset($_GET['pid']))
        {
            $myDate = date("Y-m-d G:i:s");
            
            $postid=intval($_GET['pid']);
            $query=mysqli_query($con,"update newsposts SET Is_Active=0,UpdationDate='$myDate' where id='$postid'");
            if($query)
            {
                $msg="Post deleted ";
            }
            else
            {
                $error="Something went wrong . Please try again.";    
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
        <?php include('includes/topheader.php');?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php include('includes/leftsidebar.php');?>
        <div class="content-page">
            <!-- Start content -->
            <div class="content">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Manage Posts </h4>
                                <ol class="breadcrumb p-0 m-0">
                                    <li>
                                        <a href="#">Admin</a>
                                    </li>
                                    <li>
                                        <a href="#">Posts</a>
                                    </li>
                                    <li class="active">
                                        Manage Post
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
                                <div class="table-responsive">
                                    <table class="table table-colored table-centered table-inverse m-0">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Category</th>
                                                <th>Subcategory</th>
                                                <th>Post Type</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php
                                                $query=mysqli_query($con,"select newsposts.id as postid,newsposts.PostImage as PostImage,newsposts.PostTitle as title,categorys.CategoryName as category,subcategorys.Subcategory as subcategory,newsposts.Posttype as posttype from newsposts left join categorys on categorys.id=newsposts.CategoryId left join subcategorys on subcategorys.SubCategoryId=newsposts.SubCategoryId where newsposts.Is_Active=1 ");
                                                $rowcount=mysqli_num_rows($query);
                                                if($rowcount==0)
                                                {
                                                ?>
                                            <tr>

                                                <td colspan="5" class="text-center">
                                                    <h3 style="color:red">No record found</h3>
                                                </td>
                                            <tr>
                                                <?php 
                                                    } else {
                                                    while($row=mysqli_fetch_array($query))
                                                    {
                                                ?>
                                            <tr>
                                                <td><b><?php echo htmlentities($row['title']);?></b></td>
                                                <td><?php echo htmlentities($row['category'])?></td>
                                                <td><?php echo htmlentities($row['subcategory'])?></td>
                                                <td><?php echo htmlentities($row['posttype'])?></td>
                                                <td><a
                                                        href="edit-post.php?pid=<?php echo htmlentities($row['postid']);?>&&file=<?php echo htmlentities($row['PostImage']); ?>"><i
                                                            class="fa fa-pencil" style="color: #29b6f6;"></i></a>
                                                    &nbsp;<a
                                                        href="manage-posts.php?pid=<?php echo htmlentities($row['postid']);?>"
                                                        onclick="return confirm('Do you reaaly want to delete ?')"> <i
                                                            class="fa fa-trash-o" style="color: #f05050"></i></a> </td>
                                            </tr>
                                            <?php } }?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('includes/footer.php');?>
        </div>
    </div>
    <?php include('includes/script.php'); ?>
</body>

</html>
<?php } ?>