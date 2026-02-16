<?php
include('query.php');
include('header.php');
if(!isset($_SESSION['adminEmail'])){
  echo "<script>location.assign('login.php')</script>";
}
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
<!-- admi -->
<!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
               
                <div class="col-lg-12 col-md-4 order-1">
                  <div class="row">
      <a href="myprofile.php">

                  <div class="col-lg-4 col-md-12 col-6 mb-4">
  <div class="card" style="height: 200px; position: relative;">
    <div class="card-body">
      <div class="card-title d-flex align-items-start justify-content-between">
        <div class="avatar flex-shrink-0">
          <i class="fa fa-user-circle" aria-hidden="true" style="font-size: 35px; color: #696cff; margin-left: 150px; margin-top: 10px;"></i>
        </div>
      </div>
      <span class="fw-bold d-block mb-1 text-center" style="color:black;">MY PROFILE</span>
      <p class="text-center" style="font-size:13px; color:black;">Admin of a hospital and 
        vaccine booking system</p>
      <!-- <p class="profile-info">Admin of a hospital and vaccine booking system, ensuring efficient management of patient appointments and vaccination processes.</p> -->
    </div>
  </div>
  </a>

</div>

                    <div class="col-lg-4 col-md-12 col-6 mb-4 mx-5">
                      <div class="card" style="height: 200px;">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                          <i class="fa fa-book" style="font-size: 35px; color: #696cff; margin-left: 150px; " aria-hidden="true"></i>
                             
                            </div>
                            
                          </div>
                          <span class="fw-bold d-block mb-1 text-center" style="color:black;">REPORTS</span>
      <p class="text-center" style="font-size:13px; color:black;">Admin of a hospital and 
      </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Total Revenue -->
                <div class="col-12 col-lg-12 order-2 order-md-3 order-lg-2 mb-4">
                  <div class="card">
                    <div class="row row-bordered g-0">
                        <h5 class="card-header m-0 me-2 pb-3 text-center">APPOINTMENT DETAILS </h5>
                        <div class="card-body">
                          
                        <div class="card">
                <!-- <h5 class="card-header">Dark Table head</h5> -->
                 <form action="" method="post">
                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;" >Id</th>
                        <!-- <th style=" background:#0C4C8A;" class="text-white" >Pateint Id</th > -->
                        <th style=" background:#0C4C8A;"  class="text-white">Paient Name</th >
                        <th style=" background:#0C4C8A;" class="text-white">Disease</th >
                        <th style=" background:#0C4C8A;" class="text-white">Age</th >
                        <th style=" background:#0C4C8A;" class="text-white">Date</th >
                        <th style=" background:#0C4C8A;" class="text-white">Time</th >
                        <th style=" background:#0C4C8A;" class="text-white">Vaccine</th >
                        <th style=" background:#0C4C8A;" class="text-white">Hospital</th >
                        <th style=" background:#0C4C8A;" class="text-white">Action</th >
                        <!-- <th style=" background:#0C4C8A;" class="text-white" >Actions</th> -->
                      </tr>
                    </thead>
                    <tbody>
                            <?php
                            $query = $pdo->query("select * from appointment");
                            $allAppointments = $query -> fetchAll(PDO::FETCH_ASSOC);
                            foreach($allAppointments as $appointment){
                                ?>
                            <tr>
                            <!-- <td><input class="form-check-input" type="checkbox"></td> -->
                            <td><?php echo $appointment['id']?></td>
                            <!-- <td><?php echo $appointment['p_id']?></td> -->
                            <td><?php echo $appointment['p_name']?></td>
                            <td><?php echo $appointment['p_age']?></td>
                            <td><?php echo $appointment['p_dis']?></td>
                            <td><?php echo $appointment['time']?></td>
                            <td><?php echo $appointment['date']?></td>
                            <td><?php echo $appointment['h_id']?></td>
                            <td><?php echo $appointment['v_id']?></td>

                                <input type="hidden" name="pId" value="<?php echo $appointment['p_id']?>">
                              <?php
                              if($appointment['status'] == 'pending'){
                              ?>
                            <td>
                              <button class="btn btn-info" name="adminapproved">Approved</button>
                            <!-- <input type="hidden" name="pId" value="<?php echo $appointment['p_id']?>"> -->

                            <button class="btn btn-danger" name="adminrejectapp" onclick="return confirm('are  you sure?')">Reject</button></td>

                            <?php
                              }
                              else{
                                ?>
                                <td><?php echo $appointment['status']?></td>
                                <?php
                              }
                            ?>
                            </tr>
                            </tbody>
                            <?php
                            }
                            ?>
                  </table>
                </div>
                 </form>
              </div>
                       
                      </div>
                    </div>
                  </div>
                </div>
                <!--/ Total Revenue -->
            </div>
              <div class="row">
                <!-- Hospital Details -->
                <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
                  <div class="card h-100">
                    <div class="card-header">
                        <h5 class="text-center my-3 mx-5" >HOSPITAL DETAILS </h5>
                        </div>
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                        
                      <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;" >Id</th>
                        <th style=" background:#0C4C8A;" class="text-white" >Name</th >
                        <th style=" background:#0C4C8A;"  class="text-white" >Email</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Password</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Contact</th >
                        <th style=" background:#0C4C8A;" class="text-white" >City</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Address</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Date / Time</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <?php
                      $query=$pdo->query("select * from hospital");
                      $hospital = $query -> fetchAll(PDO :: FETCH_ASSOC);
                      foreach($hospital as $allhospitals){
                      ?>
                    <tr>

                        <td><?php echo $allhospitals['id'] ?></td>
                        <td><?php echo $allhospitals['name'] ?></td>
                        <td><?php echo $allhospitals['email'] ?></td>
                        <td><?php echo $allhospitals['password'] ?></td>
                        <td><?php echo $allhospitals['phonenumber'] ?></td>
                        
                        <td><?php echo $allhospitals['city'] ?></td>
                        <td><?php echo $allhospitals['address'] ?></td>
                        <td><?php echo $allhospitals['date_time'] ?></td>
                        
                     
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="edithospitals.php?id=<?php echo$allhospitals['id'] ?>"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <a class="dropdown-item text-danger" href="?pid=<?php echo $allhospitals['id'] ?>" onclick="return confirm('Do you want to delete this hospital<?php echo $allpatients['name'];?>?');"><i class="bx bx-trash me-1 text-danger"></i> Delete</a
                              >
                            </div>
                          </div>
                        </td>
                      </tr>
                    <?php
                    
                      }?>
                    </tbody>
                  </table>
                </div>

                      </div>
                      
                    </div>
                  </div>
                </div>
                <!--/ Hospital Details -->

                <!-- Patients Details -->
                <div class="col-md-6 col-lg-4 order-1 mb-4">
                  <div class="card h-100">
                    <div class="card-header">
                      <h5 class="text-center my-3 mx-5">PATIENT DETAILS</h5>
                      
                    </div>
                    <div class="card-body">
                    <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;" >Id</th>
                        <th style=" background:#0C4C8A;" class="text-white" >Name</th >
                        <th style=" background:#0C4C8A;"  class="text-white" >Email</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Password</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Contact</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Gender</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Actions</th>
                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <?php
                      $query=$pdo->query("select * from patient");
                      $patient = $query -> fetchAll(PDO :: FETCH_ASSOC);
                      foreach($patient as $allpatients){
                      ?>
                    <tr>

                        <td><?php echo $allpatients['id'] ?></td>
                        <td><?php echo $allpatients['name'] ?></td>
                        <td><?php echo $allpatients['email'] ?></td>
                        <td><?php echo $allpatients['password'] ?></td>
                        <td><?php echo $allpatients['phoneNumber'] ?></td>
                        <td><?php echo $allpatients['gender'] ?></td>
                        
                     
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="editpatients.php?id=<?php echo$allpatients['id'] ?>"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <a class="dropdown-item text-danger" href="?pid=<?php echo $allpatients['id'] ?>" onclick="return confirm('Do you want to delete this patient<?php echo $allpatients['name'];?>?');"><i class="bx bx-trash me-1 text-danger"></i> Delete</a
                              >
                            </div>
                          </div>
                        </td>
                      </tr>
                    <?php
                    
                      }?>
                    </tbody>
                  </table>
                </div>
                    </div>
                  </div>
                </div>
                <!--/ Patient Details-->

                <!-- Transactions -->
                <div class="col-md-6 col-lg-4 order-2 mb-4">
                  <div class="card h-100">
                  <div class="card-header">
                      <h5 class="text-center my-3 mx-5">VACCINE DETAILS</h5>
                      
                    </div>
                    <div class="card-body">
                    <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;" >Id</th>
                        <th style=" background:#0C4C8A;" class="text-white" >Name</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Quantity</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Action</th >

                      </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                      <?php
                      $query=$pdo->query("select * from vaccine");
                      $vaccine = $query -> fetchAll(PDO :: FETCH_ASSOC);
                      foreach($vaccine as $allvaccines){
                      ?>
                    <tr>

                        <td><?php echo $allvaccines['id'] ?></td>
                        <td><?php echo $allvaccines['name'] ?></td>
                        <td><?php echo $allvaccines['qty'] ?></td>
                     
                        <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="editvaccines.php?id=<?php echo$allvaccines['id'] ?>"
                                ><i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                              <a class="dropdown-item text-danger" href="?pid=<?php echo $allvaccines['id'] ?>" onclick="return confirm('Do you want to delete this <?php echo $allvaccines['name'];?> vaccine?');"><i class="bx bx-trash me-1 text-danger"></i> Delete</a
                              >
                            </div>
                          </div>
                        </td>
                      </tr>
                    <?php
                    
                      }?>
                    </tbody>
                  </table>
                </div>
                    </div>
                  </div>
                </div>
                <!--/ Transactions -->
              </div>
            </div>
            <!-- / Content -->

           <?php
           include('footer.php');
           ?>