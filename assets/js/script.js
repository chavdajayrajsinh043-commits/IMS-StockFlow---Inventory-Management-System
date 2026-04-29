"use strict";

let orderStatus = document.querySelectorAll(".status");

orderStatus.forEach((stat) => {
  if (stat.innerText === "Completed") {
    stat.classList.add("comp-status");
  } else if (stat.innerText === "Pending") {
    stat.classList.add("pen-status");
  } else if (stat.innerText === "Cancelled") {
    stat.classList.add("can-status");
  }
});

let categories = document.querySelectorAll(".category-color");
categories.forEach((category) => {
  if (category.innerText === "Electronics") {
    category.style.backgroundColor = "#D1FAE5";
  } else if (category.innerText === "Footwear") {
    category.style.backgroundColor = "#EDE9FE";
  } else if (category.innerText === "Furniture") {
    category.style.backgroundColor = "#FEF3C7";
  } else {
    category.style.backgroundColor = "#DBEAFE";
  }
});

let stocks = document.querySelectorAll(".stock-color");

stocks.forEach((stock) => {
  if (stock.innerText === "In Stock") {
    stock.style.backgroundColor = "#22C55E";
  } else if (stock.innerText === "Low Stock") {
    stock.style.backgroundColor = "#F59E0B";
  } else {
    stock.style.backgroundColor = "#EF4444";
  }
});

let purchases = document.querySelectorAll(".pur-status");

purchases.forEach((purchase) => {
  if (purchase.innerText === "Completed") {
    purchase.style.backgroundColor = "#22C55E";
  } else if (purchase.innerText === "Pending") {
    purchase.style.backgroundColor = "#F59E0B";
  } else {
    purchase.style.backgroundColor = "#EF4444";
  }
});

let pays = document.querySelectorAll(".pay-status span");

pays.forEach((pay) => {
  if (pay.innerText === "Paid") {
    pay.style.color = "#22C55E";
  } else if (pay.innerText === "Unpaid") {
    pay.style.color = "#F59E0B";
  } else {
    pay.style.color = "#EF4444";
  }
});

let userRoles = document.querySelectorAll(".user-role");

userRoles.forEach((role) => {
  role.classList.remove("admin", "manager", "staff");

  if (role.innerText === "Admin") {
    role.classList.add("admin");
    role.innerHTML = "<i class='fa-solid fa-crown'></i>Admin";
  } else if (role.innerText === "Manager") {
    role.classList.add("manager");
    role.innerHTML = "<i class='fa-solid fa-user-tie'></i>Manager";
  } else {
    role.classList.add("staff");
    role.innerHTML = "<i class='fa-solid fa-user'></i>Staff";
  }
});

let userStatus = document.querySelectorAll(".user-status");

userStatus.forEach((state) => {
  state.classList.remove("active", "inactive");

  if (state.innerText == " Active") {
    state.classList.add("active");
  } else {
    state.classList.add("inactive");
  }
});

let passToggles = document.querySelectorAll(".pass-toggle i");

passToggles.forEach((toggle) => {
  toggle.addEventListener("click", () => {
    let passToggleInput = toggle.previousElementSibling;

    if (passToggleInput.type == "password") {
      passToggleInput.type = "text";
      toggle.classList.remove("fa-regular", "fa-eye-slash");
      toggle.classList.add("fa-regular", "fa-eye");
    } else {
      passToggleInput.type = "password";
      toggle.classList.remove("fa-regular", "fa-eye");
      toggle.classList.add("fa-regular", "fa-eye-slash");
    }
  });
});

setTimeout(() => { document.querySelectorAll(".alert").forEach((alert) => { alert.style.display = "none"; }); }, 2000);


// let actions = document.querySelectorAll(".actions");

// actions.forEach((action) =>{

//   action.addEventListener("click", ()=>{
//     let actContainer = action.nextElementSibling;
//     actContainer.classList.toggle("show");
//   });

//   // window.onload = ()=>{
//   //   // actContainer.classList.;
//   // }
// });

let actionIcons = document.querySelectorAll(".actions>i");

actionIcons.forEach((icon) => {

  icon.addEventListener("click", () => {
    let actContainer = icon.nextElementSibling;
    let actionsDiv = icon.parentElement;
    // Close all action containers first
    actContainer.classList.toggle("show");
    actionsDiv.classList.toggle("active1");
    document.querySelectorAll(".action-container").forEach((container) => {
      if (container !== actContainer) {
        container.classList.remove("show");
        container.parentElement.classList.remove("active1");
      }
    });
    // Then toggle the clicked one

    // if (actContainer.classList.contains("show")) {
    //   actionsDiv.classList.add("active1");
    // } else {
    //   actionsDiv.classList.remove("active1");
    // }
  });
});

let deleteButtons = document.querySelectorAll(".action-delete");
const deleteModal = document.querySelector(".delete-box");
const deleteOverlay = document.querySelector(".overlay");
const deleteCancelBtn = document.querySelector(".delete-cancel");
const deleteConfirmBtn = document.querySelector(".delete-delete");

deleteButtons.forEach((button) => {
  button.addEventListener("click", (event) => {
    event.preventDefault();
    event.stopPropagation();

    // Dynamically find the data attribute that ends with 'Id'
    let entityId = null;
    let entityName = null;

    for (let key in button.dataset) {
      if (key.endsWith('Id')) {
        entityId = button.dataset[key];
        // Convert camelCase (e.g. customerId) to kebab-case (e.g. customer-id)
        entityName = key.replace('Id', '').replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
        break;
      }
    }

    if (!entityId || !entityName) return;

    const deleteIdInput = document.querySelector(`#delete-${entityName}-id`);
    if (deleteIdInput) {
      deleteIdInput.value = entityId;
    }

    if (deleteModal && deleteOverlay) {
      deleteModal.classList.add("show");
      deleteOverlay.classList.add("show");
    }

    const actContainer = button.closest(".action-container");
    if (actContainer) {
      actContainer.classList.remove("show");
      actContainer.parentElement.classList.remove("active1");
    }
  });
});

function closeDeleteModal() {
  if (deleteModal && deleteOverlay) {
    deleteModal.classList.remove("show");
    deleteOverlay.classList.remove("show");
  }
}

if (deleteOverlay) {
  deleteOverlay.addEventListener("click", closeDeleteModal);
}

if (deleteCancelBtn) {
  deleteCancelBtn.addEventListener("click", closeDeleteModal);
}

if (deleteConfirmBtn) {
  deleteConfirmBtn.addEventListener("click", () => {
    closeDeleteModal();
  });
}

// Close action containers when clicking outside
document.addEventListener("click", (e) => {
  if (!e.target.closest(".actions")) {
    document.querySelectorAll(".action-container").forEach((container) => {
      container.classList.remove("show");
      container.parentElement.classList.remove("active1");
    });
  }
});


// ============================================================
// GLOBAL TABLE PAGINATION
// Usage: add  data-paginate="5"  attribute to any <table>
//        and place  <div class="pagination-bar" data-for="TABLE_ID"></div>
//        after the table. The script below wires everything up.
// ============================================================
function paginateTable(tableId, pgBarId, rowsPerPage) {
  rowsPerPage = rowsPerPage || 8;
  const table = document.getElementById(tableId);
  if (!table) return;
  const tbody = table.querySelector("tbody");
  if (!tbody) return;
  const rows  = Array.from(tbody.querySelectorAll("tr"));
  const pgBar = document.getElementById(pgBarId);
  if (!pgBar) return;
  const total = Math.ceil(rows.length / rowsPerPage);

  function render(page) {
    rows.forEach(function(row, i) {
      row.style.display = (i >= (page - 1) * rowsPerPage && i < page * rowsPerPage) ? "" : "none";
    });
    pgBar.innerHTML = "";
    if (total <= 1) return;

    var prev = document.createElement("button");
    prev.textContent = "← Prev";
    prev.className   = "pg-btn" + (page === 1 ? " pg-disabled" : "");
    prev.disabled    = page === 1;
    prev.onclick     = function() { render(page - 1); };
    pgBar.appendChild(prev);

    var start = Math.max(1, page - 2);
    var end   = Math.min(total, page + 2);
    for (var p = start; p <= end; p++) {
      (function(p) {
        var btn = document.createElement("button");
        btn.textContent = p;
        btn.className   = "pg-btn" + (p === page ? " pg-active" : "");
        btn.onclick     = function() { render(p); };
        pgBar.appendChild(btn);
      })(p);
    }

    var next = document.createElement("button");
    next.textContent = "Next →";
    next.className   = "pg-btn" + (page === total ? " pg-disabled" : "");
    next.disabled    = page === total;
    next.onclick     = function() { render(page + 1); };
    pgBar.appendChild(next);

    var info = document.createElement("span");
    info.className   = "pg-info";
    info.textContent = "Page " + page + " of " + total;
    pgBar.appendChild(info);
  }
  render(1);
}

// Auto-init: wire up every table that has data-paginate attribute
document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll("table[data-paginate]").forEach(function(table) {
    var rpp    = parseInt(table.getAttribute("data-paginate")) || 8;
    var pgDiv  = document.querySelector(".pagination-bar[data-for='" + table.id + "']");
    if (table.id && pgDiv) {
      paginateTable(table.id, pgDiv.id, rpp);
    }
  });
});


