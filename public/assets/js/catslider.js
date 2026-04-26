const prevButton = document.querySelector(".cat-slider-prev");
const nextButton = document.querySelector(".cat-slider-next");
const catSlides = document.querySelector(".cat-slides");
const catSlide = catSlides.children;

nextButton.addEventListener("click", () => {
  console.log("next clicked");
  ++speed;
  catSlide.style.transform = `translateX(-${10 * speed}%)`;
});
