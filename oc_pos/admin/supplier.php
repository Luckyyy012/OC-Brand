<!DOCTYPE html>
<html lang="en">
<head>

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

$pageTitle = ucfirst(str_replace('_', ' ', $currentPage));
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Suppliers - OC Brand</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
body { display:flex; min-height:100vh; background:#f4f6f9; }

/* MAIN CONTENT */
.main-content { flex:1; padding:50px; margin-left:250px; }

/* CARD */
.container {
    background:#fff;
    padding:25px;
    border-radius:14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

/* TITLE */
h1 {
    margin-bottom:20px;
    font-size:26px;
    font-weight:600;
    color:#222;
    text-align:left;
}

/* TOP BAR */
.top-bar {
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    margin-bottom:15px;
    gap:10px;
}

.search-input {
    width:260px;
    padding:8px 14px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

.add-btn {
    background:#28a745;
    padding:8px 16px;
    border:none;
    border-radius:8px;
    color:#fff;
    font-size:14px;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:6px;
}
.add-btn:hover { background:#218838; }

/* TABLE */
table {
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}

th {
    background:#333;
    color:#fff;
    padding:10px;
    text-align:left;
    font-weight:500;
}

td {
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:left;
}

tr:hover td { background:#f5faff; }

/* STATUS PILL */
.status-pill {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-active {
    background:#e6f8ec;
    color:#1f7a3e;
    border:1px solid #1f7a3e;
}

.status-inactive {
    background:#ffe7e7;
    color:#c62828;
    border:1px solid #c62828;
}

/* ACTION BUTTONS */
.edit-btn, .delete-btn {
    padding:5px 10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:12px;
}
.edit-btn { background:#007bff; color:#fff; }
.edit-btn:hover { background:#0056b3; }
.delete-btn { background:#dc3545; color:#fff; }
.delete-btn:hover { background:#b02a37; }

/* PAGINATION */
.pagination {
    display:flex;
    justify-content:flex-end;
    margin-top:15px;
    gap:8px;
}
.page-btn {
    padding:6px 12px;
    border-radius:6px;
    border:1px solid #ccc;
    background:#fff;
    cursor:pointer;
    font-size:13px;
}
.page-btn:hover { background:#f0f0f0; }

/* MODAL */
.modal {
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.35);
    backdrop-filter: blur(3px);
    display:none;
    justify-content:center;
    align-items:center;
}
.modal-content {
    width:350px;
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 16px rgba(0,0,0,0.25);
    animation: popUp 0.25s ease-out;
}
@keyframes popUp {
    0% { transform:translateY(20px); opacity:0; }
    100% { transform:translateY(0); opacity:1; }
}

.modal-content h3 {
    margin-bottom:10px;
    color:#222;
    text-align:left;
}

input, select {
    width:100%;
    padding:8px 12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:10px;
    font-size:14px;
}
.close {
    float:right;
    font-size:20px;
    color:#d00000;
    cursor:pointer;
}
.modal .save-btn {
    width:100%;
    background:#28a745;
    border:none;
    padding:8px;
    border-radius:8px;
    color:#fff;
    cursor:pointer;
}
.modal .save-btn:hover { background:#218838; }

</style>
</head>

<body>

<?php include "sidebar.php" ?>

<div class="main-content">
    <div class="container">
        <h1>Manage Suppliers</h1>

        <div class="top-bar">
            <input type="text" id="searchBar" class="search-input" placeholder="Search supplier...">
            <button class="add-btn" onclick="openModal()"><i class="fa fa-plus"></i> Add Supplier</button>
        </div>

        <table id="supplierTable">
            <tr>
                <th>Supplier Name</th>
                <th>Contact Person</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </table>

        <div class="pagination">
            <button class="page-btn" onclick="prevPage()">Prev</button>
            <button class="page-btn" onclick="nextPage()">Next</button>
        </div>
    </div>
</div>

<!-- ADD / EDIT MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">×</span>
        <h3 id="modalTitle">Add Supplier</h3>

        <input type="text" id="sname" placeholder="Supplier Name">
        <input type="text" id="sperson" placeholder="Contact Person">
        <input type="email" id="semail" placeholder="Email">
        <input type="text" id="sphone" placeholder="Phone Number">

        <select id="sstatus">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>

        <button class="save-btn" onclick="saveSupplier()">Save</button>
    </div>
</div>

<script>
let suppliers = [
    { name:"Alpha Supplies", person:"Juan Dela Cruz", email:"alpha@gmail.com", phone:"09123456789", status:"Active" },
    { name:"Beta Trading", person:"Maria Santos", email:"beta@gmail.com", phone:"09987654321", status:"Inactive" },
    { name:"Cebu Industrial", person:"Marco Reyes", email:"cebu.ind@gmail.com", phone:"09091231234", status:"Active" },
];

let editIndex = null;
let currentPage = 1;
let rowsPerPage = 10;

function loadTable() {
    const table = document.getElementById("supplierTable");
    const search = document.getElementById("searchBar").value.toLowerCase();

    table.innerHTML = `
        <tr>
            <th>Supplier Name</th>
            <th>Contact Person</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    `;

    let filtered = suppliers.filter(s =>
        s.name.toLowerCase().includes(search) ||
        s.person.toLowerCase().includes(search)
    );

    let start = (currentPage - 1) * rowsPerPage;
    let end = start + rowsPerPage;

    filtered.slice(start, end).forEach((s, index) => {
        table.innerHTML += `
            <tr>
                <td>${s.name}</td>
                <td>${s.person}</td>
                <td>${s.email}</td>
                <td>${s.phone}</td>

                <td>
                    <span class="status-pill ${s.status === 'Active' ? 'status-active' : 'status-inactive'}">
                        ${s.status}
                    </span>
                </td>

                <td>
                    <button class="edit-btn" onclick="openEdit(${start + index})"><i class="fa fa-edit"></i></button>
                    <button class="delete-btn" onclick="deleteSupplier(${start + index})"><i class="fa fa-trash"></i></button>
                </td>
            </tr>
        `;
    });
}

function openModal() {
    editIndex = null;
    document.getElementById("modalTitle").innerText = "Add Supplier";
    document.getElementById("sname").value = "";
    document.getElementById("sperson").value = "";
    document.getElementById("semail").value = "";
    document.getElementById("sphone").value = "";
    document.getElementById("sstatus").value = "Active";
    document.getElementById("modal").style.display = "flex";
}

function openEdit(index) {
    editIndex = index;
    const s = suppliers[index];

    document.getElementById("modalTitle").innerText = "Edit Supplier";
    document.getElementById("sname").value = s.name;
    document.getElementById("sperson").value = s.person;
    document.getElementById("semail").value = s.email;
    document.getElementById("sphone").value = s.phone;
    document.getElementById("sstatus").value = s.status;

    document.getElementById("modal").style.display = "flex";
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
}

function saveSupplier() {
    let data = {
        name: document.getElementById("sname").value,
        person: document.getElementById("sperson").value,
        email: document.getElementById("semail").value,
        phone: document.getElementById("sphone").value,
        status: document.getElementById("sstatus").value
    };

    if (editIndex === null) {
        suppliers.push(data);
    } else {
        suppliers[editIndex] = data;
    }

    closeModal();
    loadTable();
}

function deleteSupplier(index) {
    suppliers.splice(index, 1);
    loadTable();
}

function nextPage() {
    currentPage++;
    loadTable();
}
function prevPage() {
    if (currentPage > 1) currentPage--;
    loadTable();
}

document.getElementById("searchBar").addEventListener("keyup", loadTable);

loadTable();
</script>

</body>
</html>
