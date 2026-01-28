<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Yuva Dihansa Technicals</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">

<link rel="stylesheet" href="css/style.css">

<script src="js/contact.js" defer></script>


<style>
body { font-family: Poppins, sans-serif; }
html { scroll-behavior: smooth; }

.nav-pills .nav-link {
  color: #fff;
  border-radius: 50px;
  padding: 8px 18px;
  margin: 0 5px;
}
.nav-pills .nav-link.active,
.nav-pills .nav-link:hover {
  background: #f5bf23;
  color:blue;
}

.home-slide {
  min-height: 90vh;
  display: flex;
  align-items: center;
  background-size: cover;
  background-position: center;
  color: #fff;
}
.home-content {
  background:rgba(0,0,0,0.6);
  padding: 30px;
  border-radius: 10px;
  max-width: 700px;
}

section { padding: 80px 0; }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-info fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#"><img src="images/LOGO (2).png" height="45"></a>
    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#nav"></button>

    <div class="collapse navbar-collapse justify-content-end" id="nav">
      <ul class="nav nav-pills">
        <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>

  <div class="icons">
    <div id="menu-btn" class="fas fa-bars"></div>
  </div>
</nav>

<!-- HOME -->
<section id="home" class="pt-5 mt-5">
<div class="swiper home-slider">
<div class="swiper-wrapper">

<div class="swiper-slide home-slide" style="background-image:url(images/b2.png)">
<div class="container">
<div class="home-content">
<h1>YUVA DIHANSA TECHNICALS</h1>
<p>HVAC | Cold Rooms | Commercial Kitchens | Electrical | Plumbing | Control panel </p>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/k1.jpeg)">
<div class="container">
<div class="home-content">
<h1>COMMERCIAL KITCHENS EQUIPMENTS INSTALLATION & MAINTENANCE</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/hvac2.jpg.png)">
<div class="container">
<div class="home-content">
<h1>HVAC SYSTEMS SERVICES</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/hvac1.jpg.png)">
<div class="container">
<div class="home-content">
<h1>COLD ROOMS SERVICES</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/p1.jpg)">
<div class="container">
<div class="home-content">
<h1>PLUMBING SERVICES</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/e3.jpeg)">
<div class="container">
<div class="home-content">
<h1>ELECTRICAL SERVICES</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/cr1.webp)">
<div class="container">
<div class="home-content">
<h1>COMMERCIAL REFRIGERATION</h1>
</div>
</div>
</div>

<div class="swiper-slide home-slide" style="background-image:url(images/sg.jpg)">
<div class="container">
<div class="home-content">
<h1>DESIGN OF SWITCHGEAR & CONTROL PANELS MAINTENANCE & INSTALLATION</h1>
</div>
</div>
</div>

</div>
<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>
</div>
</section>

<section class="about" id="about">
  <h1 class="heading">About</h1>

  <div class="row">
    <div class="images">
      <img src="images/om.jpg" alt="">
      <img src="images/k4.jpg" alt="">
    </div>

    <div class="content">
      <h3>Our Company</h3>
      <p><strong>YUVA DIHANSA TECHNICALS</strong> Company is a leading Engineering services & maintenance company based in Muscat, Oman.<br>
        We are committed to delivering the highest quality and ensuring total client satisfaction through world-class professional standards and efficiency. Over the years, we have proudly completed numerous projects in the field of contracting and development. we serve oil & gas, government, commercial and industrial sectors.<br>
        We primarily focus on excellence and personalized service, delivering the highest quality professional design, supplies, and installation in the following areas:</p>

      <ul>
        <li>Cold Rooms</li>
        <li>Warehouses & Steel Structures</li>
        <li>Electrical</li>
        <li>Plumbing</li>
        <li>Commercial Kitchen</li>
        <li>HVAC</li>
        <li>Commercial Refrigeration</li>
      </ul>
    </div>
  </div>
</section>
<!-- ================= ABOUT END ================= -->


<!-- SERVICES -->
<section id="services" class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-5">Our Services</h2>
    <div class="row g-4">

      <!-- Cold Room Works -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/coldroom.png" class="card-img-top p-4" alt="Cold Room Works">
          <div class="card-body">
            <h5>Cold Room Works</h5>
            <p>Design & installation services.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service1">Read More</button>
          </div>
        </div>
      </div>

      <!-- HVAC Systems -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/hva.png" class="card-img-top p-4" alt="HVAC Systems">
          <div class="card-body">
            <h5>HVAC Systems</h5>
            <p>Commercial HVAC solutions.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service2">Read More</button>
          </div>
        </div>
      </div>

      <!-- Warehouse & Steel Structures -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/steel.png" class="card-img-top p-4" alt="Steel Warehouse">
          <div class="card-body">
            <h5>Warehouse & Steel Structures</h5>
            <p>Design & construction of steel warehouses.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service3">Read More</button>
          </div>
        </div>
      </div>

      <!-- Electrical Works -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/electrical.png" class="card-img-top p-4" alt="Electrical Works">
          <div class="card-body">
            <h5>Electrical Works</h5>
            <p>Complete electrical & ELV solutions.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service4">Read More</button>
          </div>
        </div>
      </div>

      <!-- Plumbing Works -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/plum.png" class="card-img-top p-4" alt="Plumbing Works">
          <div class="card-body">
            <h5>Plumbing Works</h5>
            <p>Water supply, drainage & sanitary systems.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service5">Read More</button>
          </div>
        </div>
      </div>

      <!-- Commercial Refrigeration -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/com.png" class="card-img-top p-4" alt="Commercial Refrigeration">
          <div class="card-body">
            <h5>Commercial Refrigeration</h5>
            <p>Industrial refrigeration solutions.</p>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service6">Read More</button>
          </div>
        </div>
      </div>
      <!-- Commercial Kitchen -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
        <img src="images/kitch.png" class="card-img-top p-4" alt="Commercial Kitchen">
        <div class="card-body">
          <h5>Commercial Kitchen</h5>
          <p>Professional kitchen installations.</p>
          <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#service7">Read More</button>
        </div>
      </div>
    </div>

    </div>
  </div>
</section>

<!-- Modals -->
<!-- Service 1 -->
<div class="modal fade" id="service1" tabindex="-1" aria-labelledby="service1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service1Label">Cold Room Works</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        We provide full design and installation services for insulated cold rooms and storage panels for industrial and commercial use, ensuring energy efficiency and reliability.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Service 2 -->
<div class="modal fade" id="service2" tabindex="-1" aria-labelledby="service2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service2Label">HVAC Systems</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Commercial HVAC solutions including system design, installation, and maintenance for optimal climate control and energy efficiency.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Service 3 -->
<div class="modal fade" id="service3" tabindex="-1" aria-labelledby="service3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service3Label">Warehouse & Steel Structures</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Design and construction of steel warehouses and industrial structures, including planning, fabrication, and installation of durable frameworks.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Service 4 -->
<div class="modal fade" id="service4" tabindex="-1" aria-labelledby="service4Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service4Label">Electrical Works</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Complete electrical and ELV solutions including wiring, lighting, security systems, and low-voltage installations for commercial and industrial projects.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Service 5 -->
<div class="modal fade" id="service5" tabindex="-1" aria-labelledby="service5Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service5Label">Plumbing Works</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Professional plumbing solutions including water supply, drainage, and sanitary systems for commercial and residential projects.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Service 6 -->
<div class="modal fade" id="service6" tabindex="-1" aria-labelledby="service6Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="service6Label">Commercial Refrigeration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Industrial refrigeration solutions including installation, maintenance, and repair of commercial freezers, coolers, and display units.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!--Service 7-->
<div class="modal fade" id="service7" tabindex="-1" aria-labelledby="service7Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="service7Label">
          Commercial Kitchen Equipment Works
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        We provide complete commercial kitchen equipment solutions including
        design, supply, installation, testing, and maintenance for restaurants,
        hotels, cafeterias, and industrial kitchens. Our services ensure
        efficient workflow, hygiene standards, and compliance with safety
        regulations.
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
          Close
        </button>
      </div>

    </div>
  </div>
</div>



<!-- PROJECTS -->
<section class="projects py-5" id="projects">
  <div class="container">
    <h1 class="heading text-center mb-5">Our Projects</h1>
    <div class="row g-4">

      <!-- Commercial Kitchen -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/c1.webp" class="card-img-top p-2" alt="Commercial Kitchen">
          <div class="card-body">
            <h5>Commercial Kitchen</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project1">View Details</button>
          </div>
        </div>
      </div>

      <!-- Cold Rooms -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/cold.png" class="card-img-top p-2" alt="Cold Rooms">
          <div class="card-body">
            <h5>Cold Rooms</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project2">View Details</button>
          </div>
        </div>
      </div>

      <!-- Electrical -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/e4.jpg" class="card-img-top p-2" alt="Electrical">
          <div class="card-body">
            <h5>Electrical</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project3">View Details</button>
          </div>
        </div>
      </div>

      <!-- Plumbing -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/p4.jpg" class="card-img-top p-2" alt="Plumbing">
          <div class="card-body">
            <h5>Plumbing</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project4">View Details</button>
          </div>
        </div>
      </div>

      <!-- HVAC -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/h1.jpg" class="card-img-top p-2" alt="HVAC">
          <div class="card-body">
            <h5>HVAC</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project5">View Details</button>
          </div>
        </div>
      </div>

      <!-- Commercial Refrigeration -->
      <div class="col-md-4">
        <div class="card h-100 text-center">
          <img src="images/cr.webp" class="card-img-top p-2" alt="Commercial Refrigeration">
          <div class="card-body">
            <h5>Commercial Refrigeration</h5>
            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#project6">View Details</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Modals for Projects -->

<!-- Project 1: Commercial Kitchen -->
<div class="modal fade" id="project1" tabindex="-1" aria-labelledby="project1Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project1Label">Commercial Kitchen</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Complete design, installation, and maintenance of commercial kitchens for restaurants, hotels, and catering services. Focused on efficiency, hygiene, and safety standards.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Project 2: Cold Rooms -->
<div class="modal fade" id="project2" tabindex="-1" aria-labelledby="project2Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project2Label">Cold Rooms</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Installation of insulated cold rooms and storage panels for industrial and commercial purposes, ensuring energy efficiency and reliable performance.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Project 3: Electrical -->
<div class="modal fade" id="project3" tabindex="-1" aria-labelledby="project3Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project3Label">Electrical</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Complete electrical systems including wiring, lighting, and ELV solutions for commercial and industrial projects.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Project 4: Plumbing -->
<div class="modal fade" id="project4" tabindex="-1" aria-labelledby="project4Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project4Label">Plumbing</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Water supply, drainage, and sanitary system installations for commercial and residential buildings.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Project 5: HVAC -->
<div class="modal fade" id="project5" tabindex="-1" aria-labelledby="project5Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project5Label">HVAC</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Installation and maintenance of HVAC systems for commercial and industrial buildings, ensuring optimal climate control and energy efficiency.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Project 6: Commercial Refrigeration -->
<div class="modal fade" id="project6" tabindex="-1" aria-labelledby="project6Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="project6Label">Commercial Refrigeration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Industrial refrigeration projects including walk-in coolers, freezers, and display units for commercial establishments.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- CONTACT -->
<!-- CONTACT -->
<section id="contact" class="bg-secondary text-white py-5">
  <div class="container">
    <h2 class="text-center mb-5">Contact Us</h2>
    <div class="row g-4 align-items-stretch">

      <!-- Contact Form -->
      <div class="col-md-6">
      <form id="contactForm" method="POST" action="save_contact.php">
        <input type="text" id="name" name="name" class="form-control mb-3" placeholder="Name">
        <small class="text-danger" id="nameError"></small>

        <input type="tel" id="phone" name="phone" class="form-control mb-3" placeholder="Phone Number">
        <small class="text-danger" id="phoneError"></small>

        <input type="email" id="email" name="email" class="form-control mb-3" placeholder="Email">
        <small class="text-danger" id="emailError"></small>

        <textarea id="message" name="message" class="form-control mb-3" rows="4" placeholder="Message"></textarea>
        <small class="text-danger" id="messageError"></small>

        <button type="submit" class="btn btn-warning w-100">Send Message</button>
        <p id="successMsg" class="mt-3 text-success text-center"></p>
    </form>
</div>


      <!-- Map & Office Info -->
      <div class="col-md-6">
        <div class="row g-3">
          <!-- Google Map -->
          <div class="col-12 mb-3">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3655.551666765185!2d58.561925073531086!3d23.62040669375789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e91f78583a8b82f%3A0x14ead28d3c8b5dc0!2sMutrah%20Souq!5e0!3m2!1sen!2som!4v1767515788237!5m2!1sen!2som" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>

          <!-- Our Office Info -->
          <div class="col-12">
            <div class="p-4 bg-secondary bg-opacity-25 rounded h-100">
              <h5 class="mb-3">Our Office</h5>
              <p><i class="fas fa-map-marker-alt me-2 text-warning"></i>Muscat, Oman</p>
              <p><i class="fas fa-phone me-2 text-warning"></i>+968 7997 2900</p>
              <p><i class="fas fa-envelope me-2 text-warning"></i>info@yuva-dihansa.com</p>
              <p><i class="fas fa-clock me-2 text-warning"></i>Sun – Thu: 8:00 AM – 6:00 PM</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- FOOTER -->
<footer class="bg-black text-white text-center py-3">
© Yuva Dihansa Technicals
</footer>

<!-- SERVICE MODALS -->
<div class="modal fade" id="service1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5>Cold Room Works</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<p>We provide design, supply, installation and commissioning of cold rooms for hotels, supermarkets and industries.</p>
</div>
</div>
</div>
</div>

<div class="modal fade" id="service2">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5>HVAC Systems</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<p>Complete HVAC solutions including VRF, ducted and split systems with maintenance support.</p>
</div>
</div>
</div>
</div>

<div class="modal fade" id="service3">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5>Commercial Kitchen</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<p>Design and installation of professional commercial kitchen equipment for restaurants and hotels.</p>
</div>
</div>
</div>
</div>

<!-- PROJECT MODAL -->
<div class="modal fade" id="project1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5>Commercial Kitchen Project</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<p>Successfully completed commercial kitchen project including exhaust, equipment installation and testing.</p>
</div>
</div>
</div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

<script>
new Swiper(".home-slider", {
  loop: true,
  autoplay: { delay: 4000 },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev"
  }
});
</script>

</body>
</html>
