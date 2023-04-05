        <footer>
          <div class="footer-top">
            <div class="container">
              <div class="row">
                <div class="col-sm-5">
                  <img src="assets/images/logo.svg" class="footer-logo" alt="" />
                    
                  <h5 class="font-weight-normal mt-4 mb-5" style="text-align: justify;text-justify: inter-word;">
                    A news portal is one of the ways to reach the current information and technology news and market trends. Now a day's people use an online news portal or website to know the latest updates and news across the globe. It is flexible to read and get the latest news everywhere that you want via an online news portal.
                  </h5>
                  <h3 class="social-media mb-3">visiters</h3>
                  <?php
                    $sql = "SELECT * FROM visiters";
                    $result = $con->query($sql);
                    if(!$result)
                    {
                        die();
                    }
                    $num=mysqli_num_rows($result);
                  ?>
                  <h5><span class="badge badge-danger mr-1"><?php echo $num; ?></span></h5>
                    
                  </ul>
                </div>
                <div class="col-sm-4">
                  <h3 class="font-weight-bold mb-3">RECENT POSTS</h3>
                  <?php
                    $sql = "SELECT * FROM newsposts WHERE PostType='latest' AND Is_Active=1 ORDER BY id DESC LIMIT 3";
                    $result = $con->query($sql);
                    
                    if ($result->num_rows > 0) {
                      // output data of each row
                      while($row = $result->fetch_assoc()) { 
                  ?>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="footer-border-bottom pb-2">
                        <div class="row">
                          <div class="col-3">
                            <img
                              src="admin/postimages/<?php echo $row['PostImage'];?>"
                              alt="thumb"
                              class="img-fluid"
                            />
                          </div>
                          <div class="col-9">
                            <h5 class="font-weight-600">
                            <a href="news-details.php?nid=<?php echo htmlentities($row['id'])?>" target="_blank"><?php echo substr($row['PostTitle'],0,50);?></a>
                            </h5>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php 
                      }
                    }
                  ?> 
                </div>
                <div class="col-sm-3">
                  <h3 class="font-weight-bold mb-3">CATEGORIES</h3>
                  <?php
                    $sql = "SELECT * FROM categorys WHERE Is_Active=1 ORDER BY id ASC LIMIT 5";
                    $result = $con->query($sql);
                    
                    if ($result->num_rows > 0) {
                      // output data of each row
                      while($row = $result->fetch_assoc()) { 
                  ?>
                      
                  <div class="footer-border-bottom pb-2">
                    <div class="d-flex justify-content-between align-items-center">
                      <h5 class="mb-0 font-weight-600">
                        <a href='category.php?catid=<?php echo htmlentities($row['id'])?>'>
                          <?php echo htmlentities($row['CategoryName']);?>
                        </a>
                      </h5>
                      
                    </div>
                  </div>
                  <?php 
                      }
                    }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <div class="footer-bottom">
            <div class="container">
              <div class="row">
                <div class="col-sm-12">
                  <div class="d-sm-flex justify-content-between align-items-center">
                    <div class="fs-14 font-weight-600">
                      © 2023 @ <a href="https://extensionitsolutions.tech/" target="_blank" class="text-white"> WORLDTIME</a>. All rights reserved.
                    </div>
                    <div class="fs-14 font-weight-600">
                      Handcrafted by <a href="https://extensionitsolutions.tech/" target="_blank" class="text-white">TEAM</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </footer>