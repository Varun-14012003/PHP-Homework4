<?php
include 'db.php';
require 'vendor/autoload.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $conn->query('select * from appointments');
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->setFont('times', 'I', 12);
    $html = '<table>
    <tr>
    <td>Appointment ID</td>
    <td>Patient Name</td>
    <td>Doctor Name</td>
    <td>Department</td>
    <td>Appointment Date</td>
    <td>Time</td>
    <td>Status</td>
    </tr>';
    while ($row = $data->fetch_assoc()) {
        $html .= '<tr>
        <td>' . $row['id'] . '</td>
        <td>' . $row['p_name'] . '</td>
        <td>' . $row['d_name'] . '</td>
        <td>' . $row['department'] . '</td>
        <td>' . $row['a_date'] . '</td>
        <td>' . $row['time'] . '</td>
        <td>' . $row['status'] . '</td>
        </tr>';
    }
    $html .= '</table>';
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('appointment_details.pdf', 'D');
    exit;
}
$result = $conn->query('select * from appointments');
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
            <td>Appointment ID</td>
            <td>Patient Name</td>
            <td>Doctor Name</td>
            <td>Department</td>
            <td>Appointment Date</td>
            <td>Time</td>
            <td>Status</td>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['p_name'] ?></td>
                <td><?php echo $row['d_name'] ?></td>
                <td><?php echo $row['department'] ?></td>
                <td><?php echo $row['a_date'] ?></td>
                <td><?php echo $row['time'] ?></td>
                <td><?php echo $row['status'] ?></td>
            </tr>
        <?php } ?>
    </table>
    <form action="" method="POST">
        <button type="submit">Export to PDF</button>
    </form>
</body>

</html>