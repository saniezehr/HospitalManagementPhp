<?php

include('header.php');

// Get the patient ID from the URL
if (isset($_GET['p_id'])) {
    $p_id = $_GET['p_id'];

    // Fetch patient details (and report) from the database
    $query = $pdo->prepare("
        SELECT a.p_name, a.p_age, a.p_dis, a.date, a.time, v.name AS vaccine_name, r.result 
        FROM appointment a
        LEFT JOIN vaccine v ON a.v_id = v.id
        LEFT JOIN reports r ON a.p_id = r.p_id
        WHERE a.p_id = :pid
    ");
    $query->bindParam(":pid", $p_id);
    
    // Execute the query
    $query->execute();
    $patient = $query->fetchAll(PDO::FETCH_ASSOC);

    // Check if any patient data is returned
    if (empty($patient)) {
        echo "No patient found with the provided ID.";
        exit; // Stop execution if no data is returned
    }

    // Display the patient report
    ?>
    <style>
        body {
            background-color: #f4f7fa;
        }
        .report-container {
            margin-top: 30px;
            padding: 20px;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #343a40;
        }
        .report-item {
            margin: 15px 0;
            padding: 15px;
            border-radius: 6px;
            background-color: #b9baf6;
            color: black;
        }
        .result {
            font-weight: bold;
            font-size: 1.2rem;
            color: #4c4fff;
        }
        .heading {
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
    </style>
    <div class="container">
        <div class="report-container">
            <h2 class='heading text-center'>Patient Report</h2>
            <?php
            // Loop through the patient data and display
            foreach ($patient as $allpatient) {
                echo "<div class='report-item'><strong>Name:</strong> " . $allpatient['p_name'] . "</div>";
                echo "<div class='report-item'><strong>Age:</strong> " . $allpatient['p_age'] . "</div>";
                echo "<div class='report-item'><strong>Disease:</strong> " . $allpatient['p_dis'] . "</div>";
                echo "<div class='report-item'><strong>Date:</strong> " . $allpatient['date'] . "</div>";
                echo "<div class='report-item'><strong>Time:</strong> " . $allpatient['time'] . "</div>";
                echo "<div class='report-item'><strong>Vaccine:</strong> " . $allpatient['vaccine_name'] . "</div>";
                echo "<div class='report-item result'><strong>Test Result:</strong> " . ($allpatient['result'] ? $allpatient['result'] : 'Not Available') . "</div>";
            }
            ?>
        </div>
    </div>
    <?php
}
include('footer.php');
?>
