// Global JS for Attendance System

document.addEventListener("DOMContentLoaded", function () {
    console.log("Attendance System Loaded ✅");
});

// 🔹 Confirm logout
function confirmLogout() {
    return confirm("Are you sure you want to log out?");
}

// 🔹 Confirm deletion
function confirmDelete(item = "this record") {
    return confirm("Are you sure you want to delete " + item + "?");
}

// 🔹 Auto-hide alerts after 5 seconds
setTimeout(function() {
    let alerts = document.querySelectorAll(".alert");
    alerts.forEach(alert => {
        alert.style.transition = "opacity 0.5s ease";
        alert.style.opacity = "0";
        setTimeout(() => alert.remove(), 600);
    });
}, 5000);

// 🔹 File upload preview
function previewFile(input, previewId) {
    const file = input.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
