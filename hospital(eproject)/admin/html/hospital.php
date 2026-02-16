<?php
include('query.php');
include('header.php');

?>

<style>
    .table-responsive{
        
        width:70%;
        /* height:1000px; */
        margin-top:20px;
        margin-left:200px;
    }

    
    
</style>

 <div class="card">
                <h5 class="card-header text-center">HOSPITALS INFORMATION</h5>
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

              <?php
              include('footer.php');
              ?>