<?php
include('query.php'); // Include your database connection
include('header.php');

// Get the patient ID from the URL
if (isset($_GET['p_id'])) {
    $p_id = $_GET['p_id'];

    // Fetch the patient's details along with the vaccine name
    $query = $pdo->prepare("
        SELECT appointment.*, vaccine.name 
        FROM appointment 
        JOIN vaccine ON appointment.v_id = vaccine.id 
        WHERE appointment.p_id = :pid
    ");
    $query->bindParam(":pid", $p_id);
    $query->execute();
    $patient = $query->fetch(PDO::FETCH_ASSOC);

    if ($patient) {
        $p_name = $patient['p_name'];
        $p_age = $patient['p_age'];
        $p_dis = $patient['p_dis'];
        $p_date = $patient['date'];
        $p_time = $patient['time'];
        $vaccine_name = $patient['name'];  // Get the vaccine name
    } else {
        echo "Patient not found!";
    }
}

if (isset($_POST['pReport'])) {
    $result = $_POST['results'];
    $p_id = $_POST['pId'];

    // Insert the report into the database
    $insertReport = $pdo->prepare("INSERT INTO reports(p_id, result) VALUES (:p_id, :result)");
    $insertReport->bindParam(":p_id", $p_id);
    $insertReport->bindParam(":result", $result);
    
    if ($insertReport->execute()) {
        // Show an alert without redirecting
        echo "<script>
                alert('Report has been sent successfully!');location.assign('index.php')              </script>";
    } else {
        echo "<script>
                alert('Error saving report.');
              </script>";
    }
}
?>


<div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="report-form">
          <div class="form-header">
            <h2>Immunity Corona Reports</h2>
          </div>
          
          <form method="post">
            <!-- Patient Details -->
            <div class="mb-3">
              <label for="patientID" class="form-label">Patient ID</label>
              <input type="text" class="form-control" name="pId" id="patientID" value="<?php echo $p_id; ?>" readonly>
            </div>

            <div class="mb-3">
              <label for="patientName" class="form-label">Patient Name</label>
              <input type="text" class="form-control" name="pName" value="<?php echo $p_name; ?>" id="patientName" readonly>
            </div>

            <div class="mb-3">
              <label for="patientAge" class="form-label">Patient Age</label>
              <input type="number" class="form-control" name="pAge" value="<?php echo $p_age; ?>" id="patientAge" readonly>
            </div>

            <div class="mb-3">
              <label for="patientDisease" class="form-label">Patient Disease</label>
              <input type="text" class="form-control" name="pDisease" value="<?php echo $p_dis; ?>" id="patientDisease" readonly>
            </div>

            <div class="mb-3">
              <label for="appointmentDate" class="form-label">Date</label>
              <input type="text" class="form-control" name="appointmentDate" value="<?php echo $p_date; ?>" id="appointmentDate" readonly>
            </div>

            <div class="mb-3">
              <label for="appointmentTime" class="form-label">Time</label>
              <input type="text" class="form-control" name="appointmentTime" value="<?php echo $p_time; ?>" id="appointmentTime" readonly>
            </div>

            <div class="mb-3">
              <label for="vaccineName" class="form-label">Vaccine</label>
              <input type="text" class="form-control" name="vaccineName" value="<?php echo $vaccine_name; ?>" id="vaccineName" readonly>
            </div>

            <div class="mb-3">
              <label for="hospitalName" class="form-label">Hospital</label>
              <input type="text" class="form-control" name="hospitalName" value="<?php echo $_SESSION['hospitalName']; ?>" id="hospitalName" readonly>
            </div>

            <div class="mb-3">
              <label for="results">Result</label>
              <select id="results" name="results" class="form-control">
                <option value="positive">Positive</option>
                <option value="negative">Negative</option>
              </select>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
              <button type="submit" class="btn btn-info btn-lg" name="pReport">Submit Report</button>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
