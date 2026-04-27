<?php

include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
    <h1 style="font-size: <?php echo 5; ?> px">Welcome <?php echo $_SESSION['name']; ?></h1>
    <button class="btn btn-primary" onclick="Add_product()">Add</button>
    <script>
        function Add_product(){
            window.location.href='welcome.php?link=add_product'
        }
    </script>
    <?php
    if(isset($_GET['link'])){
        $link = $_GET['link'];
    if($link == "table"){
        include "./Table.php";
    }elseif ($link == "add_product") {
        # code...
        include "./add_product.php";
    }else{
        echo "<h1>404: Page not found</h1>";
    }
    }
    ?>
</body>
</html>