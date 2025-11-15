document.addEventListener('DOMContentLoaded', function() {
    const svg = document.querySelector(".menuBtn");
    const aside = document.querySelector("aside");

    if (svg) {
        svg.addEventListener('click', function() {
            if (!aside.classList.contains("shown")) {
                aside.classList.add("showAside");
                aside.classList.add("shown");
                svg.style.left = "0";
                svg.style.right = "90%";
            } else if (aside.classList.contains("shown")) {
                aside.classList.remove("showAside");
                aside.classList.remove("shown");
                svg.style.right = "0";
                svg.style.left = "90%";
            }
        });
    }

    const searchInput = document.querySelector('.search-form input[type="text"]');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            if (searchInput.value.trim() === '') {
                searchInput.setCustomValidity('Please enter a valid search term.');
            } else {
                searchInput.setCustomValidity('');
            }
        });
    }
});
