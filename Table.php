<?php

$sql = "SELECT * FROM `products`";
$result = mysqli_query($con, $sql);

?>
<table class="table table-striped w-75 m-auto">
  <thead class="">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Product name</th>
      <th scope="col">price</th>
      <th scope="col">category</th>
      <th scope="col">quantity</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $x = 0;
    while($row = mysqli_fetch_assoc($result)){
        $x++;
       ?>
    <tr>
      <th scope="row"><?php echo $x ?></th>
      <td><?php echo $row['name'] ?></td>
      <td><?php echo $row['price'] ?></td>
      <td><?php echo $row['category'] ?></td>
      <td><?php echo $row['quantity'] ?></td>
    
    </tr>
       <?php
    }

    ?>

  </tbody>
</table>