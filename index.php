<?php
include('./config.php');
include('./visiter.php');
?>
<!DOCTYPE html>
<html lang="eng">

<head>
	<title>World Time | Home</title>
	<?php include('include/head.php'); ?>
</head>

<body>
	<div class="container-scroller">
		<div class="main-panel">
			<?php include('include/navbar.php'); ?>
			<div class="content-wrapper">
				<div class="container">
					<div class="row" data-aos="fade-up">
						<!-- Banner News Code  starts Here -->
						<?php
						if (isset($_GET['pageno'])) {
							$pageno = $_GET['pageno'];
						} else {
							$pageno = 1;
						}
						$no_of_records_per_page = 5;
						$offset = ($pageno - 1) * $no_of_records_per_page;


						$total_pages_sql = "SELECT COUNT(*) FROM newsposts";
						$result = mysqli_query($con, $total_pages_sql);
						$total_rows = mysqli_fetch_array($result)[0];
						$total_pages = ceil($total_rows / $no_of_records_per_page);


						$sql = "SELECT * FROM newsposts  WHERE PostType='banner' AND Is_Active=1 ORDER BY id DESC LIMIT 3";
						$result = $con->query($sql);

						$image_count = 0;
						$button_html = '';
						$slider_html = '';

						if ($result->num_rows > 0) {
							while ($rows = $result->fetch_assoc()) {
								if ($rows["SubCategoryId"] != '0') {
									$sid = $rows["SubCategoryId"];
									$sql1 = "SELECT Subcategory FROM subcategorys WHERE SubCategoryId=$sid AND Is_Active=1";
									$result1 = $con->query($sql1);
									if ($result1->num_rows > 0) {
										while ($row1 = $result1->fetch_assoc()) {
											$CatTitle = $row1['Subcategory'];
										}
									}
								} else {
									$cid = $rows['CategoryId'];
									$sql1 = "SELECT CategoryName FROM categorys WHERE id=$cid AND Is_Active=1";
									$result1 = $con->query($sql1);
									if ($result1->num_rows > 0) {
										while ($row1 = $result1->fetch_assoc()) {
											$CatTitle = $row1['CategoryName'];
										}
									}
								}

								$active_class = "";
								if (!$image_count) {
									$active_class = 'active';
									$image_count = 1;
								}
								$image_count++;
								$slider_html .= "<div class='carousel-item position-relative " . $active_class . "'>";
								$slider_html .= "<img src='admin/postimages/" . $rows['PostImage'] . "' alt='banner' class='img-fluid'>";
								$slider_html .= "<div class='banner-content'>";
								$slider_html .= "<div class='badge badge-danger fs-12 font-weight-bold mb-3'>" . $CatTitle . "</div>";
								$slider_html .= "<h1 class='mb-0'><a href='news-details.php?nid=" . $rows['id'] . "'>" . truncate($rows['PostTitle'], 100) . "</a></h1>";
								$slider_html .= "<div class='fs-12'><span class='mr-2 bg-warning'>" . $rows['PostAuthor'] . "</span>";
								$slider_html .= "</div></div></div>";
							}
						}
						?>
						<div class="col-xl-8 stretch-card grid-margin">
							<div id="carouselExampleSlidesOnly" class="carousel slide position-relative" data-ride="carousel">
								<div class="carousel-inner">
									<?php echo $slider_html; ?>
								</div>
							</div>
						</div>
						<!-- Banner News code ends here -->
						<!-- Latest news code starts here -->
						<div class="col-xl-4 stretch-card grid-margin">
							<div class="card bg-dark text-white">
								<div class="card-body">
									<h2>Latest news</h2>
									<?php
									$sql = "SELECT * FROM newsposts WHERE PostType='latest' AND Is_Active=1 ORDER BY id DESC LIMIT 3";
									$result = $con->query($sql);

									if ($result->num_rows > 0) {
										// output data of each row
										while ($row = $result->fetch_assoc()) {
									?>
											<div class="d-flex border-bottom-blue pt-3 pb-3 align-items-center justify-content-between">
												<div class="pr-3">
													<h5>
														<a href="news-details.php?nid=<?php echo htmlentities($row['id']) ?>" target="_blank">
															<?php echo truncate($row['PostTitle'], 40); ?>
														</a>
													</h5>
													<div class="fs-12">
														<span class="mr-2"><?php echo $row['PostAuthor']; ?>
														</span><?php include("include/get_time.php"); ?>
													</div>
												</div>
												<div class="rotate-img">
													<img src="admin/postimages/<?php echo $row['PostImage']; ?>" alt="thumb" class="img-fluid img-lg" />
												</div>
											</div>
									<?php
										}
									}
									?>
								</div>
							</div>
						</div>
						<!-- Latest news code ends here -->
					</div>
					<div class="row" data-aos="fade-up">
						<div class="col-lg-3 stretch-card grid-margin">
							<div class="card category">
								<div class="card-body category">
									<div class="row">
										<div class="col">
											<h2>Category</h2>
										</div>
										<div class="col hideitbtn text-right">
											<button onclick="showHideDiv()" class="btn btn-primary">
												<i class="mdi mdi-format-align-justify" aria-hidden="true"></i>
											</button>
										</div>
									</div>
									<ul class="vertical-menu" id='myModal'>
										<?php
										$sql = "SELECT * FROM categorys WHERE Is_Active=1 ORDER BY id ASC";
										$result = $con->query($sql);

										if ($result->num_rows > 0) {
											// output data of each row
											while ($row = $result->fetch_assoc()) {
										?>
												<li>
													<a href="category.php?catid=<?php echo htmlentities($row['id']) ?>">
														<?php echo htmlentities($row['CategoryName']); ?>
													</a>
												</li>
										<?php
											}
										} else {
											echo "<p class='text-danger'>no data found</p>";
										}
										?>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-lg-9 stretch-card grid-margin">
							<div class="card">
								<div class="card-body">
									<?php
									$sql = "SELECT * FROM newsposts WHERE Is_Active=1 ORDER BY id DESC LIMIT $offset, $no_of_records_per_page";
									$result = $con->query($sql);

									if ($result->num_rows > 0) {
										// output data of each row
										while ($row = $result->fetch_assoc()) {
									?>
											<div class="row">
												<div class="col-sm-4 grid-margin">
													<div class="position-relative">
														<div class="rotate-img">
															<img src="admin/postimages/<?php echo $row['PostImage']; ?>" alt="thumb" class="img-fluid" />
														</div>
														<div class="badge-positioned">
															<?php
															if ($row["SubCategoryId"] != '0') {
																$idd = $row["SubCategoryId"];
																$sql1 = "SELECT Subcategory FROM subcategorys WHERE SubCategoryId=$idd AND Is_Active=1";
																$result1 = $con->query($sql1);

																if ($result1->num_rows > 0) {
																	while ($row1 = $result1->fetch_assoc()) {
																		echo '<span class="badge badge-danger font-weight-bold">' . $row1['Subcategory'] . '</span>';
																	}
																}
															} else {
																$idd = $row["CategoryId"];
																$sql1 = "SELECT CategoryName FROM categorys WHERE id=$idd AND Is_Active=1";
																$result1 = $con->query($sql1);

																if ($result1->num_rows > 0) {
																	while ($row1 = $result1->fetch_assoc()) {
																		echo '<span class="badge badge-danger font-weight-bold">' . $row1['CategoryName'] . '</span>';
																	}
																}
															}
															?>
														</div>
													</div>
												</div>
												<div class="col-sm-8  grid-margin">
													<h4 class="mb-2 font-weight-300">
														<?php echo truncate($row['PostTitle'], 50); ?>
													</h4>
													<div class="fs-13 mb-2">
														<span class="mr-2"><?php echo $row['PostAuthor']; ?>
														</span><?php include("include/get_time.php"); ?>
													</div>
													<div class="fs-15">
														<?php echo truncate($row['PostDetails'], 200) ?>
														<a href="news-details.php?nid=<?php echo htmlentities($row['id']) ?>" class="ml-3 btn btn-primary btn-sm">Read More &rarr;</a>
														</p>
													</div>
												</div>
											</div>
									<?php
										}
									}
									?>
								</div>
								<ul class="pagination justify-content-center" style="padding: 0 !important;">
									<li class="page-item"><a href="?pageno=1" class="page-link">First</a></li>
									<li class="<?php if ($pageno <= 1) {
													echo 'disabled';
												} ?> page-item">
										<a href="<?php if ($pageno <= 1) {
														echo '#';
													} else {
														echo "?pageno=" . ($pageno - 1);
													} ?>" class="page-link">Prev</a>
									</li>
									<li class="<?php if ($pageno >= $total_pages) {
													echo 'disabled';
												} ?> page-item">
										<a href="<?php if ($pageno >= $total_pages) {
														echo '#';
													} else {
														echo "?pageno=" . ($pageno + 1);
													} ?> " class="page-link">Next</a>
									</li>
									<li class="page-item"><a href="?pageno=<?php echo $total_pages; ?>" class="page-link">Last</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- main-panel ends -->
			<!-- partial:partials/_footer.html -->
			<?php include('include/footer.php'); ?>
			<!-- partial -->
		</div>
	</div>
	<?php include('include/script.php'); ?>
</body>

</html>