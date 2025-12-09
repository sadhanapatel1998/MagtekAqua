<?php include('php-mailer.php'); ?>

<?php
ob_start();
?>

<section class="breadcrumb-area">
    <div class="breadcrumb-area-bg" style="background-image: url(assets/images/breadcrumb/breadcrumb-1.jpg);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content text-center">
                    <div class="title">
                        <h2>Contact Us</h2>
                    </div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                            <li class="active">Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Start Main Contact Form Area-->
<section class="main-contact-form-area">
    <div class="container">
        <div class="sec-title text-center">
            <div class="sub-title">
                <h5>Enquire With Us</h5>
            </div>
            <h2>We’re love to assist with<br> your enquiry!</h2>
            <div class="decor">
                <img src="assets/images/shape/decor.png" alt="">
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6">
                <div class="our-service-box">
                    <div class="contact-style1_form">
                        <div class="top-title">
                            <h3>Send Your Message</h3>
                        </div>

                        <div class="contact-form">
                            <form name="contact_form" class="default-form2" action="" method="post">

                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="input-box">
                                            <input type="text" name="name" placeholder="Full Name :"
                                                value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                                            <div class="icon"><i class="fa fa-user" aria-hidden="true"></i></div>
                                        </div>
                                        <div class="custom-error"><?php echo $nameErr ?? ''; ?></div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="input-box">
                                            <input type="email" name="email" placeholder="Email :"
                                                value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                                            <div class="icon"><i class="fa fa-envelope" aria-hidden="true"></i></div>
                                        </div>
                                        <div class="custom-error"><?php echo $emailErr ?? ''; ?></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="input-box">
                                            <input type="text" name="phone" placeholder="Phone :"
                                                value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                                            <div class="icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
                                        </div>
                                        <div class="custom-error"><?php echo $phoneErr ?? ''; ?></div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="input-box">
                                            <input type="text" name="subject" placeholder="Subject :"
                                                value="<?php echo htmlspecialchars($subject ?? ''); ?>">
                                            <div class="icon"><i class="fa fa-file" aria-hidden="true"></i></div>
                                        </div>
                                        <div class="custom-error"><?php echo $subjectErr ?? ''; ?></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="input-box two">
                                            <textarea name="message" placeholder="Enter your message..." required><?php 
                                               echo htmlspecialchars($message ?? ''); ?></textarea>
                                            <div class="icon"><i class="fa fa-text-width" aria-hidden="true"></i></div>
                                        </div>
                                        <div class="custom-error"><?php echo $messageErr ?? ''; ?></div>

                                        <div class="button-box">
                                            <input id="form_botcheck" name="form_botcheck" class="form-control"
                                                type="hidden" value="">
                                            <button class="btn-one" type="submit" data-loading-text="Please wait...">
                                                <span class="round"></span>
                                                <span class="txt">Send Message</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>


                    </div>
                </div>
            </div>


            <div class="col-xl-6">
                <div class="auto-container">
                    <div class="row">
                        <!--Start Single Contact Info Box-->
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="single-contact-info-box">
                                <div class="icon">
                                    <span class="icon-placeholder"></span>
                                </div>
                                <div class="text">
                                    <h3>Address</h3>
                                    <p>H-1/109, Garg Tower Netaji <br>Subhash Place, Pincode - 110034</p>
                                </div>
                            </div>
                        </div>
                        <!--End Single Contact Info Box-->
                        <!--Start Single Contact Info Box-->
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="single-contact-info-box">
                                <div class="icon">
                                    <span class="icon-calling"></span>
                                </div>
                                <div class="text">
                                    <h3>Phone</h3>
                                    <p>Mobile:
                                        <a href="tel:7428701361"> +91-7428701361</a>,
                                        <a href="tel:8595760152">+91-8595760152</a>,<br>
                                        <a href="tel:9312236003">+91-9312236003</a>,
                                        <a href="tel:9212748752">+91-9212748752</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--End Single Contact Info Box-->
                        <!--Start Single Contact Info Box-->
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="single-contact-info-box">
                                <div class="icon">
                                    <span class="icon-email"></span>
                                </div>
                                <div class="text">
                                    <h3>Email</h3>
                                    <p><a href="mailto:magtekaqua@gmail.com">magtekaqua@gmail.com</a></p>
                                </div>
                            </div>
                        </div>
                        <!--End Single Contact Info Box-->

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!--End Main Contact Form Area-->

<section>
    <div class="auto-container pb-80">
        <div class="contact-page-map-outer">
            <!--Map Canvas-->
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3499.8740094186705!2d77.14279158237565!3d28.693415218499158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d03ccdad03883%3A0xe3edefc10e4fdbee!2sGarg%20Tower%2C%20Netaji%20Subhash%20Place%2C%20Shakurpur%2C%20Delhi%2C%20110034!5e0!3m2!1sen!2sin!4v1763727031354!5m2!1sen!2sin"
                height="500" class="w-100" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>