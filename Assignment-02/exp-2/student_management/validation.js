document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("studentForm");

    if (!form) {
        return;
    }

    form.addEventListener("submit", function (event) {
        const name = document.getElementById("name").value.trim();
        const roll = document.getElementById("roll_number").value.trim();
        const email = document.getElementById("email").value.trim();

        const rollPattern = /^[A-Za-z0-9/-]{3,30}$/;

        if (name.length < 2) {
            alert("Please enter a valid student name.");
            event.preventDefault();
            return;
        }

        if (!rollPattern.test(roll)) {
            alert("Please enter a valid roll number.");
            event.preventDefault();
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
        }
    });
});