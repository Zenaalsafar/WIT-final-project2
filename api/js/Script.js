const hamMenu = document.querySelector(".ham-menu");
const offScreenMenu = document.querySelector(".off-screen-menu");

//these two const are created just to basically get the document by its class instead of id through the querySelect, it can grab element by id by class or other ways

hamMenu.addEventListener("click", () => {
  hamMenu.classList.toggle("active");
  offScreenMenu.classList.toggle("active");
});

document.addEventListener("DOMContentLoaded", () => {
  const heartIcon = document.querySelectorAll(".heart-toggle");
  //querySelectAll and forEach is to make sure that any heart with the class heart-toggle with have this same action
  heartIcon.forEach((heart) => {
    heart.addEventListener("click", () => {
      // Toggle between the outlined and filled heart classes
      heart.classList.toggle("far"); // Remove outlined class
      heart.classList.toggle("fas"); // Add solid class
      heart.classList.toggle("liked"); // Toggle the custom 'liked' class for styling
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  let mainImg = document.getElementById("pmainimg");
  let smallImg = document.getElementsByClassName("small-img");
  for (let i = 0; i < smallImg.length; i++) {
    smallImg[i].onclick = function () {
      mainImg.src = this.src;
    };
  }
});

let tooltipTriggerList = [].slice.call(
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
);
tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl);
});
