<?php
include('dbcon.php');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <!-- https://cdnjs.com/libraries/twitter-bootstrap/5.0.0-beta1 -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.0-beta1/css/bootstrap.min.css"
    />

    <!-- Icons: https://getbootstrap.com/docs/5.0/extend/icons/ -->
    <!-- https://cdnjs.com/libraries/font-awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"
    />

    <!-- custom css -->
     <link rel="stylesheet" href="css/front.css">


    <title>COVID-19/VACCINE</title>
    
  </head>
  <body>
   <h1 class="heading_banner" style="text-align: center; margin-top: 50px;">ONLINE COVID-19 TEST AND VACCINATION BOOKING SYSTEM</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">

      <div class="col">
        <a href="admin/html/login.php">
        <div class="banner_item h-100">
          <img src="img/front_banner/admin.jpg" class="card-img-top" alt="...">
          <div class="overlay">
            <div class="overlay-content text-center">
              <h5 class="card-title">ADMIN FOR HOSPITAL & PATIENT</h5>
              <p class="card-text">
                "Manage all vaccine distributions, monitor patient appointments, and access reports on COVID-19 vaccinations across the hospital. Click here to open the Admin Dashboard."
              </p>
            </div>
          </div>
        </div>
      </a>
      </div>
    
      <div class="col">
        <div class="banner_item h-100">
        <a href="hospital/html/register.php">

          <img src="img/front_banner/hospital.jpg" class="card-img-top" alt="...">
          <div class="overlay">
            <div class="overlay-content text-center">
              <h5 class="card-title">HOSPITAL VACCINE MANAGEMENT</h5>
              <p class="card-text">
                "Oversee the administration of COVID-19 vaccines, manage patient records, and monitor vaccine inventory. Click here to access the Hospital Dashboard."
              </p>
            </div>
          </div>
        </div>
      </a>
      </div>
    
      <div class="col">
        <a href="patient/html/register.php">

        <div class="banner_item h-100">
          <img src="img/front_banner/patient.jpg" class="card-img-top" alt="...">
          <div class="overlay">
            <div class="overlay-content text-center">
              <h5 class="card-title">PATIENT VACCINE PORTAL</h5>
              <p class="card-text">
                "Check your vaccination status, book appointments for COVID-19 vaccinations, and view your vaccine reports. Click here to enter the Patient Dashboard."
              </p>
            </div>
          </div>
        </div>
        </a>
      </div>
    
    </div>
    



    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.0-beta1/js/bootstrap.bundle.min.js"></script>

    
  </body>
</html>
