<?php
include('../../patient/html/query.php');
include('header.php');

// Assuming that the hospital ID is stored in the session
$h_id = $_SESSION['hospitalId'];
?>

<style>
    .banner {
        width:70%;
        height:80px; 
        margin-top:20px;
        margin-left:150px;
    }
    .table-responsive {
        width:70%;
        margin-top:20px;
        margin-left:150px;
    }
</style>

<div class="col-md banner">
    <!-- Bootstrap Table with Header - Dark -->
    <div class="card">
        <!-- <div class="table-responsive text-nowrap"> -->
            <table class="table">
                <thead class="table-dark">
                    <tr>
                        <th class="text-white" style="background:#0C4C8A;">Patient Id</th>
                        <th class="text-white" style="background:#0C4C8A;">Patient Name</th>
                        <th class="text-white" style="background:#0C4C8A;">Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Join reports with appointments to filter by hospital
                    $query = $pdo->prepare("
                        SELECT reports.p_id, reports.result, appointment.p_name
                        FROM reports
                        INNER JOIN appointment ON reports.p_id = appointment.p_id
                        WHERE appointment.h_id = :h_id
                    ");
                    $query->bindParam(':h_id', $h_id);
                    $query->execute();
                    $allReports = $query->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($allReports as $report) {
                    ?>
                    <tr>
                        <td><?php echo $report['p_id']; ?></td>
                        <td><?php echo $report['p_name']; ?></td>
                        <td><?php echo $report['result']; ?></td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        <!-- </div> -->
    </div>
</div>

<?php
include('footer.php');
?>
