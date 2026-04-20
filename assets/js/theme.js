(function () {
  var toggle = document.getElementById("menu-toggle");
  var drawer = document.getElementById("mobile-drawer");
  if (!toggle || !drawer) return;

  function setOpen(open) {
    drawer.hidden = !open;
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    document.body.classList.toggle("menu-open", open);
  }

  toggle.addEventListener("click", function () {
    setOpen(drawer.hidden);
  });

  drawer.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      setOpen(false);
    });
  });

  window.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && !drawer.hidden) setOpen(false);
  });
})();
