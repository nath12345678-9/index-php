<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0" align="center";>Employee Payslip</h4>
        </div>
        <div class="card-body">

        <?php
        if ($_SERVER['REQUEST_METHOD'] == "POST")
            {
                $fullname = $_POST["fullname"];
                $days_of_work = $_POST["days_of_work"];
                $daily_rate = $_POST["daily_rate"];
                $cash_advance = $_POST["cash_advance"];
                $net_pay = ($daily_rate * $days_of_work) - $cash_advance;
                $grossPay = $days_of_work * $daily_rate;
                $tax = $grossPay * 0.02;
                $SSS = $grossPay * 0.015;
                $pagibig = 50;
                $total_deduction = $tax + $SSS + $pagibig + $cash_advance;
                $netPay = $grossPay - $total_deduction;
            }
        else {
            echo "<div class='alert alert-danger'>No Data Received.</div>";
            exit;
        }
        ?>
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name: <?=$fullname; ?></strong></li>
                <li class="list-group-item"><strong>Total Days of Work: <?=$days_of_work; ?></strong></li>
                <li class="list-group-item"><strong>Daily Rate: <?=$daily_rate; ?></strong></li>
                <hr>
                <li class="list-group-item"><strong>Gross Pay:</strong> <?=$grossPay;?> </li>
                <li class="list-group-item"><strong>Tax (2%):</strong> <?=$tax;?> </li>
                <li class="list-group-item"><strong>SSS (1.5%):</strong> <?=$SSS;?> </li>
                <li class="list-group-item"><strong>Pag-IBIG:</strong> <?=$pagibig;?> </li>
                <li class="list-group-item"><strong>Cash Advance: <?=$cash_advance; ?></strong></li>
                <hr>
                <li class="list-group-item"><strong>Total Deductions:</strong> <?=$total_deduction;?> </li>
                <li class="list-group-item"><strong>Net Pay:</strong> <?=$netPay;?> </li>
            </ul>

            echo "<p><strong> fullname </strong>$fullname</p>";
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
</body>
</html>