document.addEventListener("DOMContentLoaded", function () {
    // Đánh dấu nav link đang active theo URL
    const navLinks = document.querySelectorAll(".nav-link");
    const params = new URLSearchParams(window.location.search);
    const action = params.get("action") || "list";

    navLinks.forEach(function (link) {
        const page = link.getAttribute("data-page");
        if (page === action) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });

    // Xác nhận trước khi xoá
    const deleteLinks = document.querySelectorAll(".delete-link");
    deleteLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            if (!confirm("Bạn có chắc muốn xoá nhân viên này không?")) {
                e.preventDefault();
            }
        });
    });
});
