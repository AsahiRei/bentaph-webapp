function increaseQty() {
  let qty = document.getElementById("quantity");
  let max = parseInt(qty.max);
  let current = parseInt(qty.value);
  if (current < max) {
    qty.value = current + 1;
  }
}

function decreaseQty() {
  let qty = document.getElementById("quantity");
  let current = parseInt(qty.value);
  if (current > 1) {
    qty.value = current - 1;
  }
}
