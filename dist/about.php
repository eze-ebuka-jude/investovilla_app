<?php 
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmPlexus</title>
    <link rel="shortcut icon" type="image/png" href="assets/images/favplex.png">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/custom.css">
    <link href="assets/css/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <style>
        ._0pdf{
            background-color: rgb(117,139,168);
            text-decoration: none;
            color: white;
            padding: 10px 15px 10px 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="main-wrapper" data-bs-spy="scroll" data-bs-target="#navbar" data-bs-root-margin="0px 0px -40%" data-bs-smooth-scroll="true" >
        <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top mt-4 mb-1">
        <div class="container-fluid">
            <div class="navbar-brand">
                <a href="#" class="position-relative">
                <img src="assets/images/plexum.png" class="img-fluid" alt="Logo" style="width: 150px;">
                </a>
          </div>
          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="offcanvas offcanvas-start flex-grow-0" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <img src="assets/images/plexum.png" class="img-fluid" alt="Logo" style="width: 150px;">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body justify-content-between">
                <ul class="navbar-nav justify-content-end pe-3 list-group list-group-flush">
                    <li class="nav-item list-group-item list-group-item-action">
                        <a class="nav-link" aria-current="page" href="./index.php">InvestoVilla</a>
                    </li>
                    <li class="nav-item list-group-item list-group-item-action">
                        <a class="nav-link active" aria-current="page" href="./about.php">Project</a>
                    </li>
                    <li class="nav-item list-group-item list-group-item-action d-none">
                        <a class="nav-link" aria-current="page" href="#">Contact</a>
                    </li>
                    <li class="nav-item list-group-item list-group-item-action">
                        <?php if(isset($_SESSION['user_id']) && isset($_SESSION['user_code'])){ ?>
                            <a class="nav-link" aria-current="page" href="dashboard/">Dashboard</a>
                        <?php }else{ ?>
                            <a class="nav-link" aria-current="page" href="auth/login">Login</a>
                        <?php } ?>
                    </li>
                </ul>
            </div>
          </div>
        </div>
        </nav>
        <!-- <section class="d-flex justify-content-center align-items-center" style="height: 80vh;">
                <h1 class="text-center text-success">Home Pages</h1>
        </section> -->
        <!-- <footer class="footer" id="footer">
            &copy; <script>document.write(new Date().getFullYear());</script> {{ Ogbol }}. All rights reserved.
        </footer> -->

        <section class="pt-5 pb-5  section1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                                            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                    <img src="assets/images/agro2.jpg" class="d-block w-100 carimg" alt="..." height="300px">
                                    </div>
                                    <div class="col-lg-6">
                                        <h4 class="text-white mt-md-0 mt-4">USING DATA TO POWER SMALL-SCALE PRODUCER TO GROW MORE PER HECTARE</h4>
                                        <p class="" style="font-size:18px;">From guess work to efficiency, productivity and profiteering through sustainability
                                        </p>
                                    </div>
                                </div>
                            <!-- <img src="assets/images/investo1.jpg" class="d-block w-100" alt="..."> -->
                            </div>
                            <div class="carousel-item">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                    <img src="assets/images/agro1.jpg" class="d-block w-100 carimg" alt="..." height="300px">
                                    </div>
                                    <div class="col-lg-6">

                                    <h4 class="text-white mt-md-0 mt-4">LEADING THE AFRICA FOOD REVOLUTION</h4>
                                        <p style="font-size:18px;">From A Hungry Continent to Food Self-sufficient Africa to the Global Food Powerhouse</p>
                                    </div>
                                </div>
                            <!-- <img src="assets/images/investo1.jpg" class="d-block w-100" alt="..."> -->
                            </div>
                            <div class="carousel-item">
                                <div class="row align-items-center">
                                    <div class="col-lg-6">
                                    <img src="assets/images/agro3.jpg" class="d-block w-100 carimg" alt="..." height="300px">
                                    </div>
                                    <div class="col-lg-6"><h4 class="text-white mt-md-0 mt-4">EVERYTHING YOU NEED TO BECOME A PRODUCTIVE AND PROSPEROUS FARMER ALL IN ONE PLACE</h4>
                                        <p style="font-size:18px;">From knowhow and training; to cutting-edge technology; to improved inputs; to cheap hassle-free credit; to access to service providers and market.</p>
                                   </div>
                                </div>
                            <!-- <img src="assets/images/investo1.jpg" class="d-block w-100" alt="..."> -->
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                            <div class="text-center">
                            <img src="./assets/images/agro4.jpeg" alt="" class="img-fluid rounded-4">
                            </div>
                            <div>

                            </div>
                            </div>
                            <div class="col-lg-6">
                                <h4 class="fw-bold mt-md-0 mt-4" style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"> We Are Building Operating System for the food secure Africa and the Global Food Powerhouse of the Future</h4>
                                <p>On mission to transition Africa from a hungry continent to a food self-sufficient continent and the leading global food powerhouse while adding in additional $3 trillion to Africa's GDP by 2034, Farmplexus is a pioneering agtech company offers a comprehensive suite of data-driven protocols and services that allow smallholder farmers to increase yield per hectare, connect seamlessly to the market at fair prices, and incorporate environment-friendly farming practices.</p>
                                <h4 class="fw-bold" style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"> Our Theory Of Change:</h4>
                                <p>Africa historically underperforms when it comes to agricultural productivity. Using tomatoes as an example, the PwC reports that while Nigeria on average produces between 2 to 7 tons per hectare with a national average of 3.91 ton/ha, the Netherlands cultivates yields of up to 507.04ton/ha. Our solution is constructed on proposition that if farmers are empowered with right skills and knowledge and provided with all the resource they need and provided with data protocols to measure all the farm productivity factors and provide them step-by-step guidance that will naturally increase yield per hectare. With data-based ecosystem, new levels of efficiency will emerge to drive down production cost and crystalize the best connecting points between the markets and the farms and reduce wastage. With low-cost sustainability practices in place, waste reduce and yield per hectare increased we will require less (less, in factor of tens) including less land and forest to grow enough food for Africa and sustain significant prosperity for our rural economies and farmers. </p>
                            </div>
                    </div>  
                    </div>
                  
                    
                </div>
            </div>
        </section>

        <section class="section3 py-5">
           <div class="container">
            <div class="row justify-content-center">
            <h2 class="text-center fw-bold text-white">Values and Commitments</h2>
                <div class="col-lg-11">
                    <div class="row justify-content-center mt-5 align-items-center">
                        <div class="col-lg-5">
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:20px;">Shared Prosperity</p></div>
                            </div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:20px;">Sustainability and Climate</p></div>
                            </div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:20px;">Trust and Transparency</p></div>
                            </div>
                            
                        </div>
                        <!-- <div class="col-lg-2">

                        </div> -->
                        <div class="col-lg-5">
                        <!-- <h2 class="text-center fw-bold text-white">Our Solutions</h2> -->
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:16px;">Cutting-edge Innovation and Excellence</p></div>
                            </div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:16px;">Impact and Scale</p></div>
                            </div>
                            <div class="d-flex align-items-center mt-3">
                                <div class="rounded-pill" style="width:30px;height:30px;background-color:rgb(41, 61, 163)">

                                </div>
                                <div class="pt-2 ms-3 px-3 rounded-pill w-100 _0abt"><p class="text-center fw-bold text-white" style="font-size:16px;">Inclusion, Equity, and Equal Opportunity</p></div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
           </div>
        </section>

        <section class="mt-5 mb-5">
            <div class="container">
                <div class="row align-items-center">
                    <h1 class="text-center mb-5" style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Our Solutions</h1>
                    <div class="col-lg-6">
                            <img src="./assets/images/plexus.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-6">
                        <h1 style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"> Farmplexus Data Co-hub</h1>
                        <h3 style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">[AskPlexus]</h3>
                        <p class="mt-4">This is the Farmplexus' primary data platform and serves as a small synergic and interconnected universe of data as well the outlet where farmers and other ecosystem players can access the data they need in an organized manner. The Data Co-Hub is Farmplexus mother app and is directly linked to the Ask-Plexus and serves as the database that serves Ask-Plexus. The Data Co-Hubs links the rest of the Farmplexus' apps and platforms. Farmers access their data unique protocol and crop yield model via the Data Co-Hub and Ask-Plexus</p>
                    </div>
                </div>
                <div class="row align-items-center mt-5">
                    <div class="col-lg-6">
                    <h1 style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"> PlexusPyramids</h1>
                        <p class="mt-4">PlexusPyramids are data-based a standardized storage solution that leverage IoT, AI and Blockchain technology to reduce post-harvest losses and ensuring compliance with market standards; and thus allowing you sell when market prices are most favorable and access instant cheap credit using your stored wares as collateral</p>
                    </div>
                    <div class="col-lg-6">
                    <img src="./assets/images/plexa2.png" alt="" class="img-fluid rounded-4">
                    </div>
                </div>
                <div class="row mt-5 align-items-center">
                    <div class="col-lg-6">
                            <img src="./assets/images/plexeus.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-6">
                        <h1 style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"> PlexusPlace</h1>
                        <p>PlexusPlace is a marketplace that connects farmers with buyers, streamlining the selling process. It offers:</p>
                        <ul>
                            <li>
                                 <span class="fw-bold" style="color:rgb(2,160,0);"> <i> Market Insights:</i></span> Real-time market prices, demand forecasts, and buyer preferences.
                            </li>
                            <li class="mt-3">
                                 <span class="fw-bold" style="color:rgb(2,160,0);"> <i> Logistics Support:</i></span> Efficient transportation options and logistics management.
                            </li>
                            <li class="mt-3">
                                 <span class="fw-bold" style="color:rgb(2,160,0);"> <i> Transparent Transactions:</i></span> Direct communication between farmers and buyers for fair and transparent transactions in non-aggregated bulk transaction.
                            </li>
                            <li class="mt-3">
                                 <span class="fw-bold" style="color:rgb(2,160,0);"> <i> Vendors/Service Providers:</i></span> Matchmaking SSPs with vendors and service providers.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
<hr>
        <section class="my-5 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <h1 class="text-center" style="color:rgb(2,160,0);text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">How It Works</h1>
                <div class="col-lg-11">
                    <div class="row mt-5">
                            <div class="col-lg-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                                <div class="text-center">
                                <img src="assets/images/hiw1.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 01 </i></h2>
                                <hr>
                                <p class="text-center text-white fw-bold"> <span>+</span> Create or Join a farm cluster</p>
                                <div class="details">
                                <p class="fw-bold">To make economic sense for mechanization and digitalization, the minimum farm cluster size is 50 to 100 hectares.</p>
                                </div>
                            </div>
                            </div>
                            </div>
                            <div class="col-lg-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw2.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 02 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Register Your Farm Cluster on the Farmplexus Platform</p>
                                <div class="details">
                                <p class="fw-bold">Register online even from a feature phone. For now, we can only work with farmers in selected locations in Nigeria. Soon, anyone can join from anywhere in Africa.</p>
                                </div>
                            </div>
                            </div>
                            </div>
                            <div class="col-lg-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw3.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 03 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Get indexed and our funding approval</p>
                                <div class="details">
                                <p style="" class="fw-bold">Once you update your plan in an easy-to-follow on the platform in matter of minutes and select a crop yield model, A unique business, financial and action plan is generated for both you and your farm cluster provided you have been geo-tagged and already sent your soil and other samples for analysis. You will get approval for the needed funding; farm inputs, training/capacity building, and we will deploy all you need to farm successfully to your doorstep.</p>
                                </div>
                            </div>
                            </div>
                            </div>
                            <div class="col-lg-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw4.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 04 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Farming and Monitoring</p>
                                <div class="details">
                                <p style="" class="fw-bold">Follow the data and farm protocol given to you. We use technology, your periodic data capture and data analytics to monitor your farm and increase your productivity and secure buyers before harvest.</p>
                                </div>
                            </div>
                            </div>
                            </div>
                            <div class="col-lg-3 mt-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw5.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 05 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Harvest as scheduled and Off-take</p>
                                <div class="details">
                                <p style="" class="fw-bold">If you follow the protocol religiously your crops should be ready for harvest as schedule with a usual minimal variation of few days. Harvest as scheduled and if you choose to sell with us we off take from you from the farm or at our Pyramid.</p>
                                </div>
                            </div>
                            </div>
                            </div>
                            <div class="col-lg-3 mt-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw6.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 06 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Store and Sell</p>
                                <div class="details">
                                <p style="" class="fw-bold">We help you with best in class kind of storage and prepare your produce to meet buyers’ specific and other trade requirements. You keep track of your produce in real-time from our app including the physical state on daily/weekly basis. We keep updating you on market prices and whenever it’s the best time. You can then sell or ask us to sell for you.
</p>
                                </div>
                            </div>
                            
                            </div>
                            </div>
                            <div class="col-lg-3 mt-3">
                            <div class="cardx rounded-pill pb-3 h-100">
                            <div class="card-contentx">
                            <div class="text-center">
                                <img src="assets/images/hiw7.png" class="img-fluid" alt="">
                                </div>
                                <h2 class="text-center text-white" style="text-shadow: 2px 2px 4px white;"> <i> Step 07 </i></h2>
                                <hr>
                                <p class="text-center mt-3 text-white fw-bold"> <span>+</span> Gain more revenue and profit and begin the cycle again</p>
                                <div class="details">
                                <p class="fw-bold">If you have done a good job and if we [Farmplexus] have done a great job you should have a enough to resources to kickstart Farming without needing bundled financing from us, so you can buy the data protocol from our Data Hub and storage from PlexusPyramids as applicable. If for personal reasons you still need the funding you now have credit score to access very cheap credit from our partners and your cluster can ask for funding from us again.

</p>
                                </div>
                            </div>
                            
                            </div>
                            </div>
                    </div>
                </div>
            </div>
           </div>
        </section>

        <section class="section3abt py-5">
            <div class="container py-5">
                    <h1 class="text-center text-white">Why Choose Us ?</h1>
                <div class="row justify-content-center mt-5">
                    <div class="col-lg-11">
                        <div class="row">
                        <div class="col-lg-4 mt-5">
                            <div class="_0bord pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                            <i class="fa-solid fa-chart-area" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Eco System</i></h5>
                                <p class="">By joining Farmplexus you become a member of a powerful ecosystem where you are empowered to compete favorably at local and global levels in the Industry 4.0. You can access all you need from service providers, input vendor, credit, training, buyers, logistics providers, etc. all in one place and at the best market term and cutting unnecessary costs.</p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i ></i> -->
                            <i class="fa-solid fa-window-restore" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Innovation</i></h5>
                                <p class="">Gain access to simplified cutting-edge technology and market advances. From new research to new tools to new machines to new technology …to new market models; you become empowered to access and leverage them by joining Farmplexus</p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                                <!-- <i class="fa-solid fa-chart-line"></i> -->
                            <i class="fa-solid fa-chart-line" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>> 10x Profit</i></h5>
                                <p class="">Besides growing more food with less, we ensure to cost stay as minimal as possible and that you have less waste and that you sell at the best market prices. So when you add yield increase, increased efficiency plus lowered cost plus reduced wastage and best market price, you should, at least, earn 10x your baseline profit</p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord mt-4 pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                           <i class="fa-solid fa-leaf" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Sustainability</i></h5>
                                <p class="">You help save our planet when you incorporate sustainable practices into your farming and also help us save more forest from being deforested by growing more food on fewer hectares. You also help product wild life and our ecosystem despite our fast growing population increasing demand for food</p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord mt-4 pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                            <i class="fa-solid fa-bullseye" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Impact</i></h5>
                                <p class="">You become leading member of the front driving the revolution of powering Africa out hunger and poverty to becoming food self-sufficient and then transitioning to the ultimate global food powerhouse and evolving the most prosperous rural economies in the world </p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord mt-4 pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                            <i class="fa-solid fa-users" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Inclusion</i></h5>
                                <p class="">We are designed to make sure no one is left behind. Whether or not, you are literate or you have the means or know somebody, we speak your language and we trust you enough that our friends can lend you money until you harvest and make gain. If you are young person or woman without land, our clustering model allow you to have land to farm 
 </p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord mt-5 pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                            <i class="fa-solid fa-handshake" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Reach</i></h5>
                                <p class="">We know where you live. We find you there no matter how remote, whether it is sending you online contents in offline feature phone in real-time or delivering your farm inputs at your doorstep or taking off your produce, we know your address.
 </p>
                            </div>
                    </div>
                    <div class="col-lg-4 mt-5">
                            <div class="_0bord mt-5 pt-5 px-3 pb-2 h-100">
                                <div class="text-center">
                                <!-- <i class="fa-solid fa-link"></i> -->
                            <i class="fa-solid fa-shield-alt" style="color: rgb(2,160,0);font-size:60px;"></i>
                            </div>
                                <h5 class="my-3 text-center"><i>Guarantee</i></h5>
                                <p class="">We bet that nothing will go wrong. Our Crop Yield Model is trained to deliver up to 95% accuracy. We work round the clock to ensure we find upcoming event and alert you ahead of time with solutions. We focus on identifying new risks and finding innovative way to de-risk you. We are happy to get paid from your profit if you so choose.
 </p>
                            </div>
                    </div>
                    
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <section>
            
        <div class="container mt-5">
            <div class="row justify-content-center pt-5">
                <div class="col-lg-10">
                                <div>
                                    <h1 class="">Our Brochure:</h1>
                                    <p class="">Find all you need to know about us; plans and activities in a single document</p>
                                </div>
                                <div class="">
                                    <div>
                                    <a href="assets/images/test.pdf" class="_0pdf fw-bold" download=""> -- View Document --</a>
                                    </div>
                                </div>
                </div>
            </div>
        </div>
        </section>

        <footer class="py-5 _ftabt mt-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                    <img src="assets/images/plexum.png" class="img-fluid" alt="Logo" style="width: 150px;">
                    </div>
                    <div class="col-lg-4">
                        <h3>Contact Us</h3>
                        <div class="mt-3">
                            <a href="" class="_0fut"> Email: info@farmplexus.com</a>
                        </div>
                        <div class="mt-3">
                            <a href="" class="_0fut"> Phone: info@farmplexus.com</a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <a href="" class="_0fut">Terms of Use</a>
                        
                    </div>
                </div>

                <p class="text-center fw-bold text-white mt-5">© 2024, Farmplexus, Inc. or its affiliates. All rights reserved.</p>
            </div>
        </footer>
    
    </div>
    <script src="assets/js/jquery-3.1.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>