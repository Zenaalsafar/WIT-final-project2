<?php

  include('connect.php');
    
    // 1- fetch product data from different places on the website through POST
  if(isset($_POST['buy_btn'])){
    $image=$_POST['p_img'];
    $pname=$_POST['p_name'];
    $unitprice=$_POST['p_price'];
    $quantity= 1;
    $totalprice=$unitprice * $quantity;

    // 3- make sure there is no duplicates

    $select_cart="SELECT * FROM cart WHERE Product_name='$pname'";
    $result=mysqli_query($conn, $select_cart);

      if(mysqli_num_rows($result)>0){
        $display_message= "Product has already been added to cart";
      }else{
         // 2- now trying to post these fetched data into the cart
    $sql="INSERT INTO cart (images, Product_name, Price, Quantity, Total)
    VALUES('$image','$pname','$unitprice', '$quantity' ,'$totalprice')";

    if(mysqli_query($conn, $sql)){
      $display_message= "Product Added to Cart";
      }else{
      echo "Something went wrong". mysqli_error($conn);
      }
    }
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
    <link rel="stylesheet" href="css/styles.css" />
    <style>
      .small-imgs-group {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
      }

      .small-img-col {
        flex-basis: 24%;
        cursor: pointer;
      }

      .single-product a {
        text-decoration: none;
        color: black;
         margin-bottom: 10px;
      }

      .single-product h6 {
        margin-bottom: 20px;
      }

      .single-product a:hover {
        text-decoration: underline;
        text-decoration-thickness: 5%;
        text-underline-offset: 7px;
      }

      .single-product select {
        display: block;
        padding: 5px 10px;
      }

      .single-product select:focus {
        outline: none;
      }

      .single-product .quan {
        width: 60px;
        height: 40px;
        padding-left: 10px;
        font-size: 1rem;
        margin-right: 10px;
      }

      .single-product .quan:focus {
        outline: none;
      }
    </style>
    <title>Rain Drop Jewels</title>
  </head>
  <body>
    <!--comment-->
    <?php include 'header.php'; ?>

    <div class="sale">
      <p class="saleover100">Free shipping on orders over $100</p>
    </div>

    <?php
      if(isset($display_message)){
        echo "<div class='display_message'>
              <span>$display_message</span>
              <i class='fas fa-times' onclick='this.parentElement.style.display=`none`'></i>
            </div>";
      }
    ?>

    <main>
      <form method="POST">
        <section class="container single-product my-5 pt-5">
          <div class="row mt-5">
            <div class="col-lg-5 col-md-12 col-12">
              <img
                class="img-fluid w-100 pb-2"
                src="images/products/Silverbluebeadbraclet.jpg"
                id="pmainimg"
              />
              <input
                type="hidden"
                value="images/products/Silverbluebeadbraclet.jpg"
                name="p_img"
              />
              <div class="small-imgs-group">
                <div class="small-img-col">
                  <img
                    src="images/products/Silverbluebeadbraclet.jpg"
                    width="100%"
                    class="small-img"
                  />
                </div>
                <div class="small-img-col">
                <img
                  src="images/products/Silverbluebeadbraclet1.jpg"
                  width="100%"
                  class="small-img"
                />
                </div>
                <div class="small-img-col">
                <img
                  src="images/products/Silverbluebeadbraclet2.jpg"
                  width="100%"
                  class="small-img"
                />
                </div>
                <div class="small-img-col">
                  <img
                   src="images/products/Silverbluebeadbraclet3.jpg"
                   width="100%"
                   class="small-img"
                  />
                </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-12 col-12">
            <h6><a href="allJewelry.php">All Jewelry<a></h6>
            <h6>Bracelets</h6>
            <h5 class="mt-5">Ocean Bracelet</h5>
              <input
                type="hidden"
                value="Ocean Bracelet"
                name="p_name"
              />
            <h5>$25</h5>
            <input type="hidden" value="25" name="p_price" />
            <input type="hidden" value="1" class='quan' name='quantity'/>
            <input type='submit' name="buy_btn" value='Add to Cart' class="buy_btn mt-5">
            <h6 class="mt-5 mb-4">Product description</h6>
            <span>
              The bracelet is made with 20ga tarnish resistent wire and glass beads.
              Each componant is handmade from the links to the clasp. If you would like to 
              have it made with different metal color, please send an email
              to zenajuell@gmail.com
            </span>
            </div>
          </div>
        </section>
      </form>

      <!--similar products-->
      <section class="prdctContainer my-5 pb-5">
        <div class="featured text-center mt-5 py-5">
          <h3>You might also like these</h3>
          <hr class="mx-auto" />
          <p></p>
        </div>
        <div class="row mx-auto container">

          <div class="product col-lg-3 col-md-4 col-6 text-center">
            <form method="POST">
              <img
                onclick="window.location.href='Copperchainbraclet.php';"
                class="img-fluid mb-3"
                src="images/products/Copperchainbraclet.jpg"
              />
              <input
                type="hidden"
                value="images/products/Copperchainbraclet.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Chain Bracelet</h6>
              <input
                type="hidden"
                value="Chain Bracelet"
                name="p_name"
              />
              <h6 class="p_price" type="number">$25</h6>
              <input type="hidden" value="25" name="p_price" />
              <input type="hidden" class="quan" name="quantity" value="1" />
              <div class="btnbuy">
                <input
                  type="submit"
                  name="buy_btn"
                  class="buy_btn"
                  value="Buy Now"
                />
                <div class="favorite">
                  <i class="far fa-heart heart-toggle"></i>
                </div>
              </div>
            </form>
          </div>

          <div class="product col-lg-3 col-md-4 col-6 text-center">
            <form method="POST">
              <img
                onclick="window.location.href='copperpurplebraclet.php';"
                class="img-fluid mb-3"
                src="images/products/copperpurplebraclet.jpg"
              />
              <input
                type="hidden"
                value="images/products/copperpurplebraclet.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Purple Flower Bracelet</h6>
              <input
                type="hidden"
                value="Purple Flower Bracelet"
                name="p_name"
              />
              <h6 class="p_price" type="number">$25</h6>
              <input type="hidden" value="30" name="p_price" />
              <input type="hidden" class="quan" name="quantity" value="1" />
              <div class="btnbuy">
                <input
                  type="submit"
                  name="buy_btn"
                  class="buy_btn"
                  value="Buy Now"
                />
                <div class="favorite">
                  <i class="far fa-heart heart-toggle"></i>
                </div>
              </div>
            </form>
          </div>



          <div class="product col-lg-3 col-md-4 col-6 text-center">
            <form method="POST">
              <img
                onclick="window.location.href='Anthropoplogiebraclet.php';"
                class="img-fluid mb-3"
                src="images/products/Anthropoplogiebraclet.jpg"
              />
              <input
                type="hidden"
                value="images/products/Anthropoplogiebraclet.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Little Rainbow Bracelet</h6>
              <input
                type="hidden"
                value="Little Rainbow Bracelet"
                name="p_name"
              />
              <h6 class="p_price" type="number">$25</h6>
              <input type="hidden" value="30" name="p_price" />
              <input type="hidden" class="quan" name="quantity" value="1" />
              <div class="btnbuy">
                <input
                  type="submit"
                  name="buy_btn"
                  class="buy_btn"
                  value="Buy Now"
                />
                <div class="favorite">
                  <i class="far fa-heart heart-toggle"></i>
                </div>
              </div>
            </form>
          </div>
                  
        </div>
      </section>
    </main>
    <div class="pbfooter"></div>
    <?php include 'footer.php'; ?>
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
      <script src="js/Script.js"></script>
    </div>
  </body>
</html>
