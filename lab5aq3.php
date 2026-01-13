<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q3</title>
</head>
<body>

<?php
function calculateArea($length, $width) {
    return $length * $width;
}

$length = 15;
$width = 8;
$area = calculateArea($length, $width);

echo "Length: $length<br>";
echo "Width: $width<br>";
echo "Area of Rectangle: $area";
?>

</body>
</html>
