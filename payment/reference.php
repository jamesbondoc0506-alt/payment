<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tuition Fee Calculator</title>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:30px;
}

.container{
    width:800px;
    margin:auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    color:#1565c0;
}

label{
    font-weight:bold;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#1565c0;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#0d47a1;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid #ccc;
}

th{
    background:#1565c0;
    color:white;
    padding:10px;
}

td{
    padding:10px;
}
</style>

</head>
<body>

<div class="container">

<h2>Tuition Fee Calculator</h2>

<form method="POST">

    <label>Student Name</label>
    <input type="text" name="name" required>

    <label>Total Tuition Fee</label>
    <input type="number" name="tuition" required>

    <label>Discount</label>
    <select name="discount" required>
        <option value="">-- Select Discount --</option>
        <option value="10">10%</option>
        <option value="20">20%</option>
        <option value="50">50%</option>
        <option value="100">100%</option>
    </select>

    <?php
    if (isset($_POST['compute']) && isset($_POST['name'])) {

        $name = $_POST['name'];
        $basic = $_POST['basic'];
        $hours = $_POST['hours'];
        $rate = $_POST['rate'];

        // Computation
        $overtimepay = $hours * $rate;
        $grosspay = $basic + $overtimepay;

        // Condition for bonuses
        if ($grosspay >= 50000) {
            $bonus = 50000;
        } elseif ($grosspay >= 30000) {
            $bonus = 2500;
        } else {
            $bonus = 1000;
        }

        // Condition for tax
        if ($grosspay >= 50000) {
            $tax = $grosspay * 0.15;
        } elseif ($grosspay >= 30000) {
            $tax = $grosspay * 0.10;
        } else {
            $tax = $grosspay * 0.05;
        }

        // Net Pay
        $netpay = $grosspay + $bonus - $tax;
    ?>

    <table>

        <tr>
            <th colspan="2">Salary Summary</th>
        </tr>

        <tr>
            <td>Employee Name</td>
            <td><?php echo $name; ?></td>
        </tr>

        <tr>
            <td>Basic Salary</td>
            <td><?php echo number_format($basic, 2); ?></td>
        </tr>

        <tr>
            <td>Overtime Pay</td>
            <td><?php echo number_format($overtimepay, 2); ?></td>
        </tr>

        <tr>
            <td>Gross Salary</td>
            <td><?php echo number_format($grosspay, 2); ?></td>
        </tr>

        <tr>
            <td>Bonus</td>
            <td><?php echo number_format($bonus, 2); ?></td>
        </tr>

        <tr>
            <td>Tax Deduction</td>
            <td><?php echo number_format($tax, 2); ?></td>
        </tr>

        <tr>
            <td><strong>Net Salary</strong></td>
            <td><strong><?php echo number_format($netpay, 2); ?></strong></td>
        </tr>

    </table>

    <?php
    }
    ?>

</div>

</body>
</html>