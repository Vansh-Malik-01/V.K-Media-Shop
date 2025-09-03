<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - [Your Company Name]</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script type="text/javascript" src="js/wow.min.js"></script>
    <style>
        body {
            background-color: black;
            color: #fff;
        }

          /* Logo hover effect */
    #logo:hover {
      transform: scale(1.2); /* Increase logo size by 20% on hover */
      transition: transform 0.3s ease-in-out;
    }

     #about_us:hover {
    text-shadow: 0 0 80px #fff; /* Add a white glow on hover */
      font-size: 80px; /* Increase font size by 20% on hover */
      transition: all 0.3s ease-in-out;
    }

     .about_line:hover {
    text-shadow: 0 0 25px #fff; /* Add a white glow on hover */
      font-size: 25px; /* Increase font size by 20% on hover */
      transition: all 0.3s ease-in-out;
    }
    .about_line_2:hover {
    text-shadow: 0 0 18px #fff; /* Add a white glow on hover */
      font-size: 18px; /* Increase font size by 20% on hover */
      transition: all 0.3s ease-in-out;
    }

    .offer:hover{
        text-shadow: 0 0 40px #fff; /* Add a white glow on hover */
      font-size: 40px; /* Increase font size by 20% on hover */
      transition: all 0.3s ease-in-out;
    }

        .card:hover {
      transform: scale(1.1); /* Increase card size by 10% on hover */
      border-width: 3px; /* Increase border size to 10px on hover */
      transition: all 0.3s ease-in-out;
    }
  
   
    </style>
</head>
<body>

    <header class="bg-dark py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="#" class="text-light text-decoration-none fs-4 wow animate__animated animate__slideInLeft" >
                    <img src="https://i.postimg.cc/L8jsMB49/mail-logo2.png" alt="[ Company Name] Logo" width="150" height="100" id="logo"> 
                </a>
                <a href="#contact" class="btn btn-outline-light wow animate__animated animate__slideInRight">Contact Us</a>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <h1 class="text-center display-4 text-light wow animate__animated animate__slideInUp" id="about_us">About Us</h1>
        <p class="lead text-light mb-4 about_line wow animate__animated animate__slideInLeft">Welcome to VK MEDIA DRIVE !</p>
        <div class="row">
            <div class="col-md-6">
                <p class="text-light text-justify about_line_2 wow animate__animated animate__slideInLeft">We are a leading provider of cloud storage solutions, offering secure and reliable storage for all your data needs. Our mission is to empower individuals and businesses with the tools they need to easily manage and access their data from anywhere in the world.</p>
            </div>
        </div>

        <h2 class="text-center mt-5 text-light mb-4 offer wow animate__animated animate__slideInUp">What We Offer</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
            <div class="col wow animate__animated animate__slideInLeft">
                <div class="card bg-dark text-light border-primary">
                    <div class="card-header text-center">Free Plan</div>
                    <div class="card-body">
                        <h5 class="card-title text-center">20GB Storage</h5>
                        <p class="card-text">Get started with our free plan to experience the benefits of cloud storage.</p>
                    </div>
                </div>
            </div>
            <div class="col wow animate__animated animate__slideInUp">
                <div class="card bg-dark text-light border-primary">
                    <div class="card-header text-center">Silver Plan</div>
                    <div class="card-body">
                        <h5 class="card-title text-center">50GB Storage</h5>
                        <p class="card-text">Upgrade to our Silver Plan for more storage space for personal use or small teams.</p>
                    </div>
                </div>
            </div>
            <div class="col wow animate__animated animate__slideInRight">
                <div class="card bg-dark text-light border-primary">
                    <div class="card-header text-center text-center">Gold Plan</div>
                    <div class="card-body">
                        <h5 class="card-title text-center">100GB Storage</h5>
                        <p class="card-text">Enjoy ample storage space for growing businesses and power users with our Gold Plan.</p>
                    </div>
                </div>
            </div>
            <div class="col"></div>
            <div class="col wow animate__animated animate__slideInDown">
                <div class="card bg-dark text-light border-primary">
                    <div class="card-header text-center">Premium Plan</div>
                    <div class="card-body">
                        <h5 class="card-title text-center">Unlimited Storage</h5>
                        <p class="card-text">Get maximum flexibility and scalability with our Premium Plan.</p>
                    </div>
                </div>
            </div>
            <div class="col"></div>
        </div>

        <h2 class="text-center mt-5 text-light offer wow animate__animated animate__slideInUp">Security and Privacy</h2>
        <p class="text-light about_line_2 wow animate__animated animate__slideInLeft">We take your data security and privacy very seriously. That's why we use end-to-end encryption to protect your data. This means that your data is encrypted before it leaves your device and remains encrypted on our servers. We cannot see or use your data, and we never share your data with third parties without your consent.</p>

        <h2 class="text-center mt-5 text-light offer wow animate__animated animate__slideInUp">Our Commitment</h2>
        <p class="text-light about_line_2 wow animate__animated animate__slideInRight">We are committed to providing our customers with the best possible cloud storage experience. We offer reliable and secure storage, competitive pricing, and excellent customer support.</p>

        <h2 class="text-center mt-5 text-light offer wow animate__animated animate__slideInUp" id="contact">Contact Us</h2>
        <p class="text-light about_line_2 wow animate__animated animate__slideInLeft">If you have any questions, please don't hesitate to contact us. You can reach us by email at <a href="mailto:vanshmalik.dev@gmail.com" class="text-decoration-none text-light">vanshmalik.dev@gmail.com</a>.</p>

    </main>

    <footer class="bg-dark text-center py-3">
            <p class="text-light wow animate__animated animate__slideInUp">&copy; 2025 V.K MEIDA DRIVE . All rights reserved.</p>
    </footer>


      <script src="js/wow.min.js"></script>
  <script src="js/script.js"></script>
        <script>new WOW().init();</script>

</body>
</html>