<?php
// include("../../query.php");
include('query.php');
include('header.php')

?>

<style>
    .banner
    {
        width:70%;
       height:80px; 
        margin-top:20px;
        margin-left:150px;

    }
    .table-responsive{
        
        width:70%;
        /* height:1000px; */
        margin-top:20px;
        margin-left:150px;
    }
    
    
</style>
<div class="col-md banner">
                 


 <!-- Bootstrap Table with Header - Dark -->
 <div class="card">
  <form action="" method="post">
                <!-- <h5 class="card-header">Dark Table head</h5> -->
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

              <?php
              include('footer.php');
              ?>