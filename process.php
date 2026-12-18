<?php 

include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $fullname = trim($_POST["fullname"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $service = $_POST["service"];
    $appointment_date = $_POST["appointment_date"]; 

    $prices = array(
        "Waxing" => 5000,
        "Dreadlocks" => 8000,
        "Braiding" => 5000,
        "Nails" => 1000,
        "Haircut" => 750
    ); 

    if (
        $fullname == "" ||
        $phone == "" ||
        $email == "" ||
        $appointment_date == "" ||
        !isset($prices[$service]) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        die("Please provide valid booking details.");
    } 

    $service_price = $prices[$service]; 

    $sql = "INSERT INTO appointments
    (fullname, phone, email, service, service_price, appointment_date)
    VALUES (?, ?, ?, ?, ?, ?)"; 

    $stmt = mysqli_prepare($conn, $sql); 

    mysqli_stmt_bind_param(
        $stmt,
        "ssssds",
        $fullname,
        $phone,
        $email,
        $service,
        $service_price,
        $appointment_date
    ); 

    if (mysqli_stmt_execute($stmt)) { 

        echo "<h2>Appointment Booked Successfully!</h2>";
        echo "<p>Thank you, " . htmlspecialchars($fullname) . ".</p>";
        echo "<p>Service: " . htmlspecialchars($service) . "</p>";
        echo "<p>Price: KSh " . number_format($service_price) . "</p>";
        echo "<p>Appointment Date: " . htmlspecialchars($appointment_date) . "</p>"; 

    } else { 

        echo "Booking failed. Please try again."; 

    } 

    mysqli_stmt_close($stmt);
    mysqli_close($conn); 

} 

?>
