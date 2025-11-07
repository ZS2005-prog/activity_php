<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exploring WordPress Customization.</h1>
    <p>Zachary Stair</p> 
    <p> November 6, 2025. </p>
    <?php
    $string = "Want to know something cool?";
    $integer = 42;
    $boolean = true;

function get_info($string, $integer) {
    return "Hello there!" . $string . "The meaning of life is" . $integer . "Get the reference?";
}

echo "<h2>" . get_info($string, $integer) . "</h2>";
echo "<p>JavaScript is a client side programming which means it is written to run inside a web browser. PHP instead uses server side programming which means it is written to run on a web server instead of a web browser."
?>
</body>
</html>