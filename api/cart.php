<?php 

include('connect.php');

if(isset($_POST['update_product_quantity'])){
  $update_value=$_POST['update_quantity'];
  //echo $update_value;
  $update_id=$_POST['update_quantity_id'];

  $update_quantity_query=mysqli_query($conn, "UPDATE cart SET Quantity=$update_value WHERE id=$update_id");
}

if(isset($_GET['remove'])){
  $remove_id=$_GET['remove'];
  mysqli_query($conn, "DELETE from cart WHERE id=$remove_id");
  //echo "Prodcut is removed!";
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="styles.css" />
    <style>
      .empty_cart {
        color:rgb(62, 45, 114);
        margin-bottom: 20px;
      }


    </style>
    <title>Rain Drop Jewels</title>
  </head>
  <body>
    <?php include('header.php')?>
    <main>
      <div class="sale">
        <p class="saleover100">Free shipping on orders over $100</p>
      </div>
      <section class="prdctContainer my-5">
        <div class="featured mx-5 mt-5 py-5">
          <h2>Shopping Cart</h2>
          <hr class="mx-5" />
        </div>
      </section>
      <section id="cart-container" class="contianer px-5 my-5">
        <table width="100%">
          <?php 
            $select_cart_products=mysqli_query($conn,'SELECT * FROM cart');
            $num=1;
            $grand_total=0;

            if(mysqli_num_rows($select_cart_products)>0){
            echo "<thead>
            <tr>
              <td>No.</td>
              <td>Image</td>
              <td>Product Name</td>
              <td>Price</td>
              <td>Quantity</td>
              <td>Total</td>
              <td>Remove</td>
            </tr>
            </thead>
            <tbody>
            ";
            while($fetch_cart_products=mysqli_fetch_assoc($select_cart_products)){

          ?>

          <tr class="cartItem">
          <td>
          <div class='idspan'>
          <span class='cartidnum'><?php echo "$num"?><span>
          </div>
          </td>
          <td><img src="<?php echo $fetch_cart_products ['images']?>" class='cartimg' /></td>
          <td><h5 class="text-break"><?php echo $fetch_cart_products ['Product_name']?></h5></td>
          <td><h5 class='unitprice'>$<?php echo $fetch_cart_products ['Price']?></h5></td>
          <td>
          <form method="POST">
            <div class='quanspan'>
              <input type="hidden" value="<?php echo $fetch_cart_products ['id']?>" name="update_quantity_id">
              <input type="number" min="1" value="<?php echo $fetch_cart_products ['Quantity']?>" name="update_quantity">
              <input type="Submit"  value="Update" name="update_product_quantity">
            </div>
          </form>
          </td>
          <td><h5 type="number" class='totalprice'>$<?php echo $subtotal=($fetch_cart_products ['Price']*$fetch_cart_products ['Quantity'])?></h5></td>
          <td>
          <a href="cart.php?remove=<?php echo $fetch_cart_products['id']?>"><i class="fa-solid fa-trash-can trashCan"></i></a>
          </td>
          </tr>
  
          <?php
          $grand_total=$grand_total+($fetch_cart_products ['Price']*$fetch_cart_products ['Quantity']);
          $num++;
          }
          }else{
          Echo "<div class='empty_cart'><h2>Cart is empty</h2></div>";
          }

          ?>
          </tbody>
        </table>
      </section>
      <section id="cart-total" class="contianer mx-5 mb-5">
        <div>
          <h5>Cart Total</h5>
          <div class="d-flex justify-content-between">
            <h6>Subtotal</h6>
            <h6>$<?php echo $grand_total?></h6>
          </div>
          <div class="d-flex justify-content-between">
            <h6>Shipping</h6>
            <h6 data-bs-toggle="tooltip" title="Shipping is fixed for all products"> $5 </h6>
          </div>
          <div class="d-flex justify-content-between">
            <h6>Taxes</h6>
            <h6>$<?php echo $subtotal=($grand_total*0.10)?></h6>
          </div>
          <hr class="second-hr" />
          <div class="d-flex justify-content-between">
            <h6>Total</h6>
            <h6>$<?php echo $grand_total+5+($grand_total*0.10)?></h6>
          </div>
          <div class="Totalbtn">
            <input type='submit' value='Check Out' class="ml-auto checkOut">
          </div>
        </div>
      </section>
    </main>
    <div class="pbfooter"></div>
    <?php include('footer.php')?>
    <div class="allscript">
      <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"
      ></script>
      <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
        crossorigin="anonymous"
      ></script>
      <script
        src="https://kit.fontawesome.com/4f61b55e53.js"
        crossorigin="anonymous"
      ></script>
      <script>
        document.addEventListener("DOMContentLoaded", function () {
          let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
          tooltipTriggerList.map(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
         });
        });
      </script>
      <script src="js/Script.js"></script>
    </div>
  </body>
</html>
