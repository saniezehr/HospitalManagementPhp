<?php
include('query.php');
include('header.php');
?>

<?php

if(isset($_GET['id'])){

    $vId = $_GET['id'];
    $query= $pdo-> prepare("select * from vaccine where id = :vacid");
    $query -> bindParam("vacid" , $vId);
    $query -> execute();
    $vaccine = $query -> fetch(PDO :: FETCH_ASSOC);
    


}?>


<!-- Contact 4 - Bootstrap Brain Component -->
<section class="bg-light py-3 py-md-5">
  <div class="container">
    <div class="row justify-content-md-center">
      <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
        <h2 class="display-5 mb-4 mb-md-5 text-center">UPDATE VACCINE DETAILS</h2>
        <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
      </div>
    </div>
  </div>

  <div class="container">
    <div class="row gy-3 gy-md-4 gy-lg-0 align-items-xl-center">
      
      <div class="col-12 col-lg-12">
        <div class="row justify-content-xl-center">
          <div class="col-12 col-xl-11">
            <div class="bg-white border rounded shadow-sm overflow-hidden">

              <form action="" method="post">
              <input type="hidden" name="id" value="<?php echo $vId; ?>">

                <div class="row gy-4 gy-xl-5 p-4 p-xl-5">
                 
                  <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                          <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
                        </svg>
                      </span>
                      <input type="text" class="form-control"  name="name" value="<?php echo $vaccine['name']?>" >
                      <small class="text-danger">
<?php
echo $vNameErr;
?>

                    </small>
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Quantity<span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                      </span>
                      <input type="number" class="form-control"  name="qty" value="<?php echo $vaccine['qty']?>" >
                      <small class="text-danger">
<?php
echo $vQtyErr;
?>

                    </small>
                    </div>
                  </div>
                 

                 
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-primary btn-lg" type="submit" name="updatevac">UPDATE</button>
                    </div>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
include('footer.php');

?>