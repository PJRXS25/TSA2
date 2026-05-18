<!DOCTYPE html>
<html>
<head>
<title>Fruit Directory</title>
<style>

        body {

            font-family: "Times New Roman", serif;

            background-color: #fff8e7;

        }

        table {

            width: 90%;

            margin: 40px auto;

            border-collapse: collapse;

            background-color: white;

        }

        th, td {

            border: 2px solid black;

            text-align: center;

            padding: 10px;

            font-size: 20px;

        }

        th {

            background-color: #ffe699;

        }

        .title {

            font-size: 28px;

            font-weight: bold;

        }

        img {

            width: 160px;

            height: 140px;

            object-fit: cover;

        }

        .facts {

            width: 45%;

            line-height: 1.5;

        }
</style>
</head>
<body>
<?php

$fruits = array(

    "Banana" => array(

        "image" => "https://tse1.mm.bing.net/th?q=banana+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Yellow",

        "facts" => "Bananas are a healthful addition to a balanced diet because they provide important nutrients and are a good source of fiber."

    ),

    "Apple" => array(

        "image" => "https://tse2.mm.bing.net/th?q=apple+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Red",

        "facts" => "Apples are rich in fiber and vitamin C. They are one of the most common and healthy fruits eaten around the world."

    ),

    "Orange" => array(

        "image" => "https://tse3.mm.bing.net/th?q=orange+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Orange",

        "facts" => "Oranges are known for their vitamin C content. They help support the immune system and keep the body healthy."

    ),

    "Mango" => array(

        "image" => "https://tse4.mm.bing.net/th?q=mango+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Yellow",

        "facts" => "Mangoes are sweet tropical fruits. They contain vitamins and antioxidants that are good for the body."

    ),

    "Grapes" => array(

        "image" => "https://tse1.mm.bing.net/th?q=grapes+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Purple",

        "facts" => "Grapes are small juicy fruits that can be eaten fresh or used to make juice. They contain antioxidants."

    ),

    "Watermelon" => array(

        "image" => "https://tse2.mm.bing.net/th?q=watermelon+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Green and Red",

        "facts" => "Watermelon contains a lot of water, making it refreshing and helpful for hydration, especially during hot weather."

    ),

    "Pineapple" => array(

        "image" => "https://tse3.mm.bing.net/th?q=pineapple+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Yellow",

        "facts" => "Pineapple is a tropical fruit with a sweet and sour taste. It contains vitamin C and other helpful nutrients."

    ),

    "Strawberry" => array(

        "image" => "https://tse4.mm.bing.net/th?q=strawberry+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Red",

        "facts" => "Strawberries are sweet red fruits that are rich in vitamin C. They are often used in desserts and drinks."

    ),

    "Papaya" => array(

        "image" => "https://tse1.mm.bing.net/th?q=papaya+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Orange",

        "facts" => "Papaya is a soft tropical fruit. It helps with digestion and contains vitamins that are good for the body."

    ),

    "Avocado" => array(

        "image" => "https://tse2.mm.bing.net/th?q=avocado+fruit&w=300&h=300&c=7&rs=1&p=0",

        "description" => "Color Green",

        "facts" => "Avocado is a creamy fruit that contains healthy fats. It is often used in salads, sandwiches, and smoothies."

    )

);

ksort($fruits);

echo "<table>";

echo "<tr>";

echo "<th colspan='4' class='title'>My Fruits</th>";

echo "</tr>";

echo "<tr>";

echo "<th>Image</th>";

echo "<th>Name</th>";

echo "<th>Description</th>";

echo "<th>Facts</th>";

echo "</tr>";

foreach ($fruits as $name => $fruit) {

    echo "<tr>";

    echo "<td><img src='" . $fruit["image"] . "'></td>";

    echo "<td>" . $name . "</td>";

    echo "<td>" . $fruit["description"] . "</td>";

    echo "<td class='facts'>" . $fruit["facts"] . "</td>";

    echo "</tr>";

}

echo "</table>";

?>
</body>
</html>
 