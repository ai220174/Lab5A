<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q2</title>
</head>
<body>

<?php
$students = array(
    array("name" => "Azfar", "matric" => "CI230095", "course" => "CMS"),
    array("name" => "Kimi", "matric" => "CI230065", "course" => "Database"),
    array("name" => "Izzat", "matric" => "CI230038", "course" => "DDB")
);
?>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Matric Number</th>
        <th>Course</th>
    </tr>

    <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["matric"]; ?></td>
            <td><?php echo $student["course"]; ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
