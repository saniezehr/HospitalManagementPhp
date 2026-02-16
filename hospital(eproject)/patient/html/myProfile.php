<?php
// include('query.php');
include('header.php');
?>
    <!-- Content wrapper -->
    <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">MY PROFILE </span></h4>

              <div class="row">
                <div class="col-md-12">
                  <ul class="nav nav-pills flex-column flex-md-row mb-3">
                    <li class="nav-item">
                      <a class="nav-link active" href="myProfile.php"><i class="bx bx-user me-1"></i> Profile</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="myprofilereport.php"
                        ><i class="bx bx-bell me-1"></i> Reports</a
                      >
                    </li>
                  </ul>
                  <div class="card mb-4">
                    <h5 class="card-header">Profile Details</h5>
                    <!-- Account -->
                    <div class="card-body">
                      <div class="d-flex align-items-start align-items-sm-center gap-4">
                        <img
                          src="../assets/img/avatars/1.png"
                          alt="user-avatar"
                          class="d-block rounded"
                          height="100"
                          width="100"
                          id="uploadedAvatar"
                        />
                        <h3 class="me-4"><?php echo $_SESSION ['patientName'] ?></h3>
                    <p>Health Status: <span class="status">Recovered</span></p> 
                    <a href="bookAppointment.php"><button class="ms-5 me-5 btn btn-primary">Book an Appointment</button></a>
                      </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" onsubmit="return false">
                        <div class="row">
                          <div class="mb-3 col-md-6">
                            <label for="firstName" class="form-label">Name</label>
                            <input
                              class="form-control"
                              type="text"
                              id="firstName"
                              name="firstName"
                              value="<?php echo $_SESSION ['patientName'] ?>"
                              autofocus
                              readonly
                            />
                          </div>
                          <?php
                          $pid = $_SESSION['patientId'];
                          $query = $pdo -> prepare("select * from patient where id =:pid");
                          $query -> bindParam("pid" , $pid);
                          $query -> execute();
                          $patient = $query -> fetchAll(PDO :: FETCH_ASSOC);
                          foreach($patient as $info){
                          
                          ?>
                          <div class="mb-3 col-md-6">
                            <label for="lastName" class="form-label">Password</label>
                            <input class="form-control" type="text" name="lastName" id="lastName" value="<?php echo $info['password'] ?>" readonly />
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                              class="form-control"
                              type="text"
                              id="email"
                              name="email"
                              value=" <?php echo $_SESSION['patientEmail'] ?>"
                              placeholder=" <?php echo $_SESSION['patientEmail'] ?>"
                              readonly
                            />
                            
                          </div>
                          
                          <div class="mb-3 col-md-6">
                         
                            <label class="form-label" for="phoneNumber">Phone Number</label>
                            <div class="input-group input-group-merge">
                              <input
                                type="text"
                                id="phoneNumber"
                                name="phoneNumber"
                                class="form-control"
                                value="<?php echo $info['phoneNumber']  ?>"
                                readonly
                              />
                            </div>
                          </div>
                        
                          <?php
                          }
                    ?>
                        </div>
                        <!-- <div class="mt-2">
                          <button type="submit" class="btn btn-primary me-2">Save changes</button>
                          <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                        </div> -->
                       
                      </form>
                    </div>
                    
                    <!-- /Account -->
                  </div>

                </div>
              </div>
            </div>
            <!-- / Content -->

</body>
</html>

<?php
include('footer.php');
?>