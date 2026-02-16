<?php
include('header.php');
?>
            <div class="row mt-5 ms-3 me-3">
              <div class="container p-5 vh-100">

              <div class="row justify-content-center">
                <div class="col-md-10">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Vaccine Name</th>
                                    <th>Hospital Name</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                           

<?php 
$query = $pdo->prepare("SELECT appointment.date , appointment.status ,appointment.time , vaccine.name as vName , hospital.name as hName
FROM appointment 
INNER JOIN 
vaccine 
ON appointment.v_id = vaccine.id
INNER JOIN 
hospital ON
appointment.h_id = hospital.id
WHERE appointment.p_id = :pId");
$query->bindParam('pId',   $_SESSION['patientId'] );
$query->execute();
$allappointment = $query->fetchAll(PDO::FETCH_ASSOC);
foreach ($allappointment as $appointment){
?>
    <tr>
  
    <td><?php echo $appointment['vName'];?></td>
    <td><?php echo $appointment['hName'];?></td>
    <td><?php echo $appointment["date"]?></td>
    <td><?php echo $appointment["time"]?></td>
    <td><?php echo $appointment["status"]?></td>
    </tr>
<?php 
}
?>
                            </tbody>
                        </table>
                </div>
              </div>

              </div>
               
            </div>
<?php
include('footer.php');
?>