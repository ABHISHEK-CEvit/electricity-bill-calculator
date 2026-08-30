<?php

$bill = null;
$units = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $units = $_POST["units"];

    if ($units < 0) {

        $error = "Please enter a valid number of units.";

    } else {

        if ($units <= 50) {

            $bill = $units * 3.50;

        } elseif ($units <= 150) {

            $bill = (50 * 3.50)
                  + (($units - 50) * 4.00);

        } elseif ($units <= 250) {

            $bill = (50 * 3.50)
                  + (100 * 4.00)
                  + (($units - 150) * 5.20);

        } else {

            $bill = (50 * 3.50)
                  + (100 * 4.00)
                  + (100 * 5.20)
                  + (($units - 250) * 6.50);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Electricity Bill Calculator</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        Electricity Bill Calculator
                    </h2>

                    <form method="POST">

                        <div class="mb-3">

                            <label for="units" class="form-label">
                                Units Consumed
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="units"
                                name="units"
                                min="0"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >
                            Calculate Bill
                        </button>

                    </form>


                    <?php if ($error != ""): ?>

                        <div class="alert alert-danger mt-4">
                            <?php echo $error; ?>
                        </div>

                    <?php endif; ?>


                    <?php if ($bill !== null): ?>

                        <div class="alert alert-success mt-4 text-center">

                            <h4>Electricity Bill</h4>

                            <h2>
                                ₹<?php echo number_format($bill, 2); ?>
                            </h2>

                            <p class="mb-0">
                                Units Consumed:
                                <?php echo $units; ?>
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>