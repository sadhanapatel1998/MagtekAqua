<?php
ob_start();
?>

<!--Start Error Page Area-->
<section class="error-page-area full-height">
    <div class="error-page-area-bg"
        style="background-image: url(assets/images/parallax-background/error-page-area-bg.jpg);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="error-content text-center wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="error-content-bg" style="background-image: url(assets/images/shape/error-bg.png);">
                    </div>

                    <div class="title clr1">Thank You!</div>
                    <p class="mb-0"> Your enquiry has been successfully submitted.<br>
                        We appreciate you contacting us. Our team will reach out shortly.</p>

                    <div class="404-image">
                        <img src="assets/images/shape/thankyou.png" alt="Thank You">
                    </div>

                    <div class="btns-box pt-3">
                        <a class="btn-one" href="index.php" style="border:1px solid #fff">
                            <div class="round"></div>
                            <span class="txt">Back to Home</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Error Page Area-->


<?php
$content = ob_get_clean();
require 'layout.php';
?>