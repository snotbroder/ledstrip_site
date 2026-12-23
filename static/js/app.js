// Got help from Claude
// The listeners are on the whole document, so they also work for HTML that mixhtml loads in later

document.addEventListener("click", (event) => {
  // <button data-open-modal="#avatar-modal">
  const open_button = event.target.closest("[data-open-modal]");
  if (open_button) {
    document.querySelector(open_button.dataset.openModal).showModal();
  }

  // <button data-close-modal> closes the modal it is in
  const close_button = event.target.closest("[data-close-modal]");
  if (close_button) {
    close_button.closest("dialog").close();
  }

  // Click on the dark background around a modal
  if (event.target.matches("dialog.modal")) {
    event.target.close();
  }

  if (event.target.closest("#mobile-menu-button")) {
    toggle_mobile_menu();
  }

  if (event.target.closest("#filter-button")) {
    toggle_filters();
  }

  if (event.target.closest("#reset-filters")) {
    reset_filters();
  }

  // <button data-quantity-step="1">
  const quantity_button = event.target.closest("[data-quantity-step]");
  if (quantity_button) {
    change_cart_quantity(Number(quantity_button.dataset.quantityStep));
  }
});

// <input data-auto-submit> sends the form while typing or when a box is checked
document.addEventListener("input", (event) => {
  if (event.target.matches("[data-auto-submit]")) {
    event.target.form.requestSubmit();
  }
});

document.addEventListener("change", (event) => {
  if (event.target.id === "cart_quantity") {
    change_cart_quantity(0);
  }
});

document.addEventListener("submit", (event) => {
  // The contact form is only a mockup
  if (event.target.matches("[data-mockup-form]")) {
    event.preventDefault();
  }

  if (event.target.id === "product-search") {
    update_search_url(event.target);
  }
});

function toggle_mobile_menu() {
  const menu = document.querySelector("#mobile-menu");
  const button = document.querySelector("#mobile-menu-button");
  const is_open = button.getAttribute("aria-expanded") === "true";
  button.setAttribute("aria-expanded", !is_open);
  button.setAttribute("aria-label", is_open ? "Åbn menu" : "Luk menu");

  slide_toggle(menu, !is_open);
}

function toggle_filters() {
  const filters = document.querySelector("#filter-list");
  const button = document.querySelector("#filter-button");
  const is_open = button.getAttribute("aria-expanded") === "true";
  button.setAttribute("aria-expanded", !is_open);
  button.textContent = is_open ? "Vis filtre" : "Skjul filtre";
  slide_toggle(filters, !is_open);
}

function reset_filters() {
  document.querySelectorAll("#product-filters input:checked").forEach((input) => (input.checked = false));
  document.querySelector("#product-search").requestSubmit();
}

// Got help from Claude
// Show the search in the URL, so it can be shared or reloaded
function update_search_url(form) {
  const params = new URLSearchParams();
  for (const [key, value] of new FormData(form)) {
    // Clean the URL to show all products. append keeps all checked voltage[] values
    if (value.trim() !== "") {
      params.append(key, value.trim());
    }
  }
  const query = params.toString();
  history.replaceState(null, "", query ? "?" + query : location.pathname);
}

// Got help from Claude
// + and - buttons for the quantity
function change_cart_quantity(step) {
  const input = document.querySelector("#cart_quantity");
  const min = Number(input.min);
  const max = Number(input.max);
  const value = (parseInt(input.value) || min) + step;

  input.value = Math.min(max, Math.max(min, value));
}
