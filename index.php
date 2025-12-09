<?php include('php-mailer.php'); ?>
<?php
$sliderProducts = [
    [
        "img" => "assets/images/services/mineral-water-plant-circle.jpg",
        "title" => "Mineral Water Plant",
        "desc" => "Designed to produce safe, purified mineral water with consistent quality output.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/vertical-horizontal-multistage-centrifugal-pumps.jpg",
        "title" => "Vertical & Horizontal Multistage Centrifugal Pumps",
        "desc" => "High-performance pumps engineered for strong water flow.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/utc-ocea2.jpg",
        "title" => "UTC - OCEAN (Under the Counter)",
        "desc" => "A compact and efficient system designed to deliver clean drinking water daily.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/magnetic-water-conditioner-system.jpg",
        "title" => "Magnetic Water Conditioner System",
        "desc" => "No-Chemical solution that reduces scaling and improves water flow naturally.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/1000-lph-ro-plant.jpg",
        "title" => "1000 Lph Ro Plant",
        "desc" => "A reliable purification plant providing large-scale clean water for heavy usage.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/magic-crystal-structured-water-softener.jpg",
        "title" => "Magtek Magic' Crystal Structured Water Softener",
        "desc" => "Transforms hard water into soft water using advanced technology.",
        "link" => "product-details.html"
    ],
];
?>


<?php
ob_start();
?>

<!-- Start Main Slider -->
<section class='main-slider style2'>
    <div class='slider-box'>
        <!-- Banner Carousel -->
        <div class='banner-carousel owl-theme owl-carousel'>
            <!-- Slide -->
            <div class=''>
                <img src="assets/images/banner/b1.jpg" alt="">
            </div>
            <!-- Slide -->
           <div class=''>
                <img src="assets/images/banner/b2.jpg" alt="">
            </div> 
            <!-- Slide -->
            <!-- <div class='slide'>
                <div class='image-layer' style='background-image:url(assets/images/slides/slide-v2-3.jpg)'></div>
                <div class='auto-container'>
                    <div class='content text-center'>
                        <div class='sub-title'>
                            <h6>delivery services in USA</h6>
                        </div>
                        <div class='big-title'>
                            <h2>Aguapure Dealer<br> is Closer than You Think</h2>
                        </div>
                        <div class='text'>
                            <p>Duty obligations business it will frequently occur that pleasures.</p>
                        </div>
                        <div class='btns-box center'>
                            <a class='btn-one' href='about-us.php'>
                                <div class='round'></div>
                                <span class='txt'>Read More</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div> -->

        </div>
    </div>
</section>
<!-- End Main Slider -->

<!--Start feature Style2 Area-->
<div class='why-our-service'>
    <div class='auto-container'>
        <div class='row'>
            <div class='col-xl-3  col-md-6 col-sm-6'>
                <div class='why-service-block text-center'>
                    <div class='icon-holder'>
                        <div class='icon-bg'
                            style='background-image: url(assets/images/shape/why-service-icon-bg.png);'></div>
                        <div class='icon-bg-overlay'
                            style='background-image: url(assets/images/shape/why-service-icon-overlay-bg.png);'></div>
                        <span class='icon-water-drop-1'></span>
                    </div>
                    <div class='title'>
                        <h3><a href='#'>High Quality</a></h3>
                    </div>
                    <div class='text'>
                        <p>Delivering consistently pure water through advanced technology.</p>
                    </div>
                </div>
            </div>
            <div class='col-xl-3 col-md-6 col-sm-6'>
                <div class='why-service-block text-center'>
                    <div class='icon-holder'>
                        <div class='icon-bg'
                            style='background-image: url(assets/images/shape/why-service-icon-bg.png);'></div>
                        <div class='icon-bg-overlay'
                            style='background-image: url(assets/images/shape/why-service-icon-overlay-bg.png);'></div>
                        <span class='icon-truck'></span>
                    </div>
                    <div class='title'>
                        <h3><a href='#'>Fast Delivery</a></h3>
                    </div>
                    <div class='text'>
                        <p>Ensuring quick delivery and smooth installation with our expert technical team.</p>
                    </div>
                </div>
            </div>
            <div class='col-xl-3 col-md-6 col-sm-6'>
                <div class='why-service-block text-center'>
                    <div class='icon-holder'>
                        <div class='icon-bg'
                            style='background-image: url(assets/images/shape/why-service-icon-bg.png);'></div>
                        <div class='icon-bg-overlay'
                            style='background-image: url(assets/images/shape/why-service-icon-overlay-bg.png);'></div>
                        <span class='icon-hand'></span>
                    </div>
                    <div class='title'>
                        <h3><a href='#'>Cost-Effective</a></h3>
                    </div>
                    <div class='text'>
                        <p>Providing long-lasting performance with minimal maintenance.</p>
                    </div>
                </div>
            </div>
            <div class='col-xl-3 col-md-6 col-sm-6'>
                <div class='why-service-block text-center'>
                    <div class='icon-holder'>
                        <div class='icon-bg'
                            style='background-image: url(assets/images/shape/why-service-icon-bg.png);'></div>
                        <div class='icon-bg-overlay'
                            style='background-image: url(assets/images/shape/why-service-icon-overlay-bg.png);'></div>
                        <span class='icon-shield'></span>
                    </div>
                    <div class='title'>
                        <h3><a href='#'>Sustainable</a></h3>
                    </div>
                    <div class='text'>
                        <p>Promoting eco-friendly water treatment with innovative zero-wastage technology.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!--End feature Style2 Area-->

<!--Start About Style2 Area-->
<section class='about-style2-area my-80'>
    <div class='auto-container'>
        <div class='row'>
            <div class='col-xl-6'>
                <!-- Visible on large screens (lg and above) -->
                <div class="about-style2-image-box wow slideInLeft d-none d-xl-block" data-wow-delay="100ms"
                    data-wow-duration="2500ms">
                    <img src="assets/images/about/about2.jpg" alt="" class="img-fluid">
                </div>

                <!-- Visible on small & medium screens -->
                <div class="about-style2-image-box wow slideInLeft d-block d-xl-none" data-wow-delay="100ms"
                    data-wow-duration="2500ms">
                    <img src="assets/images/about/about3.jpg" alt="" class="img-fluid">
                </div>
            </div>
            <div class='col-xl-6'>
                <div class='about-style2_content'>
                    <div class='sec-title'>
                        <div class='sub-title'>
                            <h5>Who we are</h5>
                        </div>
                        <h2>Sustainable Solutions<br> for Every Drop</h2>
                        <div class='decor'>
                            <img src='assets/images/shape/decor.png' alt=''>
                        </div>
                    </div>
                    <div class='inner-content'>
                        <div class='text pb-2'>
                            <p class='text-justify'>We are a pioneer for providing energy-efficient water treatment
                                products;
                                with a team of
                                highly skilled professionals and years of expertise, we have developed a futuristic
                                technology
                                that ensures purity in every drop.<br>
                                Our products provide greater efficiency and requires minimum to no maintenance.
                                Additionally, we as a company have
                                ensured that every precious drop of water that passes through our machine system isn’t
                                wasted, ensuring a sustainable
                                ecological system.
                            </p>
                        </div>
                    </div>
                    <div class='blog-details-text-2 pt-0 text-justify'>
                        <h3 class='mb-2'>Magtek Aqua Technology</h3>
                        <ul>
                            <li> A unique rotational system of magnetic field is incorporated in a section of pipe to
                                restructure
                                the large water molecules into smaller ones.</li>
                            <li>The restructured water clusters are smooth & light, preventing the deposition of Calcium
                                and
                                Magnesium that cause scaling, restructuring of water bring a positive change in the
                                physical and chemical properties of
                                the water. </li>
                        </ul>
                        <div class='btn-box text-right'>
                            <a class='btn-one' href='about-us.php'>
                                <div class='round'></div>
                                <span class='txt'>Learn More</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>
<!--End About Style2 Area-->

<!--Start Working process Style2 area -->

<!--Start Shop Style2 Area-->
<section class='shop-style2-area bg-none product-section'>
    <div class='auto-container'>
        <div class='shop-style2_top'>
            <div class='sec-title'>
                <div class='sub-title'>
                    <h5 style='color:#68E0C7'>Our Products</h5>
                </div>
                <h2 class='text-white'>Delivered to your door</h2>
                <div class='decor'>
                    <img src='assets/images/shape/decor.png' alt=''>
                </div>
            </div>
            <div class='btn-box'>
                <a class='btn-one' href='products.php'>
                    <div class='round'></div>
                    <span class='txt'>View More</span>
                </a>
            </div>
        </div>

        <div class='row'>
            <div class='col-xl-12'>
                <div class='theme_carousel shop-carousel_1 owl-dot-style1 owl-theme owl-carousel' data-options='{
                "loop": true,
                "margin": 30,
                "autoheight": true,
                "lazyload": true,
                "nav": true,
                "navText": ["<i class=\"fa fa-chevron-left\"></i>", "<i class=\"fa fa-chevron-right\"></i>"],
                "dots": true,
                "autoplay": false,
                "autoplayTimeout": 6000,
                "smartSpeed": 300,
                "responsive": {
                    "0": { "items": 1 },
                    "600": { "items": 2 },
                    "768": { "items": 2 },
                    "992": { "items": 3 },
                    "1200": { "items": 3 },
                    "1400": { "items": 4 }
                }
            }'>

                    <?php foreach ($sliderProducts as $slide): ?>
                    <div class='single-shop-item single-shop-item--style2 mb-0'>
                        <div class='single-service-style1 text-center'>
                            <div class='single-service-style1__bg'
                                style='background-image: url(assets/images/shape/single-service-box-bg-2.png);'></div>

                            <div class='img-holder'>
                                <div class='inner'>
                                    <img src='<?= $slide["img"] ?>' alt='<?= $slide["title"] ?>'>
                                </div>
                            </div>

                            <div class='title-holder'>
                                <h3><a href='<?= $slide["link"] ?>'><?= $slide["title"] ?></a></h3>
                                <div class='inner-text'>
                                    <p><?= $slide["desc"] ?></p>
                                </div>
                                <div class='readmore-button'>
                                    <a href="#" class="open-enquiry" data-title="<?= $slide['title'] ?>">
                                        <span class="icon-right-arrow"></span>Enquire Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

</section>
<!--End Shop Style2 Area-->

<!--Start why-choose us-->
<section class='project-details-area'>
    <div class='container'>
        <div class='row'>
            <div class='col-xl-4'>
                <div class='project-details-content-1'>
                    <div class='sec-title'>
                        <div class='sub-title'>
                            <h5>Why Choose Us</h5>
                        </div>
                        <h2>Why Choose Us?</h2>
                    </div>
                    <div class='inner-content'>
                        <p>Magtek Aqua has a water advantage that cannot be matched:</p>
                        <p>Magtek Aqua delivers unmatched purity, advanced filtration, and consistent taste offering a
                            superior water experience that ensures health, trust, and long-lasting reliability.</p>
                        <div class='btns-box'>
                            <a class='btn-two' href='about-us.php'><span class='icon-right-arrow'></span>Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class='col-xl-8'>
                <div class='project-info-box'>
                    <div class='img-box'>
                        <img src='assets/images/resources/vedio.gif' alt=''>
                    </div>
                </div>
            </div>

        </div>

        <div class='row'>
            <div class='col-xl-12'>
                <div class='project-details-content-2'>
                    <ul>
                        <li>
                            <div class='left'>
                                <div class='icon'>
                                    <img src='assets/images/icon/wc-1.png' alt='icon-1'>
                                </div>
                                <div class='title'>
                                    <h3>Lucidity Enhancement </h3>
                                </div>
                            </div>
                            <div class='right'>
                                <div class='top'>
                                    <p> A Magtek Aqua pure filtered water will
                                        enhance your daily level of hydration. Our water removes the
                                        aggregation of water contents and fluoride and restructures heavy
                                        metals to form 100 full-body water.</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class='left'>
                                <div class='icon'>
                                    <img src='assets/images/icon/wc-2.png' alt='icon-1'>
                                </div>
                                <div class='title'>
                                    <h3>Stop breakouts</h3>
                                </div>
                            </div>
                            <div class='right'>
                                <div class='top'>
                                    <p>Uncontaminated water is hydrating and has a
                                        number of merits. It does not only keep skin moist but also balances
                                        the skin, and it also removes the toxins that may be harmful to the
                                        skin;
                                        bathing water flowing out of our filter system assists in keeping
                                        your skin shiny.</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class='left'>
                                <div class='icon'>
                                    <img src='assets/images/icon/wc-3.png' alt='icon-1'>
                                </div>
                                <div class='title'>
                                    <h3>Better Digestion</h3>
                                </div>
                            </div>
                            <div class='right'>
                                <div class='top'>
                                    <p>Pure water will contribute to flushing the toxins and
                                        waste in your body that could increase your digestion. It ensures that
                                        the enzymes and acids in your stomach are active such that it helps
                                        to avoid conditions such as indigestion and uneasy feelings.</p>
                                </div>
                            </div>
                        </li>

                        <li>
                            <div class='left'>
                                <div class='icon'>
                                    <img src='assets/images/icon/wc-4.png' alt='icon-1'>
                                </div>
                                <div class='title'>
                                    <h3> Sports Performance</h3>
                                </div>
                            </div>
                            <div class='right'>
                                <div class='top'>
                                    <p>Pure water is not completely ineffective in sports
                                        performance because it keeps the body at the optimal level of water
                                        required for endurance, muscle functioning and thermoregulation. It
                                        forms the amount of energy and concentration of the mind and helps
                                        one to recover after the labour performed by rendering the waste
                                        products.</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>
<!--End why-choose us-->

<!-- Start Fact Counter Area-->
<section class='fact-counter-area fact-counter-area--style2 custom-fact-counter-area'>
    <div class='auto-container '>
        <div class='sec-title text-center pb-3'>
            <div class='sub-title'>
                <h5 style="color:#97e9d">72% of it is water</h5>
            </div>
            <h2 class='sec-title text-center text-white'>Pure Water, Perfectly Delivered</h2>
        </div>
        <div class='row pb-50'>
            <div class='col-lg-10 mx-auto'>
                <div class='row'>
                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-2.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='75'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Heart</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-3.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='82'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Blood</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-4.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='85'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Brain</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>

                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-5.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='22'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Bone</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>

                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-6.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='80'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Kidney</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>
                    <div class='col-lg-2 col-md-6 col-sm-4  col-6'>
                        <div class='fact-counter_box'>
                            <li class='single-fact-counter wow' data-wow-delay='200ms' data-wow-duration='1500ms'>
                                <div class='border-box-div'>
                                    <div class='border-box'>
                                        <img src='assets/images/icon/ci-7.png' alt='icon'>
                                    </div>
                                </div>
                                <div class='outer-box'>
                                    <div class='count-outer count-box'>
                                        <span class='count-text' data-speed='3000' data-stop='70'>0</span>
                                        <span class='k'>%</span>
                                    </div>
                                    <div class='title'>
                                        <h6>Skin</h6>
                                    </div>
                                </div>
                            </li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Fact Counter Area-->

<section class='choose-style1-area pb-0 pt-80'>
    <div class='container'>
        <div class='row'>
            <div class='col-xl-4 col-lg-4 order-1 order-lg-01'>
                <div class='choose-style1_image-box'>
                    <img src='assets/images/resources/side1.png' alt=''>
                    <div class='round-box js-tilt paroller d-none'>
                        <h3>No<br> Minimum<br> Order</h3>
                    </div>
                </div>
            </div>
            <div class='col-xl-8 col-lg-8 order-0 order-lg-1'>
                <div class='choose-style1-content'>
                    <div class='sec-title'>
                        <div class='sub-title'>
                            <h5>Benefits of De Clustered</h5>
                        </div>
                        <h2> Alkaline Water to Human<br> Health</h2>
                        <div class='decor'>
                            <img src='assets/images/shape/decor.png' alt=''>
                        </div>
                    </div>
                    <div class='inner-content'>
                        <div class='shape'>
                            <img src='assets/images/resources/center-shape1.png' alt=''>
                        </div>
                        <ul class='clearfix'>
                            <li class='wow fadeInLeft' data-wow-delay='100ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Helps body cells to grow & reproduce</h3>
                                </div>
                            </li>
                            <li class='wow fadeInRight' data-wow-delay='100ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Required by the brain to manufacture
                                        hormones and Neurotransmitters</h3>
                                </div>
                            </li>
                        </ul>
                        <ul class='clearfix'>
                            <li class='wow fadeInLeft' data-wow-delay='300ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3>Flushes body waste, primarily urine</h3>
                                </div>
                            </li>
                            <li class='wow fadeInRight' data-wow-delay='300ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Converts food to components essential
                                        for survival - digestion</h3>
                                </div>
                            </li>
                        </ul>
                        <ul class='clearfix'>
                            <li class='wow fadeInLeft' data-wow-delay='500ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3>Helps deliver oxygen all over the
                                        body</h3>
                                </div>
                            </li>
                            <li class='wow fadeInRight' data-wow-delay='600ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Helps body cells to grow & reproduce</h3>
                                </div>
                            </li>
                        </ul>

                        <ul class='clearfix'>
                            <li class='wow fadeInLeft' data-wow-delay='500ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3>Water is the major component of
                                        most body parts</h3>
                                </div>
                            </li>
                            <li class='wow fadeInRight' data-wow-delay='600ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Regulates body temperature</h3>
                                </div>
                            </li>
                        </ul>

                        <ul class='clearfix'>
                            <li class='wow fadeInLeft' data-wow-delay='500ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Keeps mucosal membranes moist</h3>
                                </div>
                            </li>
                            <li class='wow fadeInRight' data-wow-delay='600ms' data-wow-duration='1500ms'>
                                <div class='icon'>
                                    <div class='icon-bg'
                                        style='background-image: url(assets/images/shape/thm-shape-1.png);'></div>
                                    <span class='icon-water-drop-1'></span>
                                </div>
                                <div class='text'>
                                    <h3> Acts as a shock absorber for brains
                                        and spinal cord</h3>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Start Working process area -->
<section class="working-process-area">
    <div class="working-process-area-bg"
        style="background-image: url(assets/images/parallax-background/working-process-area-bg.jpg);"></div>
    <div class="container">
        <div class="sec-title text-center">
            <div class="sub-title">
                <h5 style="color:#69e0c7">Needs we Meet</h5>
            </div>
            <h2 class="clr_white">Waste Free and Efficient <br> Water Management</h2>
            <div class="decor">
                <img src="assets/images/shape/decor.png" alt="">
            </div>
        </div>
        <div class="row">
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>Purified water supply to every household</h3>
                        <p>We ensure clean, safe, and purified water reaches every home, giving families access to
                            healthy drinking water without hassle.</p>
                    </div>
                    <!-- <div class="icon">
                        <span class="icon-order"></span>
                    </div> -->
                </div>
            </div>
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>Maintenance-free</h3>
                        <p>Our system operates efficiently without the need for regular servicing, saving you time,
                            effort, and additional maintenance cost, ensuring hassle-free performance.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>No compromise on health and safety</h3>
                        <p>Every drop of water is processed to meet strict safety standards, protecting your family from
                            impurities and health risks.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>Easy installation</h3>
                        <p>The setup process is smooth and quick, requiring minimal effort and ensuring your system is
                            up and running without delays, delivering seamless daily operation and reliability.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>Energy-saving, chemical-free system</h3>
                        <p>Our advanced technology uses less energy and eliminates the need for harmful chemicals,
                            making it eco-friendly and sustainable.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="single-working-process wow fadeInUp" data-wow-delay="500ms" data-wow-duration="1500ms">
                    <div class="counting-box clearfix">
                        <div class="text">
                            <h6>Step</h6>
                        </div>
                        <div class="count"></div>
                    </div>
                    <div class="content">
                        <h3>Disinfects water from dangerous toxins</h3>
                        <p>The system effectively removes toxins, pathogens, and other contaminants, giving you water
                            that is completely safe for consumption.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Working process area -->

<!--Start Enquiry Area-->
<section class="features-style1-area">
    <div class="auto-container px-0">
        <div class="row">
            <div class="col-xl-6">
                <div class="features-style1_one-content">
                    <div class="features-style1_one-content-bg"
                        style="background-image: url(assets/images/resources/features-style1_one-content-bg.jpg);">
                    </div>
                    <div class="inner-content">
                        <div class="contact-style1-content">
                            <div class="shape1 d-none" data-aos="fade-right" data-aos-easing="linear"
                                data-aos-duration="2000">
                                <img class="paroller-2" src="assets/images/shape/thm-shape-2.png" alt="">
                            </div>
                            <div class="sec-title">
                                <div class="sub-title">
                                    <h5>Get In Touch</h5>
                                </div>
                                <h2>Love to assist <br>with your enquiry!</h2>
                                <div class="decor">
                                    <img src="assets/images/shape/decor.png" alt="">
                                </div>
                            </div>
                            <div class="text">
                                <p>Please feel free to call us with any questions or to set<br> up your account.</p>
                            </div>
                            <div class="inner-content">
                                <div class="quick-contact-box">
                                    <div class="icon">
                                        <span class="icon-calling"></span>
                                    </div>
                                    <div class="title">
                                        <h3>Quick Contact</h3>
                                        <h2><a href="tel:7428701361">+91 7428701361</a></h2>
                                    </div>
                                </div>

                                <div class="btn-box" style="visibility:hidden">
                                    <a class="btn-one" href="#">
                                        <div class="round"></div>
                                        <span class="txt">Call Back</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-5">
                <div class="contact-form-box1">
                    <div class="top-title">
                        <h4>Enquire With Our Team</h4>
                    </div>
                    <form name="contact_form" class="default-form1" action="" method="post">

                        <div class="input-box">
                            <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                placeholder="Your Name" required>
                            <div class="icon"><i class="fa fa-user" aria-hidden="true" style="margin-top: 20px;"></i>
                            </div>
                        </div>
                        <div class="custom-error"><?php echo $nameErr ?? ''; ?></div>

                        <div class="input-box">
                            <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                placeholder="Email Address" required>
                            <div class="icon"><i class="fa fa-envelope" aria-hidden="true"
                                    style="margin-top: 20px;"></i></div>
                        </div>
                        <div class="custom-error"><?php echo $emailErr ?? ''; ?></div>

                        <div class="input-box">
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                placeholder="Phone">
                            <div class="icon"><i class="fa fa-phone" aria-hidden="true" style="margin-top: 20px;"></i>
                            </div>
                        </div>
                        <div class="custom-error"><?php echo $phoneErr ?? ''; ?></div>

                        <div class="input-box">
                            <input type="text" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>"
                                placeholder="Subject">
                            <div class="icon"><i class="fa fa-cog" aria-hidden="true" style="margin-top: 20px;"></i>
                            </div>
                        </div>
                        <div class="custom-error"><?php echo $subjectErr ?? ''; ?></div>

                        <!-- HIDDEN MESSAGE FIELD so PHP still receives data -->
                        <input type="hidden" name="message" value="No message provided">

                        <div class="button-box d-flex justify-content-center">
                            <div class="d-flex align-items-center">
                                <button class="btn-one" type="submit" data-loading-text="Please wait...">
                                    <span class="round"></span>
                                    <span class="txt">Send Message</span>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Enquiry Area-->


<section class='testimonials-style1-area'>
    <div class='auto-container'>
        <div class="sec-title text-center mb-4 pb-0">
            <div class="sub-title">
                <h5>Testimonials</h5>
            </div>
            <h2>Here's what our customers<br> say about us</h2>
            <div class="decor">
                <img src="assets/images/shape/decor.png" alt="">
            </div>
        </div>

        <div class='row'>
            <div class='col-xl-12'>
                <div class='theme_carousel shop-carousel_1 owl-dot-style1 owl-theme owl-carousel' data-options='{
                         "loop": true,
                         "margin": 30,
                         "autoheight": true,
                         "lazyload": true,
                         "nav": true,
                         "navText": ["<i class=\"fa fa-chevron-left\"></i>", "<i class=\"fa fa-chevron-right\"></i>"],
                         "dots": true,
                         "autoplay": false,
                         "autoplayTimeout": 6000,
                         "smartSpeed": 300,
                         "responsive": {
                           "0": { "items": 1 },
                           "600": { "items": 2 },
                           "768": { "items": 2 },
                           "992": { "items": 3 },
                           "1200": { "items": 4 }
                         }
                       }'>

                    <!-- Testimonial 1 -->
                    <div class="single-testimonials-style1">
                        <div class="img-box">
                            <img src="assets/images/testimonial/testimonial-v1-2.jpg" alt="">
                            <div class="round-1"></div>
                            <div class="round-2"></div>
                        </div>
                        <div class="inner-content">
                            <div class="content-box">
                                <div class="rateing-box">
                                    <ul>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                    </ul>
                                </div>
                                <h4>Aarav Mehta</h4>
                                <p class="mb-0">We are extremely satisfied with Magtek Aqua’s water treatment system.
                                    The purity is excellent, service is quick, and the overall experience has been
                                    hassle-free.</p>

                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="single-testimonials-style1">
                        <div class="img-box">
                            <img src="assets/images/testimonial/testimonial-v1-3.jpg" alt="">
                            <div class="round-1"></div>
                            <div class="round-2"></div>
                        </div>
                        <div class="inner-content">
                            <div class="content-box">
                                <div class="rateing-box">
                                    <ul>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                    </ul>
                                </div>
                                <h4>Sneha Deshmukh</h4>
                                <p class="mb-0">Magtek Aqua provided outstanding quality and reliable performance. Their
                                    team is professional, responsive, and the technology is truly impressive for daily
                                    use.</p>

                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="single-testimonials-style1">
                        <div class="img-box">
                            <img src="assets/images/testimonial/testimonial-v1-4.jpg" alt="">
                            <div class="round-1"></div>
                            <div class="round-2"></div>
                        </div>
                        <div class="inner-content">
                            <div class="content-box">
                                <div class="rateing-box">
                                    <ul>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                    </ul>
                                </div>
                                <h4>Rohit Kumar</h4>
                                <p class="mb-0">Very happy with the efficiency of Magtek Aqua’s product. Water quality
                                    improved instantly, and maintenance is almost zero. Highly recommended.</p>

                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 4 -->
                    <div class="single-testimonials-style1">
                        <div class="img-box">
                            <img src="assets/images/testimonial/testimonial-v1-1.jpg" alt="">
                            <div class="round-1"></div>
                            <div class="round-2"></div>
                        </div>
                        <div class="inner-content">
                            <div class="content-box">
                                <div class="rateing-box">
                                    <ul>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                    </ul>
                                </div>
                                <h4>Priya Nair</h4>
                                <p class="mb-0">The system works flawlessly, and the support team is always helpful.
                                    Magtek Aqua has made our water completely safe and dependable for all purposes.</p>

                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 5 -->
                    <div class="single-testimonials-style1">
                        <div class="img-box">
                            <img src="assets/images/testimonial/testimonial-v2-2.jpg" alt="">
                            <div class="round-1"></div>
                            <div class="round-2"></div>
                        </div>
                        <div class="inner-content">
                            <div class="content-box">
                                <div class="rateing-box">
                                    <ul>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                        <li><i class="fa fa-star-o" aria-hidden="true"></i></li>
                                    </ul>
                                </div>
                                <h4>Vikram Singh</h4>
                                <p class="mb-0">Excellent product and excellent service! Magtek Aqua’s advanced
                                    technology gives clean, safe water every time. Truly a great long-term investment.
                                </p>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
</section>

<?php include 'modal-enquiry.php'; ?>


<?php
$content = ob_get_clean();
require 'layout.php';
?>

