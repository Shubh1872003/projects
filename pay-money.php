<?php
include ("configure.php");
session_start();

// Check if the user is logged in
if (!isset($_SESSION['mobile_number'])) {
    // Redirect to the login page if the user is not logged in
    echo '<script>window.location.href="login.php";</script>';
    exit;
}

// Fetch user's balance from the database
$user_mobile = $_SESSION['mobile_number'];
$query = "SELECT balance FROM users WHERE mobile_number = '$user_mobile'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    $user_balance = $row['balance'];
} else {
    // Handle the case where the user is not found
    echo "User not found. Please log in again.";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Money</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Replace with your CSS file -->
    <!-- Include any other stylesheets or libraries here -->
    <style>
        .login-form form .inputBox span,
        .register-form form .inputBox span {
            color: #666;
            margin-left: 1rem;
            font-size: 3rem;
        }

        .icons a:hover {
            color: #00baf2 !important;
        }

        .table-container {
            width: 80%;
            margin: 0 auto;
            margin-bottom: 7rem;
            margin-top: 5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ccc;
            font-size: 1.5rem;
        }

        th {
            color: #666;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #ccc;
            text-align: left;

        }

        th {
            background-color: #00baf2;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .negative-amount {
            color: crimson;
        }

        .positive-amount {
            color: green;
        }

        .download-image {
            height: 50px;
            width: auto;
        }

        .login-form form input[type=submit]:hover,
        .register-form form input[type=submit]:hover {
            background: #333 !important;
        }

        @media (max-width: 450px) {
            html {
                font-size: 50%;
            }

            .home .slide .content h3 {
                font-size: 4rem;
            }

            .shopping-cart .box-container .box {
                flex-flow: column;
            }

            .table-container {
                width: 20%;
                margin-left: inherit;
                display: contents
            }

            table {
                width: 100%;
                font-size: 0.9rem;
            }
        }
        .btn:hover{
            color:white !important;
        }
        .error{
            color: red;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>

    <?php include 'functions/header.php'; ?>

    <section class="heading" style="background-color:#00baf2;">
        <h1>Pay Money</h1>
        <p><a href="home.html">Home</a> >> Pay Money</p>
    </section>

    <section class="about">
        <?php
        include 'configure.php';
        //session_start();
        
        $user_mobile = $_SESSION['mobile_number'];

        // Fetch user's balance and username from the database
        $query = "SELECT username, balance FROM users WHERE mobile_number = '$user_mobile'";
        $result = mysqli_query($conn, $query);

        if ($row = mysqli_fetch_assoc($result)) {
            $user_balance = $row['balance'];
            $username = $row['username'];
        } else {
            // Handle the case where the user is not found
            echo "User not found. Please log in again.";
            exit();
        }

        // Fetch user's approved transaction history
        $transaction_history_query = "SELECT * FROM transactions WHERE (sender_mobile_number = '$user_mobile' OR receiver_mobile_number = '$user_mobile') AND status = 'approved'";
        $transaction_history_result = mysqli_query($conn, $transaction_history_query);
        ?>

        <h1 class="title">Hello,
            <?php echo $username; ?>
        </h1>
        <h1 class="title">Your wallet balance is: <span>&#8377;
                <?php echo $user_balance; ?>
            </span>
        </h1>
        <section class="register-form">
            <form class="register-form" action="process_payment.php" method="post" onsubmit="return validateForm()">
                <h3>Money Payment</h3>
                <span id="mobile-error" class="error"></span>
                <div class="inputBox">
                    <span class="fas fa-mobile"></span>
                    <input type="text" id="receiver_mobile" name="receiver_mobile" placeholder="Receiver's mobile number" required>
                    
                </div>
                <span id="amount-error" class="error"></span>
                <div class="inputBox">
                    <span class="fas fa-inr"></span>
                    <input type="number" min="1" id="amount" name="amount" placeholder="Amount" required>
                    
                </div>
                <input class="btn" type="submit" value="Transfer" name="transfer">
            </form>
        </section>
    </section>
    <?php
    // Check if the user is logged in
    
    // Get user's mobile number from session
    /*$user_mobile = $_SESSION['user_mobile'];

    // Fetch user's balance from the database
    $query = "SELECT balance FROM users WHERE mobile_number = '$user_mobile'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $user_balance = $row['balance'];
    } else {
        // Handle the case where the user is not found
        echo "User not found. Please log in again.";
        exit();
    }

    // Fetch user's approved transaction history
    $transaction_history_query = "SELECT * FROM transactions WHERE (sender_mobile_number = '$user_mobile' OR receiver_mobile_number = '$user_mobile') AND status = 'approved'";
    $transaction_history_result = mysqli_query($conn, $transaction_history_query);*/
    ?>

    <!-- about section ends -->
    <h1 class="title">Your Transaction history</h1>
    <div class="table-container">
        <table border="1">
            <tr>
                <th>Transaction ID</th>
                <th>Sender Mobile Number</th>
                <th>Receiver Mobile Number</th>
                <th>Amount</th>
                <th>Date and Time</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($transaction_history_result)) { ?>
                <tr>
                    <td>
                        <?php echo $row['transaction_id']; ?>
                    </td>
                    <td>
                        <?php echo $row['sender_mobile_number']; ?>
                    </td>
                    <td>
                        <?php echo $row['receiver_mobile_number']; ?>
                    </td>
                    <td
                        class="<?php echo ($row['sender_mobile_number'] == $user_mobile) ? 'negative-amount' : 'positive-amount'; ?>">

                        <?php echo ($row['sender_mobile_number'] == $user_mobile) ? '-' : '+'; ?><span>&#8377</span>
                        <?php echo $row['amount']; ?>
                    </td>
                    <td>
                        <?php echo $row['transaction_date']; ?>
                    </td>
                </tr>
            <?php } ?>
        </table>

    </div>

    <script>
        // Function to validate mobile number format (10 digits)
        function validateMobile() {
            var mobileInput = document.getElementById("receiver_mobile");
            var mobilePattern = /^\d{10}$/;
            if (!mobilePattern.test(mobileInput.value)) {
                document.getElementById("mobile-error").innerHTML = "Please enter a valid 10-digit mobile number";
                return false;
            } else {
                document.getElementById("mobile-error").innerHTML = "";
                return true;
            }
        }

        // Function to validate amount (positive number)
        function validateAmount() {
            var amountInput = document.getElementById("amount");
            if (isNaN(amountInput.value) || parseFloat(amountInput.value) <= 0) {
                document.getElementById("amount-error").innerHTML = "Please enter a valid positive amount";
                return false;
            } else {
                document.getElementById("amount-error").innerHTML = "";
                return true;
            }
        }

        // Function to validate the form
        function validateForm() {
            return validateMobile() && validateAmount();
        }

        // Attach event listeners to validate form fields as the user types
        document.getElementById("receiver_mobile").addEventListener("input", validateMobile);
        document.getElementById("amount").addEventListener("input", validateAmount);
    </script>


    <?php include 'functions/footer.php'; ?>

</body>

</html>