<?php
include('header.php');
?>
            <div class="row mt-5 ms-3 me-3">
                <!-- Basic Layout -->
                <div class="col-xxl">
                  <div class="card mb-4 vh-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="mb-0">Book Your Appointment</h5>
                      <!-- <small class="text-muted float-end">Default label</small> -->
                    </div>
                    <div class="card-body">
                      <form method="post">
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label"  for="basic-default-name">Name</label>
                          <div class="col-sm-10">
                            <input name="p_Name" type="text"  value="<?php echo $_SESSION['patientName']?>" readonly class="form-control" id="basic-default-name"/>
                            <small id="helpId" class="text-danger"><?php echo $pNameErr ?></small>
                          </div>  
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">Age</label>
                          <div class="col-sm-10">
                            <input name="p_Age" type="number" class="form-control" id="basic-default-company"/>
                            <small id="helpId" class="text-danger"><?php echo $pAgeErr ?></small>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-company">Disease</label>
                          <div class="col-sm-10">
                            <input name="p_Dis" type="text" class="form-control" id="basic-default-company"/>
                            <small id="helpId" class="text-danger"><?php echo $pDisErr ?></small>
                          </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="html5-time-input" class="col-md-2 col-form-label">Time</label>
                            <div class="col-md-10">
                                <input name="p_Time" class="form-control" type="time" value="12:00:00" id="html5-time-input" />
                                <small id="helpId" class="text-danger"><?php echo $pTimeErr ?></small>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="html5-date-input" class="col-md-2 col-form-label">Date</label>
                            <div class="col-md-10">
                                <input name="p_Date" class="form-control" type="date" value="2028-10-5" id="html5-date-input" />
                                <small id="helpId" class="text-danger"><?php echo $pDateErr ?></small>
                            </div>
                        </div>
                        <div class="mb-3">
                          <label for="defaultSelect" class="form-label">Hospital</label>
                          <select name="hId" id="defaultSelect" class="form-select">
                            <option value="">Select Hospital</option>
                            <?php
                            $query = $pdo->query("select * from hospital");
                            $allhospitals = $query->fetchAll(PDO::FETCH_ASSOC);
                                  foreach($allhospitals as $hospitals){
                                      ?>
                                      <option value="<?php echo $hospitals['id']?>" ><?php echo $hospitals['name']?></option>
                                      <?php
                                  }
                            ?>
                          </select>
                      </div>
                      </h1>
                      <div class="mb-3">
                        <label for="defaultSelect" class="form-label">Vaccine</label>
                        <select name="vId" id="defaultSelect" class="form-select">
                          <option value="">Select Vaccine</option>
                          <?php
                          $query = $pdo->query("select * from vaccine");
                          $allvaccine = $query->fetchAll(PDO::FETCH_ASSOC);
                                foreach($allvaccine as $vaccine){
                                    ?>
                                    <option value="<?php echo $vaccine['id']?>" ><?php echo $vaccine['name']?></option>
                                    <?php
                                }
                          ?>
                        </select>
                      </div>
                        <div class="row ">
                          <div class="col-sm-10">
                            <button name="pBook" type="submit" class="btn btn-primary">Book</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
            </div>
<?php
include('footer.php');
?>