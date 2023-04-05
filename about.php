<?php
include('./config.php');
?>
<!DOCTYPE html>
<html lang="eng">

<head>
    <title>World Time | About Us</title>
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
                                <div class="aboutus-wrapper">
                                    <!-- <ol class="breadcrumb">
                                        <li class="breadcrumb-item">
                                        <a href="index">Home</a>
                                        </li>
                                        <li class="breadcrumb-item active">About</li>
                                    </ol> -->
                                    <?php
                                    $pagetype = 'aboutus';
                                    $query = mysqli_query($con, "select PageTitle,Description from webpages where PageName='$pagetype'");
                                    while ($row = mysqli_fetch_array($query)) {
                                    ?>

                                        <h1 class="mt-2 text-center">
                                            <?php echo htmlentities($row['PageTitle']) ?>
                                        </h1>
                                        <div class="post-comment-section">
                                            <p class="font-weight-600 fs-15" style="text-align: justify;text-justify: inter-word;">
                                                <?php echo $row['Description']; ?>
                                            </p>
                                        </div>
                                    <?php } ?>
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