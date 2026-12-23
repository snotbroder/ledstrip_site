// Got help from Claude
// Lager: only changed inputs get a name, so only they are sent
const storage_form = document.querySelector("#storage-form");

if (storage_form) {
  storage_form.addEventListener("input", (event) => {
    if (!event.target.classList.contains("storage-input")) return;

    if (event.target.value !== event.target.defaultValue) {
      event.target.name = event.target.dataset.name;
    } else {
      event.target.removeAttribute("name");
    }
    update_storage_bar();
  });

  document.querySelector("#cancel-storage").addEventListener("click", cancel_storage_changes);
}

function update_storage_bar() {
  const changed_inputs = storage_form.querySelectorAll(".storage-input[name]");
  document.querySelector("#storage-bar").classList.toggle("hidden", changed_inputs.length === 0);
}

function cancel_storage_changes() {
  storage_form.reset();
  storage_form.querySelectorAll(".storage-input").forEach((input) => input.removeAttribute("name"));
  update_storage_bar();
}

function storage_saved() {
  update_storage_bar();
}

// SKU preview when a type is chosen (the API sets the real one on submit)
// On the edit page the product keeps its own SKU if the type is changed back
const product_type = document.querySelector("#product_type");

if (product_type) {
  product_type.addEventListener("change", async () => {
    const sku_input = document.querySelector("#product_sku");
    if (product_type.value === product_type.dataset.originalType) {
      sku_input.value = product_type.dataset.originalSku;
      return;
    }
    const response = await fetch("/api/next-sku?type=" + encodeURIComponent(product_type.value));
    sku_input.value = response.ok ? await response.text() : "";
  });
}
