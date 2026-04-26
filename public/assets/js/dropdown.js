const userNavItems = document.querySelectorAll(
  ".user-nav div.flex-center.user-nav-items"
);
const allCarets = document.querySelectorAll(".nav-svg-caret-size");
const dropDown = document.querySelector(".drop-down");

userNavItems.forEach((userNavItem) => {
  userNavItem.addEventListener("click", (e) => {
    userNavItems.forEach((item) => {
      item.classList.remove("active");
    });
    const caret = userNavItem.querySelector(".nav-svg-caret-size");
    allCarets.forEach((x) => {
      if (caret == x) {
        caret.classList.toggle("rotate");
      } else x.classList.remove("rotate");
    });
    dropDown.classList.toggle("visible");
    userNavItem.classList.add("active");
  });
});
console.log(dropDown);
document.addEventListener("click", (e) => {
  console.log(e.target);
  if (!dropDown.contains(e.target) && !e.target.closest(".user-nav-items")) {
    dropDown.classList.remove("visible");
    allCarets.forEach((x) => x.classList.remove("rotate"));
    userNavItems.forEach((item) => item.classList.remove("active"));
    console.log("closed outside");
  }
});
