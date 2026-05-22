<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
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
                <h3>Get in touch</h3>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-down" data-aos-offset="0" data-aos-easing="ease-in-sine" data-aos-duration="1000">
                    <img src="./images/Cybersecurity-Image-Crop-01.png" alt="" class="img-fluid image">
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 d-flex justify-content-center">
        <div class="row">
            <div class="col-lg-12 col-md-12 col mx-auto">
                <form action="https://api.web3forms.com/submit" method="POST" class="contact-left">
                    <input type="hidden" name="access_key" value="d5cb3abb-62fd-4d5d-bc86-03f5d576e861">
                    <input type="text" name="name" placeholder="Your Name" class="contact-inputs" required>
                    <input type="email" name="email" placeholder="Your Email" class="contact-inputs" required>
                    <input type="number" name="phone" placeholder="Your Phone No." class="contact-inputs" required>
                    <textarea name="message" placeholder="Your Message" class="contact-inputs" required></textarea>
                    <button type="submit" class="btn btn-warning mb-5">Submit</button>
                </form>
            </div>
        </div>
    </div>


    <?php include "footer.php" ?>

    <?php include "footer-links.php" ?>