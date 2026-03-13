document.addEventListener("DOMContentLoaded", function () {
    const deleteLinks = document.querySelectorAll(".delete-link");

    deleteLinks.forEach(link => {
        link.addEventListener("click", function (e) {
            const confirmDelete = confirm("Bạn có chắc muốn xoá nhân viên này không?");
            if (!confirmDelete) {
                e.preventDefault();
            }
        });
    });
});