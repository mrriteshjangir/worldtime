<?php
include('./config.php');
?>
<!DOCTYPE html>
<html lang="eng">

<head>
    <title>World Time | Our Team</title>
    <?php include('include/head.php'); ?>
</head>

<body>
    <div class="container-scroller">
        <?php include('include/navbar.php'); ?>
        <div class="content-wrapper">
            <div class="container">
                <div class="col-sm-12 cat-card">
                    <div class="card" data-aos="fade-up">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h1 class="mt-2 text-center">
                                        Meet Our Team
                                    </h1>
                                    <div class="post-comment-section">
                                        <div class="row">
                                            <?php
                                            $sql = "SELECT * FROM members WHERE  Is_Active=1 ORDER BY id DESC";
                                            $result = $con->query($sql);

                                            if ($result->num_rows > 0) {
                                                // output data of each row
                                                while ($row = $result->fetch_assoc()) {
                                            ?>

                                                    <div class="col-sm-3">
                                                        <div class="post-author">
                                                            <div class="rotate-img">
                                                                <img src="admin/postimages/<?php echo $row['Image']; ?>" alt="<?php echo $row['Name']; ?>" class="img-fluid" />
                                                            </div>
                                                            <div class="post-author-content">
                                                                <h5 class="mb-1 text-center">
                                                                    <?php echo $row['Name']; ?>
                                                                </h5>
                                                                <p class="fs-13 text-muted mb-0 text-center">
                                                                    <span class="mr-2"><?php echo $row['Designation']; ?> </span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php
                                                }
                                            } else {
                                                echo "<p class='text-danger'>no data found</p>";
                                            }
                                            ?>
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