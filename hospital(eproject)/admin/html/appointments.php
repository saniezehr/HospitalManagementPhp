<?php
include('query.php');
// include('../../patient/html/query.php');
include('header.php');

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

<?php



?>

                 <form action="" method="post">
                <div class="row mt-5 ms-3 me-3">
              <div class="container p-5 vh-100">

              <div class="row justify-content-center">
                <div class="col-md-10">
              
                  <table class="table">
                    <thead class="table-dark" >
                      <tr>
                      <th class="text-white" style=" background:#0C4C8A;">Id</th>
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
                            $query = $pdo -> query("select * from appointment ");
                            $allAppointments = $query -> fetchAll(PDO::FETCH_ASSOC);
                            foreach($allAppointments as $appointment){
                                ?>
                            <tr>
                            <td><?php echo $appointment['id']?></td>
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
                </div>
                </div>

                 </form>

              <?php
              include('footer.php');
              ?>