<?php
session_start();
include 'db.php';

function ar_print($array) {
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_input = $_POST['name'];

    $sql = "SELECT name, email FROM candidate WHERE name LIKE ?";
    $stmt = mysqli_prepare($con, $sql);

    $like = "%" . $user_input . "%"; // allow partial search
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    echo "<table border='1'>";
    echo "<tr><th>Name</th><th>Email</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    mysqli_stmt_close($stmt);
}
?>
