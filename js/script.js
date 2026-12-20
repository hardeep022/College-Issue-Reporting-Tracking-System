/**
 * Main JavaScript File
 * Project: College Issue Reporting & Tracking System
 */

document.addEventListener("DOMContentLoaded", function () {
    // Password match validation on registration form
    const regForm = document.getElementById("registerForm");
    if (regForm) {
        regForm.addEventListener("submit", function (e) {
            const pwd = document.getElementById("password").value;
            const confirmPwd = document.getElementById("confirm_password").value;

            if (pwd !== confirmPwd) {
                e.preventDefault();
                alert("Passwords do not match! Please check and try again.");
            }
        });
    }
});
