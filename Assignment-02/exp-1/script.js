const form = document.getElementById("registrationForm");

const fields = [
    "name",
    "roll",
    "email",
    "course",
    "password",
    "confirmPassword",
    "document"
];

// Display an error message
function showError(field, message) {
    const input = document.getElementById(field);
    const error = document.getElementById(field + "Error");

    error.textContent = message;

    if (input) {
        input.classList.toggle("invalid", message !== "");

        if (message) {
            input.setAttribute("aria-invalid", "true");
        } else {
            input.removeAttribute("aria-invalid");
        }
    }
}

// Clear all error messages
function clearErrors() {
    fields.forEach(field => showError(field, ""));

    document.getElementById("termsError").textContent = "";

    document.getElementById("terms").removeAttribute("aria-invalid");

    document.getElementById("successMessage").hidden = true;
}

// Password strength indicator
const password = document.getElementById("password");
const strengthBar = document.getElementById("strengthBar");
const strengthText = document.getElementById("strengthText");

password.addEventListener("input", function () {
    const value = password.value;
    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    const levels = [
        { text: "Not entered", color: "#eeeaf7", width: "0%" },
        { text: "Very Weak", color: "#e74c6f", width: "20%" },
        { text: "Weak", color: "#f39c45", width: "40%" },
        { text: "Fair", color: "#e5bd36", width: "60%" },
        { text: "Good", color: "#52b788", width: "80%" },
        { text: "Strong", color: "#218c55", width: "100%" }
    ];

    const level = value.length === 0
        ? levels[0]
        : levels[score];

    strengthBar.style.width = level.width;
    strengthBar.style.background = level.color;
    strengthText.textContent = "Password strength: " + level.text;

    showError("password", "");
    showError("confirmPassword", "");
});

// Validate the form
form.addEventListener("submit", function (event) {
    event.preventDefault();

    clearErrors();

    let valid = true;

    const name = document.getElementById("name").value.trim();
    const roll = document.getElementById("roll").value.trim();
    const email = document.getElementById("email").value.trim();
    const course = document.getElementById("course").value;
    const passwordValue = password.value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    const fileInput = document.getElementById("document");
    const file = fileInput.files[0];
    const terms = document.getElementById("terms");

    // Name validation
    if (name.length < 2) {
        showError("name", "Please enter your full name (at least 2 characters).");
        valid = false;
    } else if (!/^[\p{L}\p{M} .'-]+$/u.test(name)) {
        showError("name", "Name can contain letters, spaces, dots, apostrophes and hyphens.");
        valid = false;
    }

    // Roll number validation
    if (!roll) {
        showError("roll", "Roll number is required.");
        valid = false;
    } else if (!/^[A-Za-z0-9/-]{3,20}$/.test(roll)) {
        showError("roll", "Enter a valid roll number (3–20 letters or numbers).");
        valid = false;
    }

    // Email validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!email) {
        showError("email", "Email address is required.");
        valid = false;
    } else if (!emailPattern.test(email)) {
        showError("email", "Please enter a valid email address.");
        valid = false;
    }

    // Course validation
    if (!course) {
        showError("course", "Please select a course.");
        valid = false;
    }

    // Password validation
    const strongPassword =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9\s])\S{8,}$/;

    if (!passwordValue) {
        showError("password", "Password is required.");
        valid = false;
    } else if (!strongPassword.test(passwordValue)) {
        showError(
            "password",
            "Use 8+ characters with uppercase, lowercase, a number and a special character."
        );
        valid = false;
    }

    // Confirm password validation
    if (!confirmPassword) {
        showError("confirmPassword", "Please confirm your password.");
        valid = false;
    } else if (passwordValue !== confirmPassword) {
        showError("confirmPassword", "Passwords do not match.");
        valid = false;
    }

    // File validation
    if (!file) {
        showError("document", "Please upload a student document.");
        valid = false;
    } else {
        const allowedTypes = [
            "application/pdf",
            "image/jpeg",
            "image/png"
        ];

        const allowedExtensions = /\.(pdf|jpe?g|png)$/i;

        if (
            !allowedTypes.includes(file.type) ||
            !allowedExtensions.test(file.name)
        ) {
            showError("document", "Upload a PDF, JPG or PNG file.");
            valid = false;
        } else if (file.size > 2 * 1024 * 1024) {
            showError("document", "File size must not exceed 2 MB.");
            valid = false;
        }
    }

    // Terms validation
    if (!terms.checked) {
        document.getElementById("termsError").textContent =
            "Please confirm that your information is correct.";

        terms.setAttribute("aria-invalid", "true");
        valid = false;
    }

    // Final result
    if (valid) {
        const successMessage = document.getElementById("successMessage");

        successMessage.textContent =
            "🎉 Registration form validated successfully! " +
            "Your details are ready for submission.";

        successMessage.hidden = false;

        successMessage.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    } else {
        const firstError = form.querySelector(".invalid");

        if (firstError) {
            firstError.focus();
        }
    }
});

// Remove errors when the user edits a field
fields.forEach(field => {
    const input = document.getElementById(field);

    input.addEventListener("input", function () {
        showError(field, "");

        if (field === "password") {
            showError("confirmPassword", "");
        }

        document.getElementById("successMessage").hidden = true;
    });

    input.addEventListener("change", function () {
        showError(field, "");
        document.getElementById("successMessage").hidden = true;
    });
});

// Clear the form
form.addEventListener("reset", function () {
    setTimeout(function () {
        clearErrors();

        strengthBar.style.width = "0%";
        strengthBar.style.background = "#eeeaf7";
        strengthText.textContent = "Password strength: Not entered";

        fields.forEach(field => {
            document.getElementById(field).classList.remove("invalid");
            document.getElementById(field).removeAttribute("aria-invalid");
        });
    }, 0);
});