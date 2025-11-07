document.addEventListener("DOMContentLoaded", function () {

  const deleteButtons = document.querySelectorAll(".delete-btn");
  const modal = document.getElementById("deleteModal");
  const confirmBtn = document.getElementById("confirmDelete");
  const cancelBtn = document.getElementById("cancelDelete");

  if (!modal) return; // aman kalau halaman lain tanpa modal

  deleteButtons.forEach(btn => {
    btn.addEventListener("click", function () {
      const id = this.getAttribute("data-id");
      confirmBtn.setAttribute("href", "./files/delete.php?id=" + id);
      modal.style.display = "flex";
    });
  });

  cancelBtn.addEventListener("click", function () {
    modal.style.display = "none";
  });

  modal.addEventListener("click", function (e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });

});
