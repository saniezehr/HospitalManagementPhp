<?php
include('query.php');
include('header.php');
?>
<style>
  .content-wrapper{
    margin-left: 180px;  
    
    }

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
                <!-- <div class="col-lg-8 mb-4 order-0">
                  
                </div> -->
                
                  <div class="row" style="margin-left: 250px;">
                    <a href="myprofile.php">
                    <div class="col-lg-3 col-md-12 col-6 mb-4">

<div class="card" style="height: 200px; position: relative;">
<div class="card-body">
<div class="card-title d-flex align-items-start justify-content-between">
<div class="avatar flex-shrink-0">
<i class="fa fa-user-circle" aria-hidden="true" style="font-size: 35px; color: #696cff; margin-left: 100px; margin-top: 10px;"></i>
</div>
</div>
<span class="fw-bold d-block mb-1 text-center" style="color:black;">MY PROFILE</span>
<p class="text-center" style="font-size:13px; color:black;">Manage appointments, patient records, and vaccine inventory</p>
</div>
</a>



                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                    </div>
                  </div>
                </div>
                <!-- Total Revenue -->

                <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
                <div class="card">
  <form action="" method="post">
  <h5 class="card-header text-center">APPOINTMENT </h5>  

                <div class="table-responsive text-nowrap">
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;" >Id</th>
                        <!-- <th style=" background:#0C4C8A;" class="text-white" >Pateint Id</th > -->
                        <th style=" background:#0C4C8A;"  class="text-white" name="patname" >Paient Name</th >
                        <th style=" background:#0C4C8A;" class="text-white"name="patdise" >Disease</th >
                        <th style=" background:#0C4C8A;" class="text-white" name="patage">Age</th >
                        <th style=" background:#0C4C8A;" class="text-white" name="patdate">Date</th >
                        <th style=" background:#0C4C8A;" class="text-white" name="pattime">Time</th >
                        <th style=" background:#0C4C8A;" class="text-white" name="patvac">Vaccine</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Hospital</th >
                        <th style=" background:#0C4C8A;" class="text-white" >Action</th >
                        <!-- <th style=" background:#0C4C8A;" class="text-white" >Actions</th> -->
                      </tr>
                    </thead>
                    <tbody>
                            <?php
                            $h_id = $_SESSION['hospitalId'];
                            $query = $pdo->prepare("SELECT * FROM appointment WHERE h_id = :hid AND (status = 'Admin_approved' OR status = 'Both_Approved' OR status = 'Hospital_Rejected')");
                            $query->bindParam("hid", $h_id);
                            $query->execute();
                                                        $allAppointments = $query -> fetchAll(PDO::FETCH_ASSOC);
                              // print_r($allAppointments);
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
                            if($appointment['status'] == 'Admin_approved'){
                            ?>
                            <td>
                            <button class="btn btn-info" name="hospApproveapp">Approved</button>

                            <button class="btn btn-danger" name="Hosprejectapp" onclick="return confirm('are  you sure?')">Reject</button></td>
                            <?php
                            } else{
                              ?>
                                <td><?php echo $appointment['status']?></td>
                                <?php
                            }
                            
                            if($appointment['status'] == 'Both_Approved'){
                              ?>
                              <td>
                                
                               <a href="result.php?p_id=<?php echo $appointment['p_id']; ?>" class="btn btn-info" name="result">Result
                              
                              </td>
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
                <!--/ Total Revenue -->
                <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
                  <div class="row">
                    <div class="col-6 mb-4">
                    
                    </div>
                    <div class="col-6 mb-4">
                     
                    </div>
                    <!-- </div>
    <div class="row"> -->
                    <div class="col-12 mb-4">
                      
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <!-- Order Statistics -->
                <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
                  <div class="card h-100">
                  
                    <div class="card-body">
                    <h5 class="card-header text-center">PATIENT DETAILS</h5>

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
                <!--/ Order Statistics -->

                <!-- Expense Overview -->
                <div class="col-md-6 col-lg-4 order-1 mb-4">
                  <div class="card h-100">
                   
                    <div class="card-body px-0">
                    <h5 class="card-header text-center">VACCINES DEATAILS</h5>
                <div class="table-responsive text-nowrap mx-3">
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
                <!--/ Expense Overview -->

                <!-- Transactions -->
                <div class="col-md-6 col-lg-4 order-2 mb-4">
                
                </div>
                <!--/ Transactions -->
              </div>
            </div>
            <!-- / Content -->

           <?php
           include('footer.php');
           ?>