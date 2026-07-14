/**
 * Cart JavaScript
 */

document.addEventListener("DOMContentLoaded", function () {
  // Update cart count on page load
  updateCartCount();
});

/**
 * Update Cart Item Quantity
 */
function updateCartItem(itemId, change) {
  const qtySpan = document.getElementById("qty-" + itemId);
  if (!qtySpan) return;

  let newQty = parseInt(qtySpan.textContent) + change;
  if (newQty < 1) return;

  showLoading();

  fetch("/cart/update", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      item_id: itemId,
      quantity: newQty,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading();
      if (data.success) {
        location.reload();
      } else {
        showToast("error", "Error", data.message);
      }
    })
    .catch((error) => {
      hideLoading();
      showToast("error", "Error", "Something went wrong");
    });
}

/**
 * Remove from Cart
 */
function removeFromCart(itemId) {
  Swal.fire({
    title: "Remove item?",
    text: "Are you sure you want to remove this item?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    confirmButtonText: "Remove",
  }).then((result) => {
    if (result.isConfirmed) {
      showLoading();

      fetch("/cart/remove", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ item_id: itemId }),
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            location.reload();
          } else {
            showToast("error", "Error", data.message);
          }
        })
        .catch((error) => {
          hideLoading();
          showToast("error", "Error", "Something went wrong");
        });
    }
  });
}

/**
 * Clear Cart
 */
function clearCart() {
  Swal.fire({
    title: "Clear cart?",
    text: "Are you sure you want to remove all items?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    confirmButtonText: "Clear All",
  }).then((result) => {
    if (result.isConfirmed) {
      showLoading();

      fetch("/cart/clear", {
        method: "POST",
      })
        .then((response) => response.json())
        .then((data) => {
          hideLoading();
          if (data.success) {
            location.reload();
          } else {
            showToast("error", "Error", data.message);
          }
        })
        .catch((error) => {
          hideLoading();
          showToast("error", "Error", "Something went wrong");
        });
    }
  });
}
