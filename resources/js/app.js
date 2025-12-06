import './bootstrap';
document.addEventListener("DOMContentLoaded", () => {
    const button = document.getElementById("darkModeToggle");
    button?.addEventListener("click", () => {
        document.documentElement.classList.toggle("dark");
    });
});
