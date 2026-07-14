/**
 * Admin Dashboard JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Sidebar toggle
  const sidebarToggle = document.getElementById("sidebarToggle");
  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", function () {
      document.getElementById("adminSidebar").classList.toggle("open");
    });
  }

  // Initialize charts if on dashboard
  if (document.getElementById("salesChart")) {
    initSalesChart();
  }

  if (document.getElementById("categoryChart")) {
    initCategoryChart();
  }

  // Delete confirmation
  document.querySelectorAll(".delete-btn").forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      const url = this.dataset.url;
      const name = this.dataset.name || "item";

      Swal.fire({
        title: `Delete ${name}?`,
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Delete",
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    });
  });

  // Image preview
  document.querySelectorAll(".image-preview").forEach((input) => {
    input.addEventListener("change", function (e) {
      const preview = document.getElementById(this.dataset.preview);
      if (preview && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(this.files[0]);
      }
    });
  });
});

/**
 * Initialize Sales Chart
 */
function initSalesChart() {
  const ctx = document.getElementById("salesChart").getContext("2d");
  const data = JSON.parse(document.getElementById("salesData").textContent);

  new Chart(ctx, {
    type: "line",
    data: {
      labels: data.labels || [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
      ],
      datasets: [
        {
          label: "Revenue",
          data: data.values || [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
          backgroundColor: "rgba(200, 155, 82, 0.1)",
          borderColor: "#C89B52",
          borderWidth: 3,
          fill: true,
          tension: 0.4,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false,
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (value) {
              return "Rp " + value.toLocaleString("id-ID");
            },
          },
        },
      },
    },
  });
}

/**
 * Initialize Category Chart
 */
function initCategoryChart() {
  const ctx = document.getElementById("categoryChart").getContext("2d");
  const data = JSON.parse(document.getElementById("categoryData").textContent);

  new Chart(ctx, {
    type: "doughnut",
    data: {
      labels: data.labels || [],
      datasets: [
        {
          data: data.values || [],
          backgroundColor: [
            "#C89B52",
            "#1E293B",
            "#38BDF8",
            "#22C55E",
            "#F59E0B",
            "#EF4444",
            "#8B5CF6",
          ],
          borderWidth: 0,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: "bottom",
        },
      },
    },
  });
}
