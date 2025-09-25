<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Select your favorite subject.</h2>
    <form action="" method="post">
        <input type="checkbox" name="items[]" id="" value="25"> Pencil (P45.00)<br>
        <input type="checkbox" name="items[]" id="" value="50"> Notebook (P50.00)<br>
        <input type="checkbox" name="items[]" id="" value="75"> bag (P100.00)<br>
        <input type="checkbox" name="items[]" id="" value="100"> shoes (P75.00).00<br>
        <input type="checkbox" name="items[]" id="" value="125"> Eraser (P25.00)<br>
        <input type="submit" value="Compute" name="submit">
    </form>
    <?php
        if (isset($_POST['submit'])) {
            if (!empty($_POST['items'])){
                $total = 0;
                echo" Your Selected: <br>";
                foreach ($_POST['items'] as $price) {
                    echo"P$price <br>";
                    // $total = $total + $price;
                    $total += $price;
                }
                echo"Total is P$total";
            }
        
        
        }

         
        
    ?>
</body>
</html>