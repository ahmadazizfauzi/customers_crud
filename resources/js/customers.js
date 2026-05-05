let editingId = null;
let deleteId = null;
let alertTimeout = null;
let currentPage = 1;
let totalPages = 1;
let totalRecords = 0;
const perPage = 10;

function openAddModal() {
    editingId = null;
    document.getElementById("formTitle").textContent = "Add Customer";
    document.getElementById("customerForm").reset();
    document.getElementById("formModal").classList.remove("hidden");
    document.getElementById("formModal").classList.add("show");
}

function openEditModal(id, name, email, phone_number, address) {
    editingId = id;
    document.getElementById("formTitle").textContent = "Edit Customer";
    document.getElementById("name").value = name;
    document.getElementById("email").value = email;
    document.getElementById("phone_number").value = phone_number;
    document.getElementById("address").value = address;
    document.getElementById("formModal").classList.remove("hidden");
    document.getElementById("formModal").classList.add("show");
}

function closeModal() {
    document.getElementById("formModal").classList.add("hidden");
    document.getElementById("formModal").classList.remove("show");
    editingId = null;
}

function showAlert(title, message, type = "success") {
    const config = {
        title: title,
        html: message,
        icon: type === "success" ? "success" : "error",
        allowOutsideClick: false,
        allowEscapeKey: false,
        confirmButtonColor: type === "success" ? "#06b6d4" : "#dc2626",
        confirmButtonText: "OK",
        timer: type === "success" ? 5000 : 8000,
        timerProgressBar: true,
        background: "#1f2937",
        color: "#f3f4f6",
        didOpen: (modal) => {
            const titleEl = modal.querySelector(".swal2-title");
            if (titleEl) titleEl.style.color = "#f3f4f6";

            const htmlEl = modal.querySelector(".swal2-html-container");
            if (htmlEl) htmlEl.style.color = "#d1d5db";

            const iconEl = modal.querySelector(".swal2-icon");
            if (iconEl) {
                if (type === "success") {
                    iconEl.style.borderColor = "#10b981";
                    const circle = iconEl.querySelector(".swal2-icon-content");
                    if (circle) circle.style.color = "#10b981";
                }
            }

            if (type === "error") {
                const progressBar = modal.querySelector(
                    ".swal2-timer-progress-bar",
                );
                if (progressBar) {
                    progressBar.classList.add("swal2-timer-progress-bar-error");
                }
            }
        },
    };

    Swal.fire(config);
}

async function submitForm() {
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone_number = document.getElementById("phone_number").value.trim();
    const address = document.getElementById("address").value.trim();

    if (!name || !email || !phone_number) {
        showAlert(
            "Validation Error",
            "Name, Email, and Phone Number must be filled in",
            "error",
        );
        return;
    }

    try {
        const method = editingId ? "PUT" : "POST";
        const endpoint = editingId
            ? `/api/customers/${editingId}`
            : "/api/customers";

        console.log("Sending request:", {
            method,
            endpoint,
            data: {
                name,
                email,
                phone_number,
                address,
            },
        });

        const response = await fetch(endpoint, {
            method: method,
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                name,
                email,
                phone_number,
                address,
            }),
        });

        console.log("Response status:", response.status);
        const data = await response.json();
        console.log("Response data:", data);

        if (data.status === "success") {
            closeModal();
            showAlert(data.message, data.message, "success");
            setTimeout(() => loadCustomers(), 1000);
        } else {
            showAlert("Error", data.message || "An error occurred", "error");
        }
    } catch (error) {
        console.error("Fetch error:", error);
        showAlert(
            "❌ Error",
            "Failed to connect to server: " + error.message,
            "error",
        );
    }
}

async function deleteCustomer(id) {
    deleteId = id;
    document.getElementById("deleteConfirmModal").classList.remove("hidden");
    document.getElementById("deleteConfirmModal").classList.add("show");
}

function closeDeleteConfirmModal() {
    document.getElementById("deleteConfirmModal").classList.add("hidden");
    document.getElementById("deleteConfirmModal").classList.remove("show");
    deleteId = null;
}

async function confirmDelete() {
    if (!deleteId) return;

    try {
        const response = await fetch(`/api/customers/${deleteId}`, {
            method: "DELETE",
        });

        const data = await response.json();

        closeDeleteConfirmModal();

        if (data.status === "success") {
            showAlert(data.message, data.message, "success");
            setTimeout(() => loadCustomers(), 1000);
        } else {
            showAlert(
                "Error",
                data.message || "Failed to delete data",
                "error",
            );
        }
    } catch (error) {
        showAlert("Error", "Failed to delete: " + error.message, "error");
    }
}

async function loadCustomers(page = 1) {
    try {
        const response = await fetch(
            `/api/customers?limit=${perPage}&page=${page}`,
        );
        const data = await response.json();

        if (data.status === "success") {
            const customers = Array.isArray(data.data.data)
                ? data.data.data
                : data.data;
            const paginationInfo = data.data.current_page ? data.data : null;

            displayCustomers(customers);
            if (paginationInfo) {
                displayPagination(paginationInfo);
            }
        } else {
            showAlert("Error", data.message || "Failed to load data", "error");
        }
    } catch (error) {
        showAlert("Error", "Failed to load data: " + error.message, "error");
    }
}

function displayPagination(pagination) {
    currentPage = pagination.current_page;
    totalPages = pagination.last_page;
    totalRecords = pagination.total;

    document.getElementById("currentPage").textContent = currentPage;
    document.getElementById("totalPages").textContent = totalPages;
    document.getElementById("totalRecords").textContent = totalRecords;

    document.getElementById("prevBtn").disabled = currentPage === 1;
    document.getElementById("nextBtn").disabled = currentPage === totalPages;

    const paginationNumbers = document.getElementById("paginationNumbers");
    paginationNumbers.innerHTML = "";

    const startPage = Math.max(1, currentPage - 2);
    const endPage = Math.min(totalPages, currentPage + 2);

    if (startPage > 1) {
        paginationNumbers.innerHTML += `
            <button onclick="goToPage(1)" class="px-2 py-1 bg-gray-700 hover:bg-gray-600 text-white rounded text-sm transition">1</button>
        `;
        if (startPage > 2) {
            paginationNumbers.innerHTML += `<span class="px-2 py-1 text-gray-400">...</span>`;
        }
    }

    for (let i = startPage; i <= endPage; i++) {
        const isActive = i === currentPage;
        paginationNumbers.innerHTML += `
            <button onclick="goToPage(${i})" class="px-2 py-1 rounded text-sm transition ${isActive ? "bg-cyan-600 text-white font-bold" : "bg-gray-700 hover:bg-gray-600 text-white"}">
                ${i}
            </button>
        `;
    }

    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            paginationNumbers.innerHTML += `<span class="px-2 py-1 text-gray-400">...</span>`;
        }
        paginationNumbers.innerHTML += `
            <button onclick="goToPage(${totalPages})" class="px-2 py-1 bg-gray-700 hover:bg-gray-600 text-white rounded text-sm transition">${totalPages}</button>
        `;
    }
}

function previousPage() {
    if (currentPage > 1) {
        goToPage(currentPage - 1);
    }
}

function nextPage() {
    if (currentPage < totalPages) {
        goToPage(currentPage + 1);
    }
}

function goToPage(page) {
    loadCustomers(page);
}

function displayCustomers(customers) {
    const tableBody = document.getElementById("customersTableBody");

    if (!customers || customers.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="6" class="px-3 py-4 text-center text-gray-400">
                    <p class="text-sm font-medium">No customer data yet</p>
                    <p class="text-xs mt-1">Click the "Add Customer" button to add</p>
                </td>
            </tr>
        `;
        return;
    }

    tableBody.innerHTML = customers
        .map((customer) => {
            return `
            <tr class="border-b border-gray-700 hover:bg-gray-800/50 transition">
                <td class="px-3 py-2 text-xs font-medium">${customer.seq}</td>
                <td class="px-3 py-2 text-xs">${customer.name}</td>
                <td class="px-3 py-2 text-xs text-gray-300">${customer.email}</td>
                <td class="px-3 py-2 text-xs text-gray-300">${customer.phone_number}</td>
                <td class="px-3 py-2 text-xs text-gray-300 truncate max-w-xs">${customer.address || "-"}</td>
                <td class="px-3 py-2">
                    <div class="flex gap-1 flex-wrap">
                        <button onclick="openEditModal(${customer.id}, '${customer.name}', '${customer.email}', '${customer.phone_number}', '${customer.address || ""}')" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 hover:opacity-90 text-white text-xs rounded transition font-medium cursor-pointer">
                            ✏️ Edit
                        </button>
                        <button onclick="deleteCustomer(${customer.id})" class="px-2 py-1 bg-red-600 hover:bg-red-700 hover:opacity-90 text-white text-xs rounded transition font-medium cursor-pointer">
                            🗑️ Delete
                        </button>
                    </div>
                </td>
            </tr>
        `;
        })
        .join("");
}

Object.assign(window, {
    openAddModal,
    openEditModal,
    closeModal,
    submitForm,
    deleteCustomer,
    closeDeleteConfirmModal,
    confirmDelete,
    previousPage,
    nextPage,
    goToPage,
});

document.addEventListener("DOMContentLoaded", () => {
    loadCustomers();

    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");
    if (document.querySelector("main")) {
        document.querySelector("main").addEventListener("click", () => {
            if (sidebar && overlay && window.innerWidth <= 768) {
                sidebar.classList.add("-translate-x-full");
                overlay.style.display = "none";
            }
        });
    }
});
