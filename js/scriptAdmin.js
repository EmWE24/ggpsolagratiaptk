const menuBtn = document.getElementById("menu");
const sidebar = document.getElementsByClassName("sidebar")[0];

menuBtn.addEventListener("click", function () {
  sidebar.classList.toggle("extend");
});

const mediaQuery1 = window.matchMedia("(min-width : 768px)");
const mediaQuery2 = window.matchMedia("(max-width : 768px)");

window.addEventListener("resize", function () {
  if (mediaQuery1.matches) {
    sidebar.classList.remove("extend");
    sidebar.classList.add("extend");
  }
});

window.addEventListener("resize", function () {
  if (mediaQuery2.matches) {
    sidebar.classList.remove("extend");
  }
});

// sidebar menu operation
const Btns = document.querySelectorAll(".btns");
const dropDowns = document.querySelectorAll(".drop-down");
const subMenus = document.querySelectorAll(".subMenu");

for (let i = 0; i < 6; i++) {
  Btns[i].addEventListener("click", function () {
    document.querySelector(".active")?.classList.remove("active");
    // document.querySelector(".activeSub")?.classList.remove("activeSub");
    Btns[i].classList.add("active");
    // dropDowns[i].classList.toggle("show");
    // subMenus[i].classList.toggle("showMenu");
  });
}

// sidebar submenu active
// const subMenuValues = document.querySelectorAll(".subMenu li a");
// subMenuValues.forEach((subMenuValue) => {
//   subMenuValue.addEventListener("click", () => {
//     document.querySelector(".activeSub")?.classList.remove("activeSub");
//     subMenuValue.classList.add("activeSub");
//   });
// });

function changeIFrame(Link) {
  document.querySelector("#iframe-content").src = Link;
}
