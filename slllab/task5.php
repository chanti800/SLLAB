
<!DOCTYPE html>
<html>
<head>
    <title>Item Billing System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: lightgray;
        }

        input[type="text"] {
            width: 400px;
            padding: 8px;
            margin: 8px;
        }

        input[type="submit"] {
            padding: 10px 25px;
            margin: 10px;
        }
    </style>
</head>

<body>

    <h2>Item Billing System</h2>

    <form method="post" action="">

        <label>Item Codes:</label><br>
        <input type="text" name="code"
               placeholder="101,102,103,104,105" required>
        <br>

        <label>Item Names:</label><br>
        <input type="text" name="name"
               placeholder="Pen,Book,Pencil,File,Notebook" required>
        <br>

        <label>Units Sold:</label><br>
        <input type="text" name="units"
               placeholder="10,5,20,8,12" required>
        <br>

        <label>Rates:</label><br>
        <input type="text" name="rate"
               placeholder="10,50,5,30,40" required>
        <br>

        <input type="submit" name="submit"
               value="Generate Bill">

    </form>

    <?php

    if (isset($_POST['submit'])) {

        // Read values entered in the text boxes
        $code = $_POST['code'];
        $name = $_POST['name'];
        $units = $_POST['units'];
        $rate = $_POST['rate'];

        // Split comma-separated values into arrays
        $codes = explode(",", $code);
        $names = explode(",", $name);
        $unitssold = explode(",", $units);
        $rates = explode(",", $rate);

        echo "<h2>Bill Details</h2>";
        echo "<table>";

        echo "<tr>";
        echo "<th>Item Code</th>";
        echo "<th>Item Name</th>";
        echo "<th>Units Sold</th>";
        echo "<th>Rate</th>";
        echo "<th>Amount</th>";
        echo "</tr>";

        $grandTotal = 0;

        for ($i = 0; $i < 5; $i++) {

            $amount = $unitssold[$i] * $rates[$i];

            $grandTotal = $grandTotal + $amount;

            echo "<tr>";
            echo "<td>" . $codes[$i] . "</td>";
            echo "<td>" . $names[$i] . "</td>";
            echo "<td>" . $unitssold[$i] . "</td>";
            echo "<td>" . $rates[$i] . "</td>";
            echo "<td>" . $amount . "</td>";
            echo "</tr>";
        }

        echo "<tr>";
        echo "<th colspan='4'>Grand Total</th>";
        echo "<th>" . $grandTotal . "</th>";
        echo "</tr>";

        echo "</table>";
    }

    ?>

</body>
</html>
