<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GREENGARDEN</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css') }}">

    <style>
        @font-face {
            font-family: 'Poppins';
            src: url('Fonts/Poppins/Poppins-Regular.ttf');
        }

        @font-face {
            font-family: 'SignPainter';
            src: url('Fonts/SignPainter-HouseScript-Regular/SignPainter-HouseScript-Regular.ttf');
        }

        #navbar {
            transition: transform 0.3s ease;
        }

        #navbar.hide {
            transform: translateY(-100%);
        }

        .baner {
            height: 100vh;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('Images/banner-1.jpg');
            background-size: cover;
            background-position: center;
        }

        .client {
            height: 60vh;
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('Images/bg-client.jpg');
            background-size: cover;
            background-position: center;
        }

        .bgrumah {
            height: 50vh;
            background-image: linear-gradient(rgba(40, 40, 74, 0.5), rgba(40, 40, 74, 0.5)), url('Images/pexels-photo-534171.jpeg');
            background-size: cover;
            background-position: center;
        }

        .recent {
            height: 70vh;
            background-color: #1F333D;
        }
    </style>
</head>

<body style="font-family: 'Poppins';">
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-transparent fixed-top" style="height: 15vh;">
        <div class="container">
            <a href="#" class="navbar-brand d-flex align-items-center">
                <img src="Images/GG-w500.png" alt="logo" class="logo" style="height: 45px; width: auto;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav nav-atas fw-bold" style="font-size: 18px;">
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white" href="#">HOME</a>
                    </li>
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white" href="#">ABOUT</a>
                    </li>
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white"
                            href="#">SERVICE</a></li>
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white"
                            href="#">GALLERY</a></li>
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white" href="#">BLOG</a>
                    </li>
                    <li class="nav-item" style="margin: 0 10px;"><a class="nav-link text-white"
                            href="#">CONTACT</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="baner d-flex justify-content-center align-items-center text-center banner-1">
        <div class="container">
            <h1 class="text-white fw-light" style="font-family: 'SignPainter'; font-size: 100px;">Green View For Good
                Life</h1>
            <p class="text-white mb-5" style="font-size: 25px;">Prepare your garden with our profesional</p>
            <button type="button" class="btn" style="font-size: 25px; background-color: #2ECC71; color:white">Hire
                Our Pofesional Now <i class="fa-solid fa-arrow-right ms-2"></i></button>
        </div>
    </div>
    <div style="margin-bottom: 10vh;">
        <h1 class="text-center mt-lg-5" style="font-family: 'SignPainter'; font-size: 50px;">Why Should We?</h1>
        <p class="text-center text-muted lead">Because we belive you are our boss and we serve you with passion</p>
        <div class="container mt-5">
            <div class="row row-cols-1 row-cols-md-4 g-4">
                <div class="col">
                    <div class="card text-center" style="border: none;">
                        <i class="fa-regular fa-star"
                            style="
            font-size: 80px;
            margin-top: 10px;
            margin-bottom: 50px;
            color: rgb(36, 131, 36);"></i>
                        <div class="card-body mt-2">
                            <h5 class="card-title fw-bold fs-5">Good Reputation Since '89</h5>
                            <p class="card-text fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center" style="border: none;">
                        <i class="fa-solid fa-scale-balanced"
                            style="
            font-size: 80px;
            margin-top: 10px;
            margin-bottom: 50px;
            color: rgb(36, 131, 36);"></i>
                        <div class="card-body mt-2">
                            <h5 class="card-title fw-bold fs-5">Legal Company</h5>
                            <p class="card-text fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center" style="border: none;">
                        <i class="fa-solid fa-award"
                            style="
            font-size: 80px;
            margin-top: 10px;
            margin-bottom: 50px;
            color: rgb(36, 131, 36);"></i>
                        <div class="card-body mt-2">
                            <h5 class="card-title fw-bold fs-5">Focus On Quality</h5>
                            <p class="card-text fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-center" style="border: none;">
                        <i class="fa-solid fa-hand-holding-dollar"
                            style="
            font-size: 80px;
            margin-top: 10px;
            margin-bottom: 50px;
            color: rgb(36, 131, 36);"></i>
                        <div class="card-body mt-2">
                            <h5 class="card-title fw-bold fs-5">Good Price</h5>
                            <p class="card-text fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="client">
        <div class="container">
            <h1 class="text-center text-white pt-5" style="font-family: 'SignPainter'; font-size: 60px;">Our Best Boss
            </h1>
            <p class="text-center text-white lead" style="font-size: 22px; margin-bottom: 40px;">Our client is our
                best boss who believes in us</p>
        </div>
        <div class="container">
            <div class="d-flex justify-content-center align-items-center">
                <img src="Images/pexels-photo-372042.jpeg" style="height: 20vh; width: 20vh; border-radius: 100%;"
                    alt="">
                <div>
                    <h1 class="text-white ms-5" style="font-size: 28px; font-weight: bold;">JEAN FOR JR</h1>
                    <div class=" ms-5"
                        style="width: 105vh; padding: 10px; background-color: rgba(255, 255, 255, 0.442); border-radius: 10px;">
                        <p class="text-white">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Architecto
                            accusamus, odit cumque voluptatum modi soluta! Nam dolore dolores officia praesentium quae
                            et eos ducimus facilis, ut nostrum eum veniam error?</p>
                    </div>
                    <div class="d-flex mt-3" style="float: right;">
                        <div class="bg-white" style="height: 15px; width: 15px; margin: 5px; border-radius: 100%;">
                        </div>
                        <div class="bg-white opacity-50"
                            style="height: 15px; width: 15px; margin: 5px; border-radius: 100%;"></div>
                        <div class="bg-white opacity-50"
                            style="height: 15px; width: 15px; margin: 5px; border-radius: 100%;"></div>
                        <div class="bg-white opacity-50"
                            style="height: 15px; width: 15px; margin: 5px; border-radius: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container position-relative">
        <h1 class="text-black text-center mt-5" style="font-family: 'SignPainter'; font-size: 50px;">Our Spesial
            Service</h1>
        <p class="lead text-center">to give you a diferent think about garden, makes you feel comfortable</p>
        <div class="row g-3 d-flex mt-5" style="margin-bottom: 15vh;">
            <div class="col-md-3 ">
                <div class="card shadow bg-body-tertiary rounded">
                    <img src="Images/garden-grass-meadow-green.jpg" class="card-img-top" alt="...">
                    <div class="card-body ">
                        <h5 class="text-center fw-bold" style="font-size: 18px;">Grass Cutting</h5>
                        <p class="text-secondary text-center" style="font-size: 15px;">Lorem ipsum dolor sit amet
                            consectetur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ">
                <div class="card shadow bg-body-tertiary rounded">
                    <img src="Images/pexels-photo-707194.jpeg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="text-center fw-bold" style="font-size: 18px;">Planting</h5>
                        <p class="text-secondary text-center" style="font-size: 15px;">Lorem ipsum dolor sit amet
                            consectetur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ">
                <div class="card shadow bg-body-tertiary rounded">
                    <img src="Images/pexels-photo-296230.jpeg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="text-center fw-bold" style="font-size: 18px;">Seed Provider</h5>
                        <p class="text-secondary text-center" style="font-size: 15px;">Lorem ipsum dolor sit amet
                            consectetur.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 ">
                <div class="card shadow bg-body-tertiary rounded">
                    <img src="Images/pexels-photo-169523.jpeg" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="text-center fw-bold" style="font-size: 18px;">Prepare Land Garden</h5>
                        <p class="text-secondary text-center" style="font-size: 15px;">Lorem ipsum dolor sit amet
                            consectetur.</p>
                    </div>
                </div>
            </div>
        </div>
        <img src="Images/worker2.png" class="position-absolute end-0 z-3 "
            style="bottom: -478px; width: 430px; margin-right: -60px;"alt="">
    </div>
    <div class="bgrumah">
        <div class="container">
            <h1 class="text-white" style="font-family: 'SignPainter'; padding-top: 55px; font-size: 50px;">Lest make
                your garden Awesome!</h1>
            <p class="lead text-white mb-5">With our profesional we make wonderfull garden in your mind</p>
            <button type="button" class="btn "
                style="font-size: 25px; background-color: #2ECC71; color:white">Hire Our Pofesional Now <i
                    class="fa-solid fa-arrow-right ms-2"></i></button>
        </div>
    </div>
    <div class="recent">
        <h1 class="text-white text-center pt-4" style="font-family: 'SignPainter'; font-size: 50px;">Rencent Project
        </h1>
        <p class="lead text-white text-center">We serve With integrity and detail</p>
        <div class="container">
            <div class="row g-3 mt-3">
                <img src="Images/pexels-photo-1040626.jpeg" alt="" class="col-md-3 w-25">
                <img src="Images/pexels-photo-301930.jpeg" alt="" class="col-md-3 w-25">
                <img src="Images/pexels-photo-736782.jpeg" alt="" class="col-md-3 w-25">
                <img src="Images/pexels-photo-635405.jpeg" alt="" class="col-md-3 w-25">
            </div>
            <div class="d-flex justify-content-center">
                <button type="button" class="btn mt-5"
                    style="font-size: 25px; background-color: #2ECC71; color:white">More Project <i
                        class="fa-solid fa-arrow-right ms-2"></i></button>
            </div>
        </div>
    </div>
    <div class="guide">
        <h1 class="text-center pt-4" style="font-family: 'SignPainter'; font-size: 50px;">Pricing Guide</h1>
        <p class="lead text-center">Choose your pricing plan and we will make your garden beauty</p>
        <div style="display: flex; justify-content: center; gap: 25px; margin-top: 40px;">
            <div
                style="background-color: #1F333D; width: 350px; border-radius: 10px; padding-bottom: 20px; margin-bottom: 100px;">
                <h1
                    style="text-align: center; color: white; padding-top: 25px; font-family: 'signPainter'; font-size: 50px;">
                    Basic</h1>
                <hr style="border: 0; border-top: 4px solid #25f67c; width: 90%; margin: auto;">

                <h1 style="color: white; text-align: center; margin-top: 20px; font-size: 60px;">
                    <sup>$</sup>10<sup style="font-size: 28px;">68</sup>
                </h1>
                <div style="color: white; text-align: center; margin-top: 10px;">
                    <p>Duis Nulla Prodesset</p>
                    <p>Movet instructor et mea</p>
                    <p>Eam ut mollis menandri senserit</p>
                    <p>ex fugit consul facete quo</p>
                    <p>gloriatur scripserit id vis</p>
                    <p>Ei duo meis tation fastidii</p>
                </div>
                <div class="d-flex justify-content-center"> <button type="button" class="btn mt-3 mb-4"
                        style="font-size: 22px; background-color: #2ECC71; color:white">Contact Now <i
                            class="fa-solid fa-arrow-right ms-2"></i></button> </div>
            </div>
            <div
                style="background-color: #1F333D; width: 350px; border-radius: 10px; padding-bottom: 20px; margin-bottom: 100px;">
                <h1
                    style="text-align: center; color: white; padding-top: 25px; font-family: 'signPainter'; font-size: 50px;">
                    Standart</h1>
                <hr style="border: 0; border-top: 4px solid #25f67c; width: 90%; margin: auto;">

                <h1 style="color: white; text-align: center; margin-top: 20px; font-size: 60px;">
                    <sup>$</sup>23<sup style="font-size: 28px;">83</sup>
                </h1>
                <div style="color: white; text-align: center; margin-top: 10px;">
                    <p>Duis Nulla Prodesset</p>
                    <p>Movet instructor et mea</p>
                    <p>Eam ut mollis menandri senserit</p>
                    <p>ex fugit consul facete quo</p>
                    <p>gloriatur scripserit id vis</p>
                    <p>Ei duo meis tation fastidii</p>
                </div>
                <div class="d-flex justify-content-center"> <button type="button" class="btn mt-3 mb-4"
                        style="font-size: 22px; background-color: #2ECC71; color:white">Contact Now <i
                            class="fa-solid fa-arrow-right ms-2"></i></button> </div>
            </div>
            <div
                style="background-color: #1F333D; width: 350px; border-radius: 10px; padding-bottom: 20px; margin-bottom: 100px;">
                <h1
                    style="text-align: center; color: white; padding-top: 25px; font-family: 'signPainter'; font-size: 50px;">
                    Premium</h1>
                <hr style="border: 0; border-top: 4px solid #25f67c; width: 90%; margin: auto;">
                <h1 style="color: white; text-align: center; margin-top: 20px; font-size: 60px;">
                    <sup>$</sup>47<sup style="font-size: 28px;">98</sup>
                </h1>
                <div style="color: white; text-align: center; margin-top: 10px;">
                    <p>Duis Nulla Prodesset</p>
                    <p>Movet instructor et mea</p>
                    <p>Eam ut mollis menandri senserit</p>
                    <p>ex fugit consul facete quo</p>
                    <p>gloriatur scripserit id vis</p>
                    <p>Ei duo meis tation fastidii</p>
                </div>
                <div class="d-flex justify-content-center"> <button type="button" class="btn mt-3 mb-4"
                        style="font-size: 22px; background-color: #2ECC71; color:white">Contact Now <i
                            class="fa-solid fa-arrow-right ms-2"></i></button> </div>
            </div>
        </div>
    </div>
    <img src="Images/worker4.png" class="position-absolute end-0 z-3 "
        style="bottom: -3655px; width: 360px; margin-right: 35px;"alt="">
    <footer style="background:#1f3333; color:white; padding:60px 0 0 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <img src="Images/GG-w500.png" alt="logo"
                        style="max-width:180px; margin-bottom:20px; margin-top: -55px;">
                    <p style="margin-bottom:20px; line-height:1.6;">
                        Sit omittam intellegam ad, vim no duis nulla prodesset, ad eos tale aliquid.
                        Eam ne debet maiorum commune, noluisse gloriatur scripserit id vis
                    </p>
                    <a href="#" style="color:#2ecc71; font-weight:600; text-decoration:none;">
                        Read More <i class="fa-solid fa-angle-right" style="font-size:12px;"></i>
                    </a>
                </div>
                <div class="col-md-4">
                    <h4 style="margin-bottom:20px; font-weight:700;">Contact Us :</h4>
                    <p style="margin:0 0 10px;">
                        <i class="fa-solid fa-phone" style="margin-right:10px;"></i>
                        +1 736 829 73
                    </p>
                    <p style="margin:0 0 10px;">
                        <i class="fa-solid fa-envelope" style="margin-right:10px;"></i>
                        hay@greengarden.com
                    </p>
                    <p style="margin:0 0 10px;">
                        <i class="fa-solid fa-location-dot" style="margin-right:10px;"></i>
                        32040 Orange Ave, Kettleman City, CA 93239, United States
                    </p>
                    <p style="margin:0;">
                        <i class="fa-solid fa-clock" style="margin-right:10px;"></i>
                        Opening Hours :<br>
                        Monday – Friday<br>
                        09:00 – 17:00
                    </p>
                </div>
            </div>
        </div>
        <div style="background:#162626; padding:15px 0; margin-top:40px;">
            <div class="container d-flex justify-content-between align-items-center">
                <div style="color:white; font-size:14px;">
                    © Copyright Green Garden 2018. All Rights Reserved. By Resixx Theme
                </div>
                <div>
                    <a href="#" style="color:white; margin-left:15px; font-size:20px;"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="#" style="color:white; margin-left:15px; font-size:20px;"><i
                            class="fab fa-google-plus-g"></i></a>
                    <a href="#" style="color:white; margin-left:15px; font-size:20px;"><i
                            class="fab fa-instagram"></i></a>
                    <a href="#" style="color:white; margin-left:15px; font-size:20px;"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a href="#" style="color:white; margin-left:15px; font-size:20px;"><i
                            class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script src="js/bootstrap.bundle.js"></script>
    <script>
        let lastScroll = 0;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > lastScroll) {
                navbar.classList.add('hide');
            } else {
                navbar.classList.remove('hide');
            }
            lastScroll = currentScroll;
        });
    </script>

</body>

</html>
