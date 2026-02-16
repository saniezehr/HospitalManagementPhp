<?php
include('header.php');
?>
<style>


    .card {
  overflow: hidden; /* Ensure the content doesn't overflow */
  position: relative; /* Positioning context for absolute elements */
  transition: transform 0.3s; /* Card hover animation */
  border-radius: 10px; /* Rounded corners */
  box-shadow: 0 1px 5px rgba(0, 0, 0, 0.2); /* Subtle shadow */
}

.card:hover {
  transform: scale(1.05); /* Scale up on hover */
}

.profile-info {
  display: none; /* Initially hide the profile info */
  position: absolute; /* Position it over the card */
  bottom: 10px; /* Adjust to position it nicely */
  left: 10px;
  right: 10px;
  background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent background */
  padding: 10px;
  border-radius: 5px; /* Rounded corners */
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
  opacity: 0; /* Start hidden */
  transition: opacity 0.3s ease, transform 0.3s ease; /* Smooth transition for visibility */
  transform: translateY(10px); /* Move slightly down */
}

/* Show profile info on hover */
.card:hover .profile-info {
  display: block; /* Show the info on hover */
  opacity: 1; /* Fade in */
  transform: translateY(0); /* Move to its original position */
}

.profile-info:hover {
  background-color: rgba(255, 255, 255, 1); /* Change background color on hover */
  transform: scale(1.02); /* Slightly scale up */
  transition: ease-in-out 0.2s; /* Smooth scaling */
}

</style>
<!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
                <div class="col-lg-8 mb-4 order-0">
                  <div class="card">
                    <div class="d-flex align-items-end row">
                      <div class="col-sm-7">
                        <div class="card-body">
                          <h5 class="card-title text-primary">MY PROFILE</h5>
                         

                          <a href="myprofile.php" class="btn btn-sm btn-outline-primary">View </a>
                        </div>
                      </div>
                      <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                          <img
                            src="../assets/img/illustrations/man-with-laptop-light.png"
                            height="140"
                            alt="View Badge User"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="col-lg-6 col-md-4 order-1">
                  <div class="row">
                    <div class="col-lg-4 col-md-12 col-6 mb-4">
                      <a href="bookAppointment.php">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                          <i class="fas fa-clock  text-success fw-semibold " style="font-size: 30px;"></i>
                              
                            </div>
                           
                          </div>
                          <span class="fw-semibold d-block mb-1">Add Appointment</span>
                        </div>
                      </div>
                      </a>
                    </div>
                    <div class="col-lg-4 col-md-12 col-6 mb-4">
                      <a href="viewappointment.php">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                             <i class="fa fa-check text-primary" aria-hidden="true" style="font-size: 30px;"></i>
                            </div>
                            
                          </div>
                          <span>View Appointment</span>
                        </div>
                      </div>
                      </a>
                    </div>

                    <div class="col-lg-4 col-md-12 col-6 mb-4">
                      <div class="card">
              <a href="report.php?p_id=<?php echo $_SESSION['patientId']; ?>" class="menu-link">

                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                             <i class="fa fa-calendar-check-o text-info" aria-hidden="true" style="font-size: 30px;"></i>
                            </div>
                          </div>
                          <span>Reports</span>
                        </div>
                      </div>
                    </div>
                  </div>
</a>
                </div>
                <!-- Total Revenue -->
              
                <!--/ Total Revenue -->
               
                </div>
              </div>
           
            </div>
            <!-- / Content -->

           <?php
           include('footer.php');
           ?>