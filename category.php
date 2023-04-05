<?php
include('./config.php');
?>
<!DOCTYPE html>
<html lang="eng">

<head>
    <title>World Time | News Category</title>
    <?php include('include/head.php');

    if ($_GET['catid'] != '') {
        $_SESSION['catid'] = intval($_GET['catid']);
    }
    
    if (isset($_GET['pageno'])) {
        $pageno = $_GET['pageno'];
    } else {
        $pageno = 1;
    }
    $no_of_records_per_page = 7;
    $offset = ($pageno - 1) * $no_of_records_per_page;


    $pages_no_sql = "SELECT COUNT(*) FROM newsposts WHERE Is_Active=1 AND CategoryId=".$_SESSION['catid']."";
    $result = mysqli_query($con, $pages_no_sql);
    $total_rows = mysqli_fetch_array($result)[0];
    $pages_no = ceil($total_rows / $no_of_records_per_page);    

    ?>
</head>

<body>

    <div class="container-scroller">
        <div class="main-panel">
            <!-- partial:../partials/_navbar.html -->
            <?php include('include/navbar.php'); ?>
            <div class="content-wrapper">
                <div class="container">
                    <div class="col-sm-12 cat-card">
                        <div class="card" data-aos="fade-up">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <?php
                                        
                                        $one = 0;
                                        $query = mysqli_query($con, "SELECT newsposts.PostTitle,newsposts.PostingDate,newsposts.UpdationDate,newsposts.PostImage,newsposts.PostDetails,
                                newsposts.CategoryId,newsposts.SubCategoryId,newsposts.id as postId,
                                categorys.*,
                                subcategorys.SubCategoryId, subcategorys.Subcategory FROM newsposts 
                                JOIN categorys 
                                    ON newsposts.CategoryId = categorys.id
                                LEFT JOIN subcategorys 
                                    ON newsposts.SubCategoryId = subcategorys.SubCategoryId 
                                WHERE newsposts.CategoryId='" . $_SESSION['catid'] . "' and newsposts.Is_Active=1 ORDER BY newsposts.id desc LIMIT $offset, $no_of_records_per_page");
                                        $rowcount = mysqli_num_rows($query);
                                        if ($rowcount == 0) {
                                            echo '<h1 class="font-weight-600 mb-4">Currently news is not updated.</h1>';
                                        } else {
                                            while ($row = mysqli_fetch_array($query)) {
                                                $one++;

                                                if ($one == 1) {
                                                    echo '<h1 class="font-weight-600 mb-4">
                                                 ' . htmlentities($row["category"]) . ' News
                                                </h1>';
                                                } ?>

                                                <div class="row">
                                                    <div class="col-sm-4 grid-margin">
                                                        <div class="rotate-img">
                                                            <img src="admin/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="<?php echo htmlentities($row['PostTitle']); ?>" class="img-fluid" />
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-8 grid-margin">
                                                        <h4 class="mb-2 font-weight-300" style="text-align: justify;text-justify: inter-word;">
                                                            <?php echo truncate($row['PostTitle'], 50); ?>
                                                        </h4>
                                                        <p class="fs-13 text-muted mb-0">
                                                            <?php if ($row['UpdationDate'] == NULL) {
                                                                echo "<span class='mr-1'>" . date('M d, Y h:m A', strtotime($row['PostingDate'])) . "</span>";
                                                            } else {
                                                                echo "<span class='mr-1'>" . date('M d, Y h:m A', strtotime($row['UpdationDate'])) . "</span>";
                                                            }
                                                            ?> (<?php include("include/get_time.php"); ?>)
                                                        </p>
                                                        <div class="fs-15" style="text-align: justify;text-justify: inter-word;">
                                                            <?php echo truncate($row['PostDetails'], 150); ?>
                                                            <a href="news-details.php?nid=<?php echo htmlentities($row['id']) ?>" class="ml-3 btn btn-primary btn-sm">Read More &rarr;</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                            
                                            <ul class="pagination justify-content-center mb-1 p-0">
                                                <li class="page-item"><a href="?pageno=1&&catid=<?php echo $_SESSION['catid']; ?>" class="page-link">First</a></li>
                                                <li class="page-item <?php if ($pageno <= 1) { echo ' disabled'; } ?>">
                                                    <a href="<?php if ($pageno <= 1) { echo "?catid=".$_SESSION['catid']; } else { echo "?pageno=" . ($pageno - 1)."&&catid=".$_SESSION['catid'];} ?>" class="page-link">
                                                        Prev
                                                    </a>
                                                </li>
                                                <li class="page-item <?php if ($pageno >= $pages_no) { echo ' disabled'; } ?>">
                                                    <a href="<?php if ($pageno >= $pages_no) { echo '#'."&&catid=".$_SESSION['catid']; } else { echo "?pageno=" . ($pageno + 1)."&&catid=".$_SESSION['catid'];} ?>" class="page-link">
                                                        Next
                                                    </a>
                                                </li>
                                                <li class="page-item"><a href="?pageno=<?php echo $pages_no; ?>&&catid=<?php echo $_SESSION['catid'];?>" class="page-link">Last</a></li>
                                            </ul>
                                        <?php } ?>

                                    </div>
                                    <div class="col-lg-4">
                                        <h2 class="mb-4 text-primary font-weight-600">
                                            Latest news
                                        </h2>

                                        <?php
                                        $sql = "SELECT * FROM newsposts WHERE PostType='latest' AND Is_Active=1 ORDER BY id DESC LIMIT 3";
                                        $result = $con->query($sql);

                                        if ($result->num_rows > 0) {
                                            // output data of each row
                                            while ($row = $result->fetch_assoc()) {
                                        ?>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="border-bottom pb-4 pt-4">
                                                    <div class="row">
                                                        <div class="col-sm-8">
                                                            <h5 class="font-weight-600 mb-1" style="text-align: justify;text-justify: inter-word;">
                                                                <a href="news-details.php?nid=<?php echo htmlentities($row['id']) ?>" target="_blank">
                                                                    <?php echo truncate($row['PostTitle'],40); ?>
                                                                </a>
                                                            </h5>
                                                            <p class="fs-13 text-muted mb-0">
                                                                <span class="mr-2"><?php echo $row['PostAuthor']; ?>
                                                                </span><?php include("include/get_time.php"); ?>
                                                            </p>
                                                        </div>
                                                        <div class="col-sm-4">
                                                            <div class="rotate-img">
                                                                <img src="admin/postimages/<?php echo $row['PostImage']; ?>" alt="banner" class="img-fluid" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                            }
                                        } else {
                                            echo "<p class='text-danger'>no data found</p>";
                                        }
                                        ?>
                                        <div class="trending">
                                            <h2 class="mb-4 text-primary font-weight-600">
                                                Trending
                                            </h2>
                                            <?php
                                            $sql = "SELECT * FROM newsposts WHERE PostType='top' AND Is_Active=1 ORDER BY id DESC LIMIT 3";
                                            $result = $con->query($sql);

                                            if ($result->num_rows > 0) {
                                                // output data of each row
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <div class="mb-4">
                                                <div class="rotate-img">
                                                    <img src="admin/postimages/<?php echo $row['PostImage']; ?>" alt="banner" class="img-fluid" />
                                                </div>
                                                <h5 class="mt-3 font-weight-300" style="text-align: justify;text-justify: inter-word;">
                                                    <a href="news-details.php?nid=<?php echo htmlentities($row['id']) ?>" target="_blank">
                                                        <?php echo truncate($row['PostTitle'],70); ?>
                                                    </a>
                                                </h5>
                                                <p class="fs-13 text-muted mb-0">
                                                    <span class="mr-2"><?php echo $row['PostAuthor']; ?>
                                                    </span><?php include("include/get_time.php"); ?>
                                                </p>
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
            <!-- main-panel ends -->
            <?php include('include/footer.php'); ?>
            <!-- partial -->
        </div>
    </div>
    <?php include('include/script.php'); ?>
</body>

</html>