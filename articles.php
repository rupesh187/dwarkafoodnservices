<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/media.css">
</head>
<body>

    <?php include "header.php" ?>

    <div class="container-fluid bg-dark mb-3">
        <div class="container">
            <div class="row align-items-center text-white pb-5 header-banner-row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 my-4" data-aos="fade-right" data-aos-offset="0" data-aos-easing="ease-in-sine" data-aos-duration="800">
                <h3>ISO and Cybersecurity Articles</h3>
                <p>We’re committed to delivering educational content to keep you informed about all things ISO and cybersecurity. Our expert staff dives deep into the topics that will impact your business. Don’t see something you need? Let us know!</p>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-down" data-aos-offset="0" data-aos-easing="ease-in-sine" data-aos-duration="1000">
                <!-- <img src="./images/Software-Image-Crop-01.png" alt="" class="img-fluid image"> -->
                <div class="image">
                <?php include "carousel.php" ?>
                </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100">
                <img src="images/Internal-Auditing-Header-1500.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">ISO Internal Audits Explained</h5>
                    <p class="card-text">The ISO Internal Audit Process Explained The journey to achieving ISO 9001 certification is a meticulous process that ensures an organization’s quality management system (QMS) meets international...</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                <img src="images/false-claims-act-header-1500-400x250.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">How to Avoid False Claims Act Violations</h5>
                    <p class="card-text">Understanding How to Avoid False Claims Act Violations In today's highly regulated environment, understanding the intricacies of the False Claims Act (FCA) is imperative for organizations,...</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                <img src="images/manufacturing-discussion-1500-400x250.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">The ISO 9001:2025 Revision Explained</h5>
                    <p class="card-text">Understanding the Upcoming ISO 9001 Revision The ISO 9001 standard, a cornerstone for quality management systems (QMS) worldwide, is undergoing a significant revision to stay relevant in the digital...</p>
                </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100">
                <img src="images/ISO-27001-Header-400x250.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">ISO 27001 Climate Change Amendment</h5>
                    <p class="card-text">ISO 27001 Climate Change Amendment Effective Immediately In response to the escalating challenges posed by climate change, the International Organization for Standardization (ISO) has</p>
                </div>
                </div>
        </div>
        <div class="col">
                <div class="card h-100">
                <img src="images/supply-chain-image-1500-400x250.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">AS9100 Climate Change Amendment Explained</h5>
                    <p class="card-text">AS9100 Climate Change Amendment Effective Immediately A new Amendment to AS9100 was recently published in 2024 and it impacts all companies that are currently AS9100, AS9120,</p>
                </div>
                </div>
        </div>
        <div class="col">
                <div class="card h-100">
                <img src="images/cmmi-9001-2-white-hats-1342-wide-400x250.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">CMMI and ISO 9001 Comparison</h5>
                    <p class="card-text">Comparison of CMMI and ISO 9001 In the landscape of quality management, two prominent frameworks stand out: CMMI (Capability Maturity Model Integration) and ISO 9001. While both aim to enhance...</p>
                </div>
                </div>
        </div>
    </div>
</div>
    
    


    <?php include "footer.php" ?>

    <?php include "footer-links.php" ?>