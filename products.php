<?php include('php-mailer.php'); ?>
<?php
$products = [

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

    [
        "img" => "assets/images/services/electrolytic-scale-removal-system.jpg",
        "title" => "Electrolytic Scale Removal System (ELSR)",
        "desc" => "Advanced electrochemical solution for scale removal.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/effluent-treatment-plant.jpg",
        "title" => "Effluent Treatment Plant",
        "desc" => "Efficient system designed to treat industrial wastewater.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/1000-lph-ro-plant-pfr-or-fulll.jpg",
        "title" => "1000 LPH RO Plant - FRP or Full Stainless Steel",
        "desc" => "Heavy-duty industrial RO system with flexible construction options for superior durability.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/250-lph-ro-plant.jpg",
        "title" => "250 LPH RO Plant",
        "desc" => "Ideal solution for small-scale water purification needs with consistent output.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/150-200-lph-ro-plant.jpg",
        "title" => "150–200 LPH RO Plant",
        "desc" => "Designed for low to medium demand environments with reliable purification.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/500-lph-ro-plant.jpg",
        "title" => "500 LPH RO Plant",
        "desc" => "High-capacity commercial RO system providing efficient purification performance.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/1000-lph-ro-plant-pfr-or-fulll.jpg",
        "title" => "2000 LPH RO Plant - FRP or Full Stainless Steel",
        "desc" => "Heavy-duty industrial RO system with flexible construction options for superior durability.",
        "link" => "product-details.html"
    ],

    [
        "img" => "assets/images/services/sewage-treatment-plant.jpg",
        "title" => "Sewage Treatment Plant (STP)",
        "desc" => "Heavy-duty industrial RO system with flexible construction options for superior durability.",
        "link" => "product-details.html"
    ]

];
?>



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
                        <h2>Our Products</h2>
                    </div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><i class="fa fa-angle-right" aria-hidden="true"></i></li>
                            <li class="active">Our Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Start Shop Style1 Area-->
<section class="shop-page-one">
    <div class="shop-page-one_inner bg-white pt-0">
        <div class="sec-title text-center mb-4 pb-0">
            <div class="sub-title">
                <h5>Our Products</h5>
            </div>
            <h2>Discover Industrial & Commercial <br> RO Plants</h2>
            <div class="decor">
                <img src="assets/images/shape/decor.png" alt="">
            </div>
        </div>
        <div class="container">
            <div class="row">
                <?php foreach ($products as $product): ?>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-shop-item w-100 p-0">
                        <div class="single-shop-item_inner">
                            <div class="img-holder">
                                <img src="<?= $product['img'] ?>" alt="">
                                <div class="overlay">
                                    <span class="icon-email"></span>
                                    <a href="#">Enquire</a>
                                </div>
                            </div>

                            <div class="title-holder">
                                <h3><a href="<?= $product['link'] ?>"><?= $product['title'] ?></a></h3>
                                <p><?= $product['desc'] ?></p>

                                <div class="btn-box">
                                    <!-- <a class="btn-one" href="<?= $product['link'] ?>">
                                        <div class="round"></div>
                                        <span class="txt">Enquire Now</span>
                                    </a> -->
                                    <a href="#" class="btn-one open-enquiry" data-title="<?= $product['title'] ?>">
                                        <div class="round"></div>
                                        <span class="txt">Enquire Now</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

        </div>
    </div>
</section>
<!--End Shop Style1 Area-->
<?php include 'modal-enquiry.php'; ?>


<?php
$content = ob_get_clean();
require 'layout.php';
?>