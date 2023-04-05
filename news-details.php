<?php
include('./config.php');

if (isset($_POST['submit'])) {
    //Verifying CSRF Token
    if (!empty($_POST['csrftoken'])) {
        if (hash_equals($_SESSION['token'], $_POST['csrftoken'])) {
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $comment = mysqli_real_escape_string($con, $_POST['comment']);
            $postid = intval($_GET['nid']);
            $myDate = date("Y-m-d G:i:s");

            $query = mysqli_query($con, "insert into comments(postId,name,email,comment,postingDate) values('$postid','$name','$email','$comment','$myDate')");
            if ($query) :
                echo "<script>alert('comment successfully submit. Comment will be display after admin review ');</script>";
                unset($_SESSION['token']);
            else :
                echo "<script>alert('Something went wrong. Please try again.');</script>";
            endif;
        }
    }
}

$pid = intval($_GET['nid']);

if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="eng">

<head>
    <title>World Time | News Details</title>
    <?php include('include/head.php'); ?>
</head>

<body>
    <div class="container-scroller">
        <?php include('include/navbar.php'); ?>
        <div class="content-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card" data-aos="fade-up">
                            <div class="card-body">

                                <?php
                                $query = mysqli_query($con, "SELECT newsposts.PostTitle,newsposts.PostingDate,newsposts.UpdationDate,newsposts.PostImage,newsposts.PostDetails,
                                newsposts.CategoryId,newsposts.SubCategoryId,newsposts.id as postId,
                                categorys.*,
                                subcategorys.SubCategoryId, subcategorys.Subcategory FROM newsposts 
                                JOIN categorys 
                                    ON newsposts.CategoryId = categorys.id
                                LEFT JOIN subcategorys 
                                    ON newsposts.SubCategoryId = subcategorys.SubCategoryId 
                                WHERE newsposts.id = '$pid'");
                                while ($row = mysqli_fetch_array($query)) {

                                ?>

                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <h2 class="card-title" style="text-align: justify;text-justify: inter-word;"><?php echo htmlentities($row['PostTitle']); ?></h2>
                                            <p>
                                                <b>Category : </b>
                                                <a href="category.php?catid=<?php echo htmlentities($row['id']) ?>">
                                                    <?php echo htmlentities($row['CategoryName']); ?>
                                                </a>
                                                |
                                                <?php if (isset($row['Subcategory'])) {
                                                    echo '<b>Sub Category : </b>' . htmlentities($row['Subcategory']) . ' | ';
                                                }
                                                ?>
                                                <b> Posted on : </b>
                                                <?php if ($row['UpdationDate'] == NULL) {
                                                    echo "<span class='mr-1'>" . date('M d, Y ', strtotime($row['PostingDate'])) . "</span>";
                                                } else {
                                                    echo "<span class='mr-1'>" . date('M d, Y ', strtotime($row['UpdationDate'])) . "</span>";
                                                }
                                                ?> (<?php include("include/get_time.php"); ?>)
                                            </p>
                                            <hr />

                                            <img class="img-fluid rounded" src="admin/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="<?php echo htmlentities($row['PostTitle']); ?>">

                                            <div class="card-text mt-3" style="text-align: justify;text-justify: inter-word;">
                                                <?php
                                                $pt = $row['PostDetails'];
                                                echo (substr($pt, 0));
                                                ?>
                                            </div>
                                        </div>

                                    </div>
                                <?php } ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card my-4">
                                            <h5 class="card-header">Leave a Comment:</h5>
                                            <div class="card-body">
                                                <form name="Comment" method="post">
                                                    <input type="hidden" name="csrftoken" value="<?php echo htmlentities($_SESSION['token']); ?>" />
                                                    <div class="form-group">
                                                        <input type="text" name="name" class="form-control" placeholder="Enter your fullname" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <input type="email" name="email" class="form-control" placeholder="Enter your Valid email" required>
                                                    </div>


                                                    <div class="form-group">
                                                        <textarea class="form-control" name="comment" rows="3" placeholder="Comment" required></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                                                </form>
                                            </div>
                                        </div>

                                        <!---Comment Display Section --->

                                        <div class="post-comment-section" style="border:none;Padding-top:0">
                                            <div class="comment-section">
                                                <h5 class="font-weight-600">Comments</h5>
                                                <div class="row">
                                                    <?php
                                                    $query = mysqli_query($con, "SELECT * FROM comments WHERE postId = '$pid' AND Is_Active = 1");
                                                    while ($row = mysqli_fetch_array($query)) {
                                                    ?>
                                                        <div class="col-md-6">
                                                            <div class="comment-box rounded">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="rotate-img">
                                                                        <img src="assets/images/user.png" alt="banner" class="img-fluid img-rounded mr-3">
                                                                    </div>
                                                                    <div>
                                                                        <p class="fs-16 font-weight-600 pt-2 line-height-xs">
                                                                            <?php echo htmlentities($row['name']); ?>
                                                                        </p>
                                                                        <p class="fs-12 mt-1 line-height-xs mr-1">
                                                                            <?php echo date("M d, Y ", strtotime($row['postingDate'])); ?>
                                                                            (<?php include("include/get_time.php"); ?>)
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <p class="fs-14 mt-3">
                                                                    <?php echo htmlentities($row['comment']); ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('include/footer.php'); ?>
    </div>
    <?php include('include/script.php'); ?>
</body>

</html>