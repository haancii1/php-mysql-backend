// SWEETALERT DELETE
document.addEventListener("DOMContentLoaded", function() {

document.querySelectorAll(".deleteBtn").forEach(button => {
button.addEventListener("click", function() {

let userId = this.getAttribute("data-id");

Swal.fire({
title: "Are you sure?",
text: "This user will be deleted!",
icon: "warning",
showCancelButton: true,
confirmButtonColor: "#d33",
cancelButtonColor: "#3085d6",
confirmButtonText: "Yes, delete it!"
}).then((result) => {
if (result.isConfirmed) {
window.location.href = "delete.php?id=" + userId;
}
});

});
});

// SEARCH
document.getElementById("searchInput").addEventListener("keyup", function() {

let value = this.value.toLowerCase();
let rows = document.querySelectorAll("#userTable tbody tr");

rows.forEach(row => {
row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
});

});

});