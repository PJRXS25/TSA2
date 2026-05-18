<!DOCTYPE html>
<html>
<head>
<title>Volume of Shapes</title>
<style>

        body {

            font-family: "Times New Roman", serif;

            background-color: #f5f5f5;

        }

        table {

            width: 90%;

            margin: 50px auto;

            border-collapse: collapse;

            background-color: white;

        }

        th, td {

            border: 2px solid black;

            text-align: center;

            padding: 12px;

            font-size: 20px;

        }

        th {

            background-color: #e6e6e6;

        }

        .title {

            font-size: 26px;

            font-weight: bold;

        }
</style>
</head>
<body>
<?php

function cubeVolume($s) {

    return $s * $s * $s;

}

function rectangularPrismVolume($l, $w, $h) {

    return $l * $w * $h;

}

function cylinderVolume($r, $h) {

    return 3.14 * $r * $r * $h;

}

function coneVolume($r, $h) {

    return (3.14 * $r * $r * $h) / 3;

}

function sphereVolume($r) {

    return (4 * 3.14 * $r * $r * $r) / 3;

}

echo "<table>";

echo "<tr>";

echo "<th colspan='3' class='title'>Volume of Shapes</th>";

echo "</tr>";

echo "<tr>";

echo "<th>Values</th>";

echo "<th>Formula</th>";

echo "<th>Answer</th>";

echo "</tr>";

echo "<tr>";

echo "<td>Cube: s = 5</td>";

echo "<td>V = s<sup>3</sup></td>";

echo "<td>" . cubeVolume(5) . "</td>";

echo "</tr>";

echo "<tr>";

echo "<td>Right Rectangular Prism: l = 10, w = 5, h = 3</td>";

echo "<td>V = l × w × h</td>";

echo "<td>" . rectangularPrismVolume(10, 5, 3) . "</td>";

echo "</tr>";

echo "<tr>";

echo "<td>Cylinder: r = 4, h = 7</td>";

echo "<td>V = πr<sup>2</sup>h</td>";

echo "<td>" . cylinderVolume(4, 7) . "</td>";

echo "</tr>";

echo "<tr>";

echo "<td>Cone: r = 3, h = 6</td>";

echo "<td>V = 1/3πr<sup>2</sup>h</td>";

echo "<td>" . coneVolume(3, 6) . "</td>";

echo "</tr>";

echo "<tr>";

echo "<td>Sphere: r = 3</td>";

echo "<td>V = 4/3πr<sup>3</sup></td>";

echo "<td>" . sphereVolume(3) . "</td>";

echo "</tr>";

echo "</table>";

?>
</body>
</html>
 