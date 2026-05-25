document.addEventListener("DOMContentLoaded", () => {
    const logos = document.querySelectorAll(".logo");

    logos.forEach(logo => {
        const video = logo.querySelector(".logo-video");
        const src = video.dataset.src;

        logo.addEventListener("mouseenter", () => {
            if (!video.src) video.src = src;
            video.play();
        });

        logo.addEventListener("mouseleave", () => {
            video.pause();
            video.currentTime = 0;
        });
    });
});
