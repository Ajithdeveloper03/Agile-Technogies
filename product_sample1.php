<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Agile Technologies</title>
<!-- Stylesheets -->
<link href="css/bootstrap.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive.css" rel="stylesheet">
<!--Color Switcher Mockup-->
<link href="css/color-switcher-design.css" rel="stylesheet">
<!--Color Themes-->
<link id="theme-color-file" href="css/color-themes/default-theme.css" rel="stylesheet">

 <?php include "includes/favicon.php" ?>

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<style>
    .row
    {
            flex-wrap: wrap !important;

    }
</style>
</head>

<body>
<div class="page-wrapper">
 	
    <!-- Preloader -->
    <div class="preloader"></div>
 	
    <!-- Main Header-->
    <header class="main-header header-style-one">
    
        <!--Header Top-->
        <div class="header-top">
            <div class="auto-container">
                <div class="clearfix">
                    <!--Top Left-->
                    <div class="top-left clearfix">
                        <ul class="links clearfix">
                            <li><a href="#"><span class="icon fa fa-map-marker"></span>Mumbai, India</a></li>
                            <li><a href="#"><span class="icon fa fa-envelope"></span>vijay@agileteq.in</a></li>
                        </ul>
                    </div>

                    <!--Top Right-->
                    <div class="top-right pull-right">
                        <div class="text">Welcome to Agile Technologies</div>
                    </div>
                </div>
            </div>
        </div>
    
        <!--Header-Upper-->
        <div class="header-upper">
            <div class="auto-container">
                <div class="clearfix">
                    
                    <div class="pull-left logo-box">
                        <div class="logo"><a href="index.php"><img src="image/agilelogo.png" alt="" title=""></a></div>
                    </div>
                    
                    <div class="pull-right upper-right clearfix">
                        
                        <!--Info Box-->
                        <div class="upper-column info-box">
                            <div class="icon-box"><span class="flaticon-clock-2"></span></div>
                            <ul>
                                <li><strong>09:30 am - 06:30 pm</strong></li>
                                <li>Business Hours</li>
                            </ul>
                        </div>
                        
                        <!--Info Box-->
                        <div class="upper-column info-box">
                            <div class="icon-box"><span class="flaticon-phone-call"></span></div>
                            <ul>
                                <li><strong>+91 900 4520 912</strong></li>
                                <li>Discuss any Queries</li>
                            </ul>
                        </div>
                        
                        <!--Info Box-->
                        <div class="upper-column info-box">
                            <ul class="social-nav">
                                <li><a href="#"><span class="fa fa-facebook-f"></span></a></li>
                                <li><a href="#"><span class="fa fa-instagram"></span></a></li>
                                <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                            </ul>
                        </div>
                        
                    </div>
                    
                </div>
            </div>
        </div>
        <!--End Header Upper-->
        
        <!--Header Lower-->
        <div class="header-lower">
            
            <div class="auto-container">
                <div class="nav-outer clearfix">

                    <!-- Main Menu -->
					<nav class="main-menu navbar-expand-md">
						<div class="navbar-header">
							<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
						</div>
						
                            <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                <ul class="navigation clearfix">
                                    <li ><a href="index.php">Home</a>
                                        <!--<ul>-->
                                        <!--    <li><a href="index.html">Homepage One</a></li>-->
                                        <!--    <li><a href="index-2.html">Homepage Two</a></li>-->
                                        <!--    <li><a href="index-3.html">Homepage Three</a></li>-->
                                        <!--    <li><a href="index-4.html">Homepage four</a></li>-->
                                        <!--    <li><a href="index-5.html">Homepage Five</a></li>-->
                                        <!--    <li><a href="index-6.html">Homepage Six</a></li>-->
                                        <!--    <li class="dropdown"><a href="#">Header Styles</a>-->
                                        <!--        <ul>-->
                                        <!--            <li><a href="index.html">Header Style One</a></li>-->
                                        <!--            <li><a href="index-2.html">Header Style Two</a></li>-->
                                        <!--            <li><a href="index-3.html">Header Style Three</a></li>-->
                                        <!--            <li><a href="index-4.html">Header Style Four</a></li>-->
                                        <!--            <li><a href="index-5.html">Header Style Five</a></li>-->
                                        <!--            <li><a href="index-6.html">Header Style Six</a></li>-->
                                        <!--        </ul>-->
                                        <!--    </li>-->
                                        <!--</ul>-->
                                    </li>
                                    <li ><a href="aboutus.php">About us</a>
              <!--                          <ul>-->
              <!--                              <li><a href="#">About</a></li>-->
                                            <!--<li><a href="price.html">Price</a></li>-->
                                            <!--<li><a href="faq.html">Faq's</a></li>-->
                                            <!--<li><a href="testimonial.html">Testimonial</a></li>-->
                                            <!--<li><a href="comming-soon.html">Comming Soon</a></li>-->
                                            <!--<li><a href="error-page.html">Error Page</a></li>-->
              <!--                              <li><a href="team.html">Team</a></li>-->
              <!--                              <li><a href="#">Team Single</a></li>-->
              <!--                          </ul>-->
                                    </li>
                                     <li class="dropdown"><a href="#">Products</a>
                                        <ul>
                                           
                                            <li class="dropdown"><a href="#">Centrifuge</a>
                                                <ul>
                                                    <li><a href="centrif.php">Centrif G | (General Purpose Centrifuge)</a></li>
                                                     <li><a href="invitron.php">Invitron H | (IVF Lab Centrifuge)</a></li>
                                                      <li><a href="labortatorycentrifuge.php">Labortatory Centrifuge</a></li>
                                                      <li><a href="refrigeratedlabortatorycentrifuge.php">Refrigerated Labortatory Centrifuge</a></li>
                                                        
                                                      <li><a href="bloodbankandhospitalcentrifuge.php">Heavy Duty Blood Bank & Hospital Centrifuge</a></li>
                                                          <!--<li><a href="#">Centriteq H/R</a></li>-->
                                                   
                                                </ul>
                                            </li>
                                                 <li class="dropdown"><a href="#">Blood Bank Instruments</a>
                                                <ul class="submenu">
                                                    <li><a href="bloodcollectionmonitor.php">Blood Collection Monitor</a></li>
                                                     <!--<li><a href="#">Perfectron C | Blood Bag Centrifuge</a></li>-->
                                                      <li><a href="weighingscale.php">Blood Bank Weighing Scale</a></li>
                                                      <li><a href="plasmaexpressor.php">Plasma Extractor / Expressor</a></li>
                                                        
                                                      <li><a href="bloodbankcentrifuge.php">Blood Bank Centrifuge</a></li>
                                                          <li><a href="bloodbankrefrigerator.php">Blood Bank Refrigerator</a></li>
                                                            <!--<li><a href="#">Blood Bank Centrifuge</a></li>-->
                                                          <li><a href="bloodbagtubesealer.php">Blood Bag Tube Sealer</a></li>
                                                            <li><a href="blooddonorcouch.php">Blood Donor Couch</a></li>
                                                          <li><a href="thawingbath.php">Plasma thawing Bath</a></li>
                                                            <li><a href="plasmafreezer.php">Plasma Freezer -40'C</a></li>
                                                          <li><a href="plateletsincubator.php">Platelet Incubator</a></li>
                                                            <li><a href="ultralowfreezer.php">-80'C Ultra Low Freezer</a></li>
                                                              <li><a href="rhviewbox.php">Rh View Box</a></li>
                                                            <li><a href="cryobath.php">Cryobath</a></li>
                                                   
                                                </ul>
                                            </li>
                                                        <li class="dropdown"><a href="#">Laboratory & Research Instruments</a>
                                                    
                                                <ul class="submenu">
                                                    <li><a href="lab-autoclaves.php">Laboratory Premium autoclaves</a></li>
                                                     <li><a href="biosafetycabinets.php">Biological Safety Cabinets</a></li>
                                                    <li class="dropdown"><a href="#">Incubators</a>
                                                <ul class="topss">
                                                    <li><a href="bacteriologicalincubator.php">Bacteriological Incubator</a></li>
                                                     <li><a href="bodincubator.php">B.O.D Incubator</a></li>
                                                      <li><a href="coolingincubator.php">Cooling Incubator</a></li>
                                                      <li><a href="waterbathshaker.php">Water Bath Incubator Shaker [Metabolic Shaker]</a></li>
                                                   
                                                </ul>
                                            </li>
                                                      <li><a href="laboratoryoven.php">Laboratory Oven</a></li>
                                                      <li><a href="hot-air-oven.php">Hot Air Oven</a></li>
                                                      <li><a href="openairshakers.php">Open Type Rotary Shakers</a></li>
                                                      <li><a href="temperaturecontrolledshakers.php">Temperature controlled Shakers</a></li>
                                                          <li><a href="stackableshakingincubator.php">Stackable Shaking Incubator</a></li>
                                                          <li><a href="lgtemperaturecontrolledshakers.php">Large Volume Temperature Controlled Shakers</a></li>
                                                            <li><a href="environmentchambers.php">Environmental Test Chambers / Stability Chambers</a></li>
                                                         
                                                </ul>
                                            </li>
                                                 <li class="dropdown"><a href="#">Bioreactor / Utilities</a>
                                                <ul>
                                                    <li><a href="bioreactor.php">Laboratory Autoclavable Bioreactor</a></li>
                                                     <li><a href="biorac.php">BioRac I</a></li>
                                                      <li><a href="bioprocesssoftwarecontrol.php">Advanced Bioprocess Software Control</a></li>
                                                      <li><a href="glasswarewasheranddrier.php">Automatic Laboratory Glassware washer and drier</a></li>
                                                   
                                                </ul>
                                            </li>
                                          
                                         
                                        </ul>
                                    </li>
                                    <li ><a href="customerservices.php">Customer Services</a>
                                        <!--<ul>-->
                                        <!--    <li><a href="services.html">Services</a></li>-->
                                        <!--    <li><a href="#">Services Single</a></li>-->
                                        <!--</ul>-->
                                    </li>
                                     <li ><a href="testimonials.php">Testimonials</a>
                                        <!--<ul>-->
                                        <!--    <li><a href="services.html">Services</a></li>-->
                                        <!--    <li><a href="#">Services Single</a></li>-->
                                        <!--</ul>-->
                                    </li>
                                    <li ><a href="contact.php">Contact</a>
                                        <!--<ul>-->
                                        <!--    <li><a href="services.html">Services</a></li>-->
                                        <!--    <li><a href="#">Services Single</a></li>-->
                                        <!--</ul>-->
                                    </li>
                                   

                                    <!--<li class="dropdown has-mega-menu"><a href="#">Test</a>-->
                                    <!--    <div class="mega-menu">-->
                                    <!--        <div class="mega-menu-bar row clearfix">-->
                                    <!--            <div class="column col-lg-4 col-md-4 col-sm-12">-->
                                    <!--                <h3>About Us</h3>-->
                                    <!--                <ul>-->
                                    <!--                    <li><a href="team.html">Team</a></li>-->
                                    <!--                    <li><a href="#">Team Single</a></li>-->
                                    <!--                    <li><a href="testimonials.html">Testimonial</a></li>-->
                                    <!--                    <li><a href="faq.html">FAQ's</a></li>-->
                                    <!--                    <li><a href="comming-soon.html">Coming Soon</a></li>-->
                                    <!--                </ul>-->
                                    <!--            </div>-->
                                    <!--            <div class="column col-lg-4 col-md-4 col-sm-12">-->
                                    <!--                <h3>Solutions</h3>-->
                                    <!--                <ul>-->
                                    <!--                    <li><a href="#">Solutions</a></li>-->
                                    <!--                    <li><a href="#">Chemical Engineering</a></li>-->
                                    <!--                    <li><a href="#">Energy & Power Engineering</a></li>-->
                                    <!--                    <li><a href="#">Oil & Gas Engineering</a></li>-->
                                    <!--                    <li><a href="#">Civil Engineering</a></li>-->
                                    <!--                </ul>-->
                                    <!--            </div>-->
                                    <!--            <div class="column col-lg-4 col-md-4 col-sm-12">-->
                                    <!--                <h3>Blog</h3>-->
                                    <!--                <ul>-->
                                    <!--                    <li><a href="blog.html">Our Blog</a></li>-->
                                    <!--                    <li><a href="blog-classic.html">Blog Classic</a></li>-->
                                    <!--                    <li><a href="blog-left-sidebar.html">Blog Left Sidebar</a></li>-->
                                    <!--                    <li><a href="blog-right-sidebar.html">Blog Right Sidebar</a></li>-->
                                    <!--                    <li><a href="#">Blog Details</a></li>-->
                                    <!--                </ul>-->
                                    <!--            </div>-->
                                                
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</li>-->

                                 </ul>
                            </div>
					</nav>
					<!-- Main Menu End-->

                    <div class="outer-box clearfix">
                        
                        <!--Search Box-->
                        <!--<div class="search-box-outer">-->
                        <!--    <div class="dropdown">-->
                        <!--        <button class="search-box-btn dropdown-toggle" type="button" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-search"></span></button>-->
                        <!--        <ul class="dropdown-menu pull-right search-panel" aria-labelledby="dropdownMenu3">-->
                        <!--            <li class="panel-outer">-->
                        <!--                <div class="form-container">-->
                        <!--                    <form method="post" action="blog.html">-->
                        <!--                        <div class="form-group">-->
                        <!--                            <input type="search" name="field-name" value="" placeholder="Search Here" required>-->
                        <!--                            <button type="submit" class="search-btn"><span class="fa fa-search"></span></button>-->
                        <!--                        </div>-->
                        <!--                    </form>-->
                        <!--                </div>-->
                        <!--            </li>-->
                        <!--        </ul>-->
                        <!--    </div>-->
                        <!--</div>-->
                        
                        <div class="advisor-box">
                            <a class="theme-btn advisor-btn" href="pdfs/Brochure BBI.pdf" download>Download catalogue</a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!--End Header Lower-->
    
    </header>


	<!--Page Title-->
    <section class="page-title" style="background-image:url(image/innerbanner.jpg)">
    	<div class="auto-container">
        	<h1>Blood Collection Monitor</h1>
            <ul class="page-breadcrumb">
            	<li><a href="index.php">HOME</a></li>
                <li>BLOOD COLLECTION MONITOR</li>
            </ul>
        </div>
    </section>
    <!--End Page Title-->
    
     <!--Factory Section-->
    <section class="factory-section">
    	<div class="auto-container">
        	<div class="row clearfix">
            	
                <div class="content-column col-lg-7 col-md-12 col-sm-12">
                	<div class="inner-column">
                    	<!--<div class="icons-box">-->
                     <!--   	<span class="icon flaticon-factory"></span>-->
                     <!--       <span class="icon fa fa-bolt"></span>-->
                     <!--       <span class="icon flaticon-home-2"></span>-->
                     <!--   </div>-->
                        <h2>Blood Collection Monitor</h2>
                        <div class="text">Blood Collection Monitor is a microcomputer device used to monitor the gathering of a blood donation to guard against over or under bleeding of the patient for gelation of blood and Anticoagulant without clot formation in the blood bag.Weighing with precision and in a timely manner. The Blood Collection Monitor is a compact product that includes smooth and gentle rocking for uniform mixing of anticoagulation and blood from a donor without blood clotting.</div>
						<!--<a href="#" class="theme-btn btn-style-one">Factory Overview</a>-->
                    </div>
                </div>
                
                <div class="video-column col-lg-5 col-md-12 col-sm-12">
                	<div class="inner-column">
                    	<!--Video Box-->
                        <div class="video-box">
                           <figure class="image d-flex justify-content-center">
                                <img src="image/bloodbank1.jpg" alt="img" class="imgg-fluid">
                            </figure>
                         
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!--End Factory Section-->
    
    
     <!--Sidebar Page Container-->
    <div class="sidebar-page-container">
    	<div class="auto-container">
        	<div class="row clearfix">
                <!--Content Side-->
                <div class="content-side col-lg-12 col-md-12 col-sm-12">
                	<div class="service-single">
	
                        
                        <!--Services Info Tabs-->
                        <div class="Services-info-tabs">
                            <!--Service Tabs-->
                            <div class="service-tabs tabs-box">
                            
                                <!--Tab Btns-->
                                <ul class="tab-btns tab-buttons clearfix">
                                    <li data-tab="#prod-details" class="tab-btn active-btn">Features</li>
                                    <li data-tab="#prod-spec" class="tab-btn">Specfications</li>
                                    <!--<li data-tab="#prod-reviews" class="tab-btn">Specializations</li>-->
                                </ul>
                                
                                <!--Tabs Container-->
                                <div class="tabs-content">
                                    
                                    <!--Tab / Active Tab-->
                                    <div class="tab active-tab" id="prod-details">
                                        <div class="content">
                                        <ul class="list-style-four">
                                            	 <li><a href="#">Developed for both stationary and mobile use for convenient and safe collection of blood</a></li>
                                <li><a href="#">Volume adjustments / 16x2 Giant LCD display with White Led light</a></li>
                                <li><a href="#">Edge gentle blood mixing with coagulant and management of collection period.</a></li>
                                <li><a href="#">Sound and graphical indicators for high flow (> 180 ml/min) and low flow (20 ml/min) and collection Begin</a></li>
                                <li><a href="#">Microprocessor-based controlling system with +/- 1 ml accuracy.</a></li>
                                <li><a href="#">Automatic check on Blood flow rate and collection duration during collection</a></li>
                                <li><a href="#">Auto tare facility / Auto release function with Removable Magnetic Tray.</a></li>
                                <li><a href="#">Comes in 2D (See Saw) and 3D movements.</a></li>
                                <li><a href="#">Set Volume, Process Volume, Weight, Flow Rate, Time, Current Status, and Battery Percentage are all displayed.</a></li>
                                <li><a href="#">The volume can be adjusted to 1 ml. Increase the number of pre-set points by two (350 & 450 ml)</a></li>
                                <li><a href="#">The volume ranges from 1 ml to 999 ml.</a></li>
                                <li><a href="#">Flexible Low Flow & High Flow points provision & maintenance for pausing collection and changing programmes during blood collection</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <!--Tab-->
                                    <div class="tab" id="prod-spec">
                                        <div class="content">
                                            
            <!--Cart Outer-->
            <div class="cart-outer">
                <div class="table-outer">
                    <table class="cart-table">
                        <thead class="cart-header">
                            <tr>
                            
                            	<th class="prod-column">CAT NO</th>
                                <th class="price">AT BCMII</th>
                                <th>AT BCM IIDX</th>
                            </tr>
                        </thead>
                        <tbody>
                        	<tr>
                                <td><h4 class="prod-title">Input Volt</h4></td>
                                <td class="total">230 V AC</td>
                                <td class="total">230 V AC</td>
                            </tr>
                            	<tr>
                                <td><h4 class="prod-title">Oscillation RPM</h4></td>
                                <td class="total">12 ± 1RPM</td>
                                <td class="total">12 ± 1RPM</td>
                            </tr>
                            	<tr>
                                <td><h4 class="prod-title">Oscillation Type</h4></td>
                                <td class="total">2 D</td>
                                <td class="total">2 D</td>
                            </tr>
                            	<tr>
                                <td><h4 class="prod-title">Battery Support</h4></td>
                                <td class="total">------</td>
                                <td class="total">Up to 11 Hrs.</td>
                            </tr>
                            	<tr>
                                <td><h4 class="prod-title">Dimension</h4></td>
                                <td class="total">26x28.5x14 cm</td>
                                <td class="total">26x28.5x14 cm</td>
                            </tr>
                            	<tr>
                                <td><h4 class="prod-title">Weight</h4></td>
                                <td class="total">4.5 Kg</td>
                                <td class="total">6 Kg</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

			</div>
                                        </div>
                                    </div>
                                    
                                    <!--Tab-->
                                    <div class="tab" id="prod-reviews">
                                        <div class="content">
                                            <p>Processing and refining operatons turn crude oil and gas into marktable products. In the case of crude oil, these products include heating oil, gasoline for use in vehicles, jet fuel, and diesel oil. Oil refining processes include dis-catalytic cracking, alkylation, isomerization and hydrotreating.</p>
                                            <p>Again is there anyone who loves or pursues or desires to obtain pain of itself, because it is pain, but seds because occasionally circumstances occur in which toil and pain can procure him some great pleasure.</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            
                        </div>
                        <!--End Product Info Tabs-->
                        
                    </div>
                </div>
            
            </div>
        </div>
    </div>
   
  <?php include "includes/footer.php" ?>
</div>    
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target=".main-header"><span class="icon fa fa-angle-double-up"></span></div>



<script src="js/jquery.js"></script> 
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/owl.js"></script>
<script src="js/appear.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/jquery.bootstrap-touchspin.js"></script>
<script src="js/script.js"></script>
<script src="js/color-settings.js"></script>

</body>
</html>