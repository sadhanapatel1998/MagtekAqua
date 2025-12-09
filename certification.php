<?php
ob_start();
?>


<section class="breadcrumb-area mb-80">
    <div class="breadcrumb-area-bg" style="background-image: url(assets/images/breadcrumb/breadcrumb-1.jpg);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content text-center">
                    <div class="title">
                        <h2>Certification</h2>
                    </div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                            <li class="active">Certification</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Start Certificate Area-->
<section class="product-details-area pt-80">
    <div class="sec-title text-center">
        <div class="sub-title">
            <h5>Certification & Compliance</h5>
        </div>
        <h2>We’re committed to delivering<br> quality assured standards!</h2>
        <div class="decor">
            <img src="assets/images/shape/decor.png" alt="">
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="product-details-image-box">
                    <img src="assets/images/resources/ciertifiacte1.jpg" alt="Certificate 1">
                </div>
            </div>

            <div class="col-xl-6">
                <div class="product-details-image-box">
                    <img src="assets/images/resources/ciertifiacte2.jpg" alt="Certificate 1">
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Certificate Area-->



<?php
$content = ob_get_clean();
require 'layout.php';
?>