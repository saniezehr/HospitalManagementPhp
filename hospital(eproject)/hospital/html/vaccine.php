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
        background-color:#a6c4e1d3;

    }
    .table-responsive{
        
        width:70%;
        /* height:1000px; */
        margin-top:20px;
        margin-left:200px;
    }

    
    
</style>

 <div class="card">

                <h5 class="card-header text-center">VACCINES DEATAILS</h5>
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

              <?php
              include('footer.php');
              ?>