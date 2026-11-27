<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-type: text/csv');
    header('Content-disposition: attachment; filename=employees.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('Employee ID', 'Employee Name', 'Department', 'Designation', 'Salary', 'Joining Date', 'Email'));
    $data = $conn->query('select * from employees');
    while ($row = $data->fetch_assoc()) {
        fputcsv($output, $row);
    }
    exit;
}
$result = $conn->query('select * from employees');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Records</title>
</head>

<body>
    <table border="1" cellpadding="20">
        <tr>
            <td>Employee ID</td>
            <td>Employee Name</td>
            <td>Department</td>
            <td>Designation</td>
            <td>Salary</td>
            <td>Joining Date</td>
            <td>Email</td>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['eid'] ?></td>
                <td><?php echo $row['ename'] ?></td>
                <td><?php echo $row['department'] ?></td>
                <td><?php echo $row['designation'] ?></td>
                <td><?php echo $row['salary'] ?></td>
                <td><?php echo $row['joining_date'] ?></td>
                <td><?php echo $row['email'] ?></td>
            </tr>
        <?php } ?>
    </table>
    <form action="" method="POST">
        <button type="submit">Export to Excel</button>
    </form>
</body>

</html>