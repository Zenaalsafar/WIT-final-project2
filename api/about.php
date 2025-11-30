<?php include('connect.php')?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="styles.css" />
    <title>Rain Drop Jewels</title>
    <style>
      .aboutMain {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        padding: 2rem;
      }

      .aboutMain img {
        width: 500px;
        height: 500px;
        border-radius: 50%;
        box-shadow: 0 0 10px rgb(94, 73, 158);
      }

      .aboutMain .aboutpara {
        margin-right: 3rem;
        padding: 50px;
        border-radius: 32px;
        box-shadow: 0 0 10px rgb(94, 73, 158);
      }

      .specialdesign p {
        margin: 10px 30px;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgb(94, 73, 158);
      }
    </style>
  </head>
  <body>
    <!--comment-->
    <?php include('header.php')?>

    <div class="sale">
      <p class="saleover100">Free shipping on orders over $100</p>
    </div>
    <main class="aboutMain">
      <div class="aboutpara">
        <h1>About</h1>
        <p>Welcome to my small corner of creativity!</p>
        <p>
          I started making jewelry earlier this year, inspired by the beauty in
          simple details and the joy of creating something with my own hands.
          What began as a personal hobby has grown into Rain Drop Jewelry, a
          budding handmade jewelry business built with passion, patience, and a
          love for craftsmanship. Each piece is thoughtfully designed and
          carefully handcrafted—no mass production, no shortcuts. Just genuine,
          heartfelt work meant to bring a little sparkle and meaning into your
          everyday life. As I continue learning, experimenting, and growing, I’m
          grateful for every person who supports this journey. Thank you for
          being here and for choosing to support a small handmade jewelry
          business. Your support helps turn a small dream into something truly
          special.
        </p>
      </div>
      <div class="aboutpic">
        <img src="images/aboutpic.jpg" type="jpg" alt="earrings" />
      </div>
    </main>
    <div class="specialdesign">
      <p>
        If you have a design that you woud like me to make for you, please don't
        hesitate to contact me @ zenajuell@gmail.com
      </p>
    </div>
    <div class="pbfooter"></div>
    <?php include('footer.php')?>
    <script
      src="https://kit.fontawesome.com/4f61b55e53.js"
      crossorigin="anonymous"
    ></script>
    <script src="js/Script.js"></script>
  </body>
</html>
