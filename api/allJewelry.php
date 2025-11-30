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
    <link rel="stylesheet" href="styles.css" />
    <!-- This style below is so that all the images have the same size and display without using the css file or creating a new css file for this html but also try to use similar size images to begin with-->
    <style>
      .product img {
        width: 100%;
        height: auto;
        box-sizing: border-box;
        object-fit: cover;
      }

      .pagination a {
        color: rgb(62, 45, 114);
        background-color: rgb(231, 227, 244);
      }
      .pagination li:hover a {
        color: rgb(231, 227, 244);
        background-color: rgb(62, 45, 114);
      }
    </style>
    <title>Braclets</title>
  </head>
  <body>
    <!--comment-->
    <?php include('header.php')?>

    <main>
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
      <section class="prdctContainer my-5">
        <div class="featured text-center mt-5 py-5">
          <h2>All Jewelry</h2>
          <hr class="mx-auto" />
          <p>All your wrist can wear</p>
        </div>
        <div class="row mx-auto container">
          <div class="product col-lg-3 col-md-4 col-6 text-center">
            <form method="POST">
              <img
                onclick="window.location.href='Anthroonecklace.php';"
                class="img-fluid mb-3"
                src="images/products/Anthroonecklace.jpg"
              />
              <input
                type="hidden"
                value="images/products/Anthroonecklace.jpg"
                name="p_img"
              />
              <h6>Three Element Necklace</h6>
              <input
                type="hidden"
                value="Three Element Necklace"
                name="p_name"
              />
              <h6 >$30</h6>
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
                onclick="window.location.href='orangeearrings.php';"
                class="img-fluid mb-3"
                src="images/products/orangeearrings.jpg"
              />
              <input
                type="hidden"
                value="images/products/orangeearrings.jpg"
                name="p_img"
              />
              <h6>Sunrise Earrings</h6>
              <input
                type="hidden"
                value="Sunrise Earrings"
                name="p_name"
              />
              <h6>$25</h6>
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
                onclick="window.location.href='Amethystearring.php';"
                class="img-fluid mb-3"
                src="images/products/Amethystearring.jpg"
              />
              <input
                type="hidden"
                value="images/products/Amethystearring.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Stone balancing Earrings</h6>
              <input
                type="hidden"
                value="Stone balancing Earrings"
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
                onclick="window.location.href='Silverchainnecklace.php';"
                class="img-fluid mb-3"
                src="images/products/Silverchainnecklace.jpg"
              />
              <input
                type="hidden"
                value="images/products/Silverchainnecklace.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Paperclip Chain Necklace</h6>
              <input
                type="hidden"
                value="Paperclip Chain Necklace"
                name="p_name"
              />
              <h6 class="p_price" type="number">$30</h6>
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
                onclick="window.location.href='Silverbluebeadbraclet.php';"
                class="img-fluid mb-3"
                src="images/products/Silverbluebeadbraclet.jpg"
              />
              <input
                type="hidden"
                value="images/products/Silverbluebeadbraclet.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Ocean Bracelet</h6>
              <input
                type="hidden"
                value="Ocean Bracelet"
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
                onclick="window.location.href='orangenecklace.php';"
                class="img-fluid mb-3"
                src="images/products/orangenecklace.jpg"
              />
              <input
                type="hidden"
                value="images/products/orangenecklace.jpg"
                name="p_img"
              />
              <h6 class="p_name" type="text">Sunrise Necklace</h6>
              <input
                type="hidden"
                value="Sunrise Necklace"
                name="p_name"
              />
              <h6 class="p_price" type="number">$30</h6>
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
                  

          <!-- creating a pagination bar it has to be within the last element-->
          <nav aria-label="pagenav">
            <ul class="pagination my-5">
              <li class="page-item">
                <a class="page-link" herf="">Previous</a>
              </li>
              <li class="page-item"><a class="page-link" herf="">1</a></li>
              <li class="page-item"><a class="page-link" herf="">2</a></li>
              <li class="page-item"><a class="page-link" herf="">3</a></li>
              <li class="page-item"><a class="page-link" herf="">Next</a></li>
            </ul>
          </nav>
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
      <script src="js/Script.js"></script>
    </div>
  </body>
</html>
