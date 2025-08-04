document.addEventListener('DOMContentLoaded', function() {
    let scrollSpeed = 2; // Adjust scroll speed (pixels per interval)
    let scrollInterval = 20; // Adjust interval (in milliseconds)

    let autoScrollInterval = setInterval(function() {
        window.scrollBy(0, scrollSpeed);
    }, scrollInterval);

    // Optional: Stop scrolling when the user scrolls manually
    window.addEventListener('scroll', function() {
        clearInterval(autoScrollInterval);
    });
});
