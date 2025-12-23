<?php
if(isset($_POST['emailsubscibe']))
{
$subscriberemail=$_POST['subscriberemail'];
$sql ="SELECT SubscriberEmail FROM tblsubscribers WHERE SubscriberEmail=:subscriberemail";
$query= $dbh -> prepare($sql);
$query-> bindParam(':subscriberemail', $subscriberemail, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query -> rowCount() > 0)
{
echo "<script>alert('Already Subscribed.');</script>";
}
else{
$sql="INSERT INTO  tblsubscribers(SubscriberEmail) VALUES(:subscriberemail)";
$query = $dbh->prepare($sql);
$query->bindParam(':subscriberemail',$subscriberemail,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
echo "<script>alert('Subscribed successfully.');</script>";
}
else
{
echo "<script>alert('Something went wrong. Please try again');</script>";
}
}
}
?>

<!-- <footer>
  <div class="footer-top">
    <div class="container">
      <div class="row">

        <div class="col-md-6">
          <h6>About Us</h6>
          <ul>


          <li><a href="page.php?type=aboutus">About Us</a></li>
            <li><a href="page.php?type=faqs">FAQs</a></li>
            <li><a href="page.php?type=privacy">Privacy</a></li>
          <li><a href="page.php?type=terms">Terms of use</a></li>
               <li><a href="admin/">Admin Login</a></li>
          </ul>
        </div>

        <div class="col-md-3 col-sm-6">
          <h6>Subscribe Newsletter</h6>
          <div class="newsletter-form">
            <form method="post">
              <div class="form-group">
                <input type="email" name="subscriberemail" class="form-control newsletter-input" required placeholder="Enter Email Address" />
              </div>
              <button type="submit" name="emailsubscibe" class="btn btn-block">Subscribe <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </form>
            <p class="subscribed-text">*We send great deals and latest auto news to our subscribed users very week.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-md-push-6 text-right">
          <div class="footer_widget">
            <p>Connect with Us:</p>
            <ul>
              <li><a href="https://code-projects.org/"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
              <li><a href="https://code-projects.org/"><i class="fa fa-twitter-square" aria-hidden="true"></i></a></li>
              <li><a href="https://code-projects.org/"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
              <li><a href="https://code-projects.org/"><i class="fa fa-google-plus-square" aria-hidden="true"></i></a></li>
              <li><a href="https://code-projects.org/"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-md-pull-6">
          <p class="copy-right">Copyright &copy; 2018 Cars Rental Portal. Brought To You By <a href="https://code-projects.org/">Code-Projects</a></p>
        </div>
      </div>
    </div>
  </div>
</footer> -->


<div class="footer_bottom " style="    background: #151320 none repeat scroll 0 0; padding: 47px 0 33px ;">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-3 col-md-6">
                                    <div class="single_footer widget_description">
                                    <a href="index.php" style="    background: white; padding: 33px 25px;    border-radius: 6px;">
                                      <img src="assets/images/logg2.png" style="max-width: 141px;" alt="image"></a> 
                                    <div class="addresses_inner" style="margin-top: 33px;}">
                                            <div class="single_address">
                                                <p>
                                                    <span> Address: </span> <span>Your address goes here.</span>
                                                </p> 
	   
                                                <p>
                                                    <span> Phone: </span> <span>+12  2223 2223 22 </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="social__icon">
                                            <ul style="padding: 0;">
                                                <li>
                                                    <a class="facebook" href="#" title="Facebook"><i class="fa fa-facebook"></i></a>
                                                </li>
                                                <li>
                                                    <a class="google-plus" href="#" title="Google Plus"><i class="fa fa-google-plus"></i></a>
                                                </li>

                                                <li>
                                                    <a class="twitter" href="#" title="Twitter"><i class="fa fa-twitter"></i></a>
                                                </li>
                                                <li>
                                                    <a class="linkedin" href="#" title="Linkedin"><i class="fa fa-linkedin"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="single_footer footer_widget_menu">
                                        <div class="widget_title">
                                            <h3>Services</h3>
                                        </div>
                                        <ul  style="padding: 0;"> 
          <li><a href="page.php?type=aboutus">About Us</a></li>
            <li><a href="page.php?type=faqs">FAQs</a></li>
            <li><a href="page.php?type=privacy">Privacy</a></li>
          <li><a href="page.php?type=terms">Terms of use</a></li>
               <li><a href="admin/">Admin Login</a></li>
          </ul>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="single_footer footer_widget_menu">
                                        <div class="widget_title">
                                            <h3>Support</h3>
                                        </div>
                                        <ul  style="padding: 0;">
                                            <li><a href="#">QUeality</a></li>
                                            <li><a href="#">Order Details</a></li>
                                            <li><a href="#">Order Slips</a></li>
                                            <li><a href="#">Shipping</a></li>
                                            <li><a href="#">Store Deal</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="single_footer footer_widget_menu">
                                       <h6>Subscribe Newsletter</h6>
          <div class="newsletter-form">
            <form method="post">
              <div class="form-group">
                <input type="email" name="subscriberemail" class="form-control newsletter-input" required placeholder="Enter Email Address" />
              </div>
              <button type="submit" name="emailsubscibe" class="btn btn-block">Subscribe <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </form>
            <p style="color: white;" class="subscribed-text">*We send great deals and latest auto news to our subscribed users very week.</p>
          </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="copyright">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="copyright_inner text-center">
                                        <p>©  2025 Exporso Mede with by  <a class="text-white" href="" target="_blank">Arzoo Motors</a> </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>




