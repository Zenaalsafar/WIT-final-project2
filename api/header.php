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
    <title>Rain Drop Jewelry</title>
  </head>
  <body>
    <header>
      <!--If I put this after the nav, i don't see the x and can't exit the menu when active!-->
      <div class="off-screen-menu">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="allJewelry.php">All Jewelery</a></li>
          <li><a href="about.php">About</a></li>
        </ul>
      </div>
      <nav>
        <div class="ham-menu">
          <!-- the span are for the lines of the ham menu-->
          <span></span>
          <span></span>
          <span></span>
        </div>
        <div class="logo">
          <a href="index.php"><img src="images/logo3.png" alt="logo" /></a>
        </div>
        <div class="symbols">
          <?php
          $select_product= mysqli_query($conn, 'SELECT * FROM cart') or die('query failed');
          $row_count=mysqli_num_rows($select_product)
          ?>
          <li>
            <div class="cartelement">
              <a href="cart.php"
                ><i class="fas fa-shopping-cart shoppingBag"></i
              ></a>
              <span> <?php echo $row_count ?> </span>
            </div>
          </li>
        </div>
      </nav>
    </header>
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