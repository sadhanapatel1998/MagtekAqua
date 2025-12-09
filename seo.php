<?php

$currentPage = basename($_SERVER['PHP_SELF']);

$seoData = [

    // Home
    "index.php" => [
        "title" => "Home | Magtek Aqua – Advanced Water Treatment & Zero-Wastage Technology",
        "description" => "Magtek Aqua delivers futuristic, energy-efficient water treatment solutions with zero-wastage technology. Pure water for homes, industries, agriculture, pools, hospitals and more.",
        "keywords" => "Magtek Aqua, water treatment system, zero wastage technology, sustainable water purifier, industrial water purification, agriculture water treatment",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    // About
    "about.php" => [
        "title" => "About Us | Magtek Aqua – Innovating Sustainable Water Treatment",
        "description" => "Magtek Aqua pioneers energy-efficient and eco-friendly water treatment solutions. Our advanced technology ensures purity in every drop across all applications.",
        "keywords" => "about Magtek Aqua, water treatment company, eco-friendly purification, sustainable water solutions, zero wastage purification",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    // All Products
    "all-product.php" => [
        "title" => "Our Products | Magtek Aqua – Complete Water Treatment Solutions",
        "description" => "Explore Magtek Aqua’s advanced water treatment range including RO plants, ELSR systems, magnetic conditioners, multistage pumps, and structured water softeners.",
        "keywords" => "Magtek Aqua products, RO plant, ELSR system, magnetic water conditioner, structured water softener, centrifugal pumps",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    // Gallery
    "gallery.php" => [
        "title" => "Gallery | Magtek Aqua – Technology, Installations & Product Showcase",
        "description" => "Browse our gallery showcasing Magtek Aqua installations, water treatment systems, advanced equipment, and real-world applications across industries.",
        "keywords" => "Magtek Aqua gallery, water treatment photos, installations, purification systems, product showcase",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    // Contact
    "contact.php" => [
        "title" => "Contact Us | Magtek Aqua – Connect for Water Treatment Solutions",
        "description" => "Contact Magtek Aqua for water purification systems, industrial solutions, agricultural water treatment, and custom zero-wastage technologies.",
        "keywords" => "contact Magtek Aqua, water treatment inquiry, industrial water system support, RO plant supplier, water purification solutions",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    // Thank You
    "thankyou.php" => [
        "title" => "Thank You | Magtek Aqua – We Received Your Inquiry",
        "description" => "Thank you for contacting Magtek Aqua. Our team will reach out with water treatment solutions tailored to your requirements.",
        "keywords" => "thank you Magtek Aqua, inquiry confirmation, water system support",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ],

    // 404 Page
    "error-404.php" => [
        "title" => "Page Not Found | Magtek Aqua",
        "description" => "This page is not available. Explore Magtek Aqua’s advanced water treatment solutions designed for homes, industries, farms and commercial applications.",
        "keywords" => "404 error Magtek Aqua, page not found, water treatment company site",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ]
];

$defaultMeta = [
    "title" => "Magtek Aqua – Sustainable, Energy-Efficient Water Treatment Technology",
    "description" => "Magtek Aqua provides advanced water treatment systems featuring zero wastage, high efficiency and durable, low-maintenance performance for diverse industries.",
    "keywords" => "Magtek Aqua, water treatment system, sustainable water purification, zero wastage, industrial RO plant, eco-friendly purifier",
    "canonical" => "",
    "robots" => "index, follow"
];

$pageMeta = $seoData[$currentPage] ?? $defaultMeta;
?>

<title><?php echo $pageMeta['title']; ?></title>
<meta name="description" content="<?php echo $pageMeta['description']; ?>">
<meta name="keywords" content="<?php echo $pageMeta['keywords']; ?>">
<link rel="canonical" href="<?php echo $pageMeta['canonical']; ?>">
<meta name="robots" content="<?php echo $pageMeta['robots']; ?>">
