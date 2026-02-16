<?php
include('query.php');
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
 <!-- Bootstrap Table with Header - Dark -->
 <div class="card">
                <div class="row mt-5 ms-3 me-3">
              <div class="container p-5 vh-100">

              <div class="row justify-content-center">
                <div class="col-md-10">
<h4 class="text-center">PATIENT DETAILS</h4>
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
              </div>

              <?php
              include('footer.php');
              ?>