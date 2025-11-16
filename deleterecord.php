<?php
    $title = "delete records";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>

    <h1>Testing!!</h1>

<?php
    $id = $_POST['client_id'];

    $sql = "DELETE FROM client_info WHERE client_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            echo "Record was deleted.";
        }
    } 
    else {
        echo "ERROR during execution: " . mysqli_error($conn);
    }

    echo '<br><a href="viewrecords.php" class="btn btn-primary">View Records</a></br>';
    echo '<br><a href="index.php" class="btn btn-primary">Home</a></br>';
?>

<?php
require_once './includes/footer.php';
?>