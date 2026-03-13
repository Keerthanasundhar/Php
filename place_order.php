<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $street_address = $_POST['street_address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $payment_method = $_POST['payment_method'];
    $order_details = $_POST['order_details'];
    $total_amount = $_POST['total_amount'];

    $conn = new mysqli("localhost", "root", "", "fish");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO orders (name, email, street_address, city, state, zip, payment_method, order_details, total_amount)
            VALUES ('$name', '$email', '$street_address', '$city', '$state', '$zip', '$payment_method', '$order_details', '$total_amount')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Order Placed Successfully!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
