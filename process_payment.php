<?php
include("configure.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['mobile_number'])) {
    // Redirect to the login page if the user is not logged in
    echo '<script>window.location.href="login.php";</script>';
    exit;
}

// Handle form submission for transfer
if (isset($_POST['transfer'])) {
    // Get sender's mobile number from session
    $sender_mobile = $_SESSION['mobile_number'];

    // Get receiver's mobile number and amount from the form
    $receiver_mobile = mysqli_real_escape_string($conn, $_POST['receiver_mobile']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);

    // Validate input
    if (!is_numeric($amount) || $amount <= 0) {
        echo '<script>alert("Please enter a valid amount")</script>';
        echo '<script>window.location.href = "pay-money.php";</script>';
        exit();
    }

    // Check if the receiver exists
    $query = "SELECT * FROM users WHERE mobile_number = '$receiver_mobile'";
    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo '<script>alert("Receiver not found. Please enter a valid mobile number")</script>';
        echo '<script>window.location.href = "pay-money.php";</script>';
        exit();
    }

    // Check if the sender and receiver are the same
    if ($sender_mobile === $receiver_mobile) {
        echo '<script>alert("You cannot transfer money to yourself")</script>';
        echo '<script>window.location.href = "pay-money.php";</script>';
        exit();
    }

    // Check if the sender has sufficient balance
    $check_balance_query = "SELECT balance FROM users WHERE mobile_number = '$sender_mobile'";
    $balance_result = mysqli_query($conn, $check_balance_query);

    if ($balance_row = mysqli_fetch_assoc($balance_result)) {
        $current_balance = $balance_row['balance'];

        if ($amount > $current_balance) {
            echo '<script>alert("Insufficient balance. Transaction failed.")</script>';
            echo '<script>window.location.href = "pay-money.php";</script>';
            exit();
        }
    } else {
        echo "Sender not found. Please log in again.";
        exit();
    }

    // Perform the transaction with 'pending' status
    $insert_transaction_query = "INSERT INTO transactions (sender_mobile_number, receiver_mobile_number, amount, status) VALUES ('$sender_mobile', '$receiver_mobile', '$amount', 'pending')";
    mysqli_query($conn, $insert_transaction_query);

    // Display a message indicating that the transaction is pending approval
    echo '<script>alert("Transaction pending approval. Amount: $' . $amount . '")</script>';

    // Redirect back to the pay-money page
    echo '<script>window.location.href = "pay-money.php";</script>';
    exit();
}

// Check if the admin has updated the approval status to "rejected"
if (isset($_POST['reject_status'])) {
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $update_query = "UPDATE transactions SET status = 'rejected' WHERE transaction_id = '$transaction_id'";
    if (mysqli_query($conn, $update_query)) {
        // Display an alert if the approval status is updated to "rejected"
        echo '<script>alert("Transaction rejected by admin")</script>';
        // Redirect back to the pay-money page
        echo '<script>window.location.href = "pay-money.php";</script>';
        exit();
    } else {
        echo '<script>alert("Error updating transaction status")</script>';
        echo '<script>window.location.href = "pay-money.php";</script>';
        exit();
    }
}

// Redirect back to the pay-money page if the form data is not submitted
echo '<script>window.location.href = "pay-money.php";</script>';
exit();
?>
