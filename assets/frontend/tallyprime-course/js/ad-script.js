document.addEventListener("DOMContentLoaded", function () {
    const titles = document.querySelectorAll(".accordion-title");

    titles.forEach(title => {
        title.addEventListener("click", function () {
            const content = this.nextElementSibling;

            // Close other open accordion items
            document.querySelectorAll(".accordion-content").forEach(item => {
                if (item !== content) {
                    item.style.display = "none";
                    item.previousElementSibling.classList.remove("active");
                }
            });

            // Toggle current accordion
            if (content.style.display === "block") {
                content.style.display = "none";
                this.classList.remove("active");
            } else {
                content.style.display = "block";
                this.classList.add("active");
            }
        });
    });
});






$(document).ready(function () {
    lightGallery(document.getElementById("video-gallery"), {
      selector: ".card",
      plugins: [lgVideo],
      speed: 500,
      download: false,
      autoplayFirstVideo: true,
    });
  });