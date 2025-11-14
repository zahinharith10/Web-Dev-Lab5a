<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
    <style>
        p{
            font-weight: bold;
        }
    </style>

</head>
<body>
    <?php 
        function calculatearea($width, $length){
            return $width * $length;
        }

        $width = 4;
        $length = 2;

        $area=calculatearea($width, $length);
        
        echo "<p>The area of a rectangle with a width of $width and $length is $area </p>";
    ?>


</body>
</html>
