/**
 * Authentication JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Login Form
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;

      if (!email || !password) {
        showToast("error", "Error", "Please fill in all fields");
        return;
      }

      showLoading();

      fetch("/auth/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            showToast("success", "Welcome!", "Login successful");
            setTimeout(() => {
              window.location.href = data.redirect || "/";
            }, 1000);
          } else {
            showToast("error", "Login Failed", data.message);
          }
        })
        .catch((error) => {
          hideLoading();
          showToast("error", "Error", "Something went wrong");
        });
    });
  }

  // Register Form
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      const data = Object.fromEntries(formData);

      if (data.password !== data.password_confirm) {
        showToast("error", "Error", "Passwords do not match");
        return;
      }

      showLoading();

      fetch("/auth/register", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            showToast("success", "Registered!", "Account created successfully");
            setTimeout(() => {
              window.location.href = data.redirect || "/";
            }, 1500);
          } else {
            let message = data.message || "Registration failed";
            if (data.errors) {
              message = Object.values(data.errors).flat().join("\n");
            }
            showToast("error", "Registration Failed", message);
          }
        })
        .catch((error) => {
          hideLoading();
          showToast("error", "Error", "Something went wrong");
        });
    });
  }

  // Forgot Password Form
  const forgotForm = document.getElementById("forgotForm");
  if (forgotForm) {
    forgotForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const email = document.getElementById("email").value;

      if (!email) {
        showToast("error", "Error", "Please enter your email");
        return;
      }

      showLoading();

      fetch("/auth/forgot-password", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email }),
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            showToast(
              "success",
              "Email Sent",
              "Password reset link sent to your email",
            );
          } else {
            showToast("error", "Failed", data.message);
          }
        })
        .catch((error) => {
          hideLoading();
          showToast("error", "Error", "Something went wrong");
        });
    });
  }
});
