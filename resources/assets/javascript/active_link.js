//check for the active page and style the link

let menu = document.querySelector(".menu");
let sidebar = document.querySelector(".sidebar");
let mainContent = document.querySelector(".main--content");

menu.onclick = function () {
  sidebar.classList.toggle("active");
  mainContent.classList.toggle("active");
};
document.addEventListener("DOMContentLoaded", function () {
  var currentUrl = window.location.href;
  var links = document.querySelectorAll(".sidebar a");
  links.forEach(function (link) {
    if (link.href === currentUrl) {
      link.classList.add("active");
    }
  });
});
/*document.getElementById('date').addEventListener('change', function () {
        const selected = this.value;
        const url = new URL(window.location.href);
        url.searchParams.set('range', selected);
        window.location.href = url;
    });*/
