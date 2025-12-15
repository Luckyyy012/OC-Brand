<?php
require_once "../db.php";

$sql = "
    SELECT id, account_id, role, fname, mname, lname, address, contact, photo
    FROM accounts
    ORDER BY id DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

$pageTitle = ucfirst(str_replace('_', ' ', $currentPage));
?>

<meta charset="UTF-8">
<title>Accounts | OC Brand</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
/* =====================
   THEME
===================== */
:root{
    --primary:#16a34a;
    --primary-dark:#15803d;
    --bg:#f8fafc;
    --card:#ffffff;
    --text:#1f2937;
    --muted:#6b7280;
    --border:#e5e7eb;
    --radius:16px;
}

/* =====================
   BASE
===================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body{
    background:var(--bg);
    display:flex;
    min-height:100vh;
    color:var(--text);
}

.content{
    flex:1;
    margin-left:250px;
    padding:48px;
}

.flex-container{
    display:flex;
    gap:28px;
    align-items:flex-start;
}

/* =====================
   CARDS
===================== */
.form-container,
.table-container{
    background:var(--card);
    padding:32px;
    border-radius:var(--radius);
    box-shadow:
        0 10px 30px rgba(0,0,0,.05),
        0 2px 8px rgba(0,0,0,.04);
}

.form-container{flex:1}
.table-container{flex:2}

/* =====================
   HEADINGS
===================== */
h2{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

/* =====================
   FORMS
===================== */
input,
select{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1px solid var(--border);
    font-size:14px;
    margin-bottom:12px;
    transition:.2s;
}

input:focus,
select:focus{
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(22,163,74,.15);
}

.account-id-box{
    display:flex;
    gap:10px;
}

button{
    border:none;
    padding:12px;
    border-radius:12px;
    font-weight:500;
    cursor:pointer;
    transition:.2s;
}

button.primary{
    background:var(--primary);
    color:#fff;
}

button.primary:hover{
    background:var(--primary-dark);
}

button.secondary{
    background:#f1f5f9;
}

button:disabled{
    opacity:.5;
    cursor:not-allowed;
}

#preview{
    width:72px;
    height:72px;
    border-radius:14px;
    object-fit:cover;
    border:1px solid var(--border);
    display:none;
    margin-bottom:12px;
}

/* =====================
   TABLE CONTROLS
===================== */
.table-controls{
    display:flex;
    gap:12px;
    margin-bottom:18px;
}

/* =====================
   TABLE
===================== */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

thead th{
    background:#111827;
    color:#fff;
    padding:12px;
    font-size:13px;
}

tbody tr{
    background:#fff;
    border-radius:14px;
    transition:.2s;
}

tbody tr:hover{
    background:#f9fafb;
}

th,td{
    padding:12px;
    text-align:center;
    font-size:13px;
}

td img{
    width:44px;
    height:44px;
    border-radius:12px;
    object-fit:cover;
}

/* =====================
   BADGES
===================== */
.role-badge{
    padding:5px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.role-admin{
    background:#ffedd5;
    color:#9a3412;
}

.role-cashier{
    background:#dbeafe;
    color:#1e40af;
}

/* =====================
   ACTION BUTTONS
===================== */
.actions{
    display:flex;
    justify-content:center;
    gap:10px;
}

.action-btn{
    width:36px;
    height:36px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    cursor:pointer;
    transition:.2s;
}

.action-btn:hover{
    transform:scale(1.05);
}

.action-edit{
    background:#e0f2fe;
    color:#0369a1;
}

.action-delete{
    background:#fee2e2;
    color:#991b1b;
}

/* =====================
   PAGINATION
===================== */
.pagination{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:14px;
    margin-top:18px;
}

.pagination button{
    padding:8px 18px;
    border-radius:10px;
    background:#f1f5f9;
    font-size:13px;
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="content">
<div class="flex-container">

<!-- FORM -->
<div class="form-container">
<h2 id="formTitle">Create Account</h2>

<form id="accountForm" enctype="multipart/form-data">

<input type="hidden" id="edit_id" name="id">

<select name="role" id="role" onchange="generateAccountId()" required>
    <option value="cashier">Cashier</option>
    <option value="admin">Admin</option>
</select>

<div class="account-id-box">
    <input type="text" id="account_id" name="account_id" readonly required>
    <button type="button" class="secondary" onclick="generateAccountId()" id="regenBtn">
        <i class="fa fa-rotate"></i>
    </button>
</div>

<input type="text" name="fname" placeholder="First Name" required>
<input type="text" name="mname" placeholder="Middle Name">
<input type="text" name="lname" placeholder="Last Name" required>
<input type="text" name="address" placeholder="Address" >
<input type="text" name="contact" placeholder="Contact" >
<input type="password" name="password" placeholder="Password">
<input type="file" name="photo" accept="image/*">

<img id="preview">

<button type="submit" class="primary" id="submitBtn">
    <i class="fa fa-user-plus"></i> Create Account
</button>

</form>
</div>

<!-- TABLE -->
<div class="table-container">
<h2>Accounts List</h2>

<div class="table-controls">
    <input type="text" id="searchInput" placeholder="🔍 Search account">
    <select id="roleFilter">
        <option value="">All Roles</option>
        <option value="admin">Admin</option>
        <option value="cashier">Cashier</option>
    </select>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Role</th>
    <th>Photo</th>
    <th>Full Name</th>
    <th>Address</th>
    <th>Contact</th>
    <th>Actions</th>
</tr>
</thead>

<tbody id="tableBody">
<?php while($row = $result->fetch_assoc()): 
$fullName = trim($row['fname'].' '.($row['mname']?$row['mname'].' ':'').$row['lname']);
?>
<tr data-role="<?= $row['role'] ?>">
<td><?= htmlspecialchars($row['account_id']) ?></td>
<td><span class="role-badge role-<?= $row['role'] ?>"><?= ucfirst($row['role']) ?></span></td>
<td><img src="../uploads/<?= htmlspecialchars($row['photo']) ?>"></td>
<td><?= htmlspecialchars($fullName) ?></td>
<td><?= htmlspecialchars($row['address']) ?></td>
<td><?= htmlspecialchars($row['contact']) ?></td>
<td>
<div class="actions">
<div class="action-btn action-edit"
onclick="editAccount(
<?= (int)$row['id'] ?>,
'<?= htmlspecialchars($row['account_id']) ?>',
'<?= $row['role'] ?>',
'<?= htmlspecialchars($row['fname']) ?>',
'<?= htmlspecialchars($row['mname']) ?>',
'<?= htmlspecialchars($row['lname']) ?>',
'<?= htmlspecialchars($row['address']) ?>',
'<?= htmlspecialchars($row['contact']) ?>'
)">
<i class="fa fa-pen"></i>
</div>

<div class="action-btn action-delete" onclick="deleteAccount(<?= $row['id'] ?>)">
<i class="fa fa-trash"></i>
</div>
</div>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div class="pagination">
<button onclick="prevPage()">Prev</button>
<span id="pageInfo"></span>
<button onclick="nextPage()">Next</button>
</div>

</div>
</div>
</div>

<!-- YOUR EXISTING JS (UNCHANGED) -->
<!-- Pagination, generateAccountId, editAccount, deleteAccount, submit logic -->
<!-- Keep your scripts exactly as you already have them -->

<script>
let currentPage = 1;
const rowsPerPage = 8;

const searchInput = document.getElementById("searchInput");
const roleFilter  = document.getElementById("roleFilter");
const rows        = [...document.querySelectorAll("#tableBody tr")];
const pageInfo    = document.getElementById("pageInfo");

function applyFilters(){
    const search = searchInput.value.toLowerCase();
    const role   = roleFilter.value;

    return rows.filter(row=>{
        const text = row.innerText.toLowerCase();
        return text.includes(search) && (!role || row.dataset.role === role);
    });
}

function renderTable(){
    rows.forEach(r=>r.style.display="none");
    const filtered = applyFilters();

    const start = (currentPage-1)*rowsPerPage;
    const end   = start + rowsPerPage;

    filtered.slice(start,end).forEach(r=>r.style.display="");

    const pages = Math.max(1,Math.ceil(filtered.length/rowsPerPage));
    pageInfo.textContent = `Page ${currentPage} of ${pages}`;
}

function nextPage(){currentPage++;renderTable()}
function prevPage(){if(currentPage>1)currentPage--;renderTable()}

searchInput.oninput = ()=>{currentPage=1;renderTable()};
roleFilter.onchange = ()=>{currentPage=1;renderTable()};

renderTable();
</script>

<script>
/* =========================
   GENERATE ACCOUNT ID
========================= */
function generateAccountId() {
    // Do not regenerate when editing
    if (document.getElementById("edit_id").value) return;

    const role = document.getElementById("role").value;
    const prefix = role === "admin" ? "A" : "C";
    const random = Math.floor(10000 + Math.random() * 90000);

    document.getElementById("account_id").value = prefix + random;
}

/* =========================
   EDIT ACCOUNT (FILL FORM)
========================= */
function editAccount(id, accountId, role, fname, mname, lname, address, contact) {
    document.getElementById("edit_id").value = id;
    document.getElementById("role").value = role;
    document.getElementById("account_id").value = accountId;

    document.querySelector('[name="fname"]').value = fname;
    document.querySelector('[name="mname"]').value = mname || "";
    document.querySelector('[name="lname"]').value = lname;
    document.querySelector('[name="address"]').value = address;
    document.querySelector('[name="contact"]').value = contact;

    document.getElementById("formTitle").innerText = "Edit Account";
    document.getElementById("submitBtn").innerHTML =
        '<i class="fa fa-save"></i> Update Account';

    // Disable regenerate button if exists
    const regenBtn = document.getElementById("regenBtn");
    if (regenBtn) regenBtn.disabled = true;

    window.scrollTo({ top: 0, behavior: "smooth" });
}

/* =========================
   DELETE ACCOUNT
========================= */
function deleteAccount(id) {
    Swal.fire({
        title: "Delete this account?",
        text: "This action cannot be undone",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#dc2626",
        cancelButtonColor: "#6b7280",
        confirmButtonText: "Yes, delete it"
    }).then(async (result) => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("action", "delete");
        formData.append("id", id);

        const res = await fetch("functions/save_account.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.status === "success") {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                title: data.message,
                showConfirmButton: false,
                timer: 2000
            });

            setTimeout(() => location.reload(), 1500);
        } else {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "error",
                title: data.message,
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
}
</script>

<script>
/* =========================
   SWEETALERT TOAST
========================= */
const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2500,
    timerProgressBar: true
});

/* =========================
   FORM SUBMIT (CREATE / EDIT)
========================= */
document.getElementById("accountForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    try {
        const res = await fetch("functions/save_account.php", {
            method: "POST",
            body: formData
        });

        const data = await res.json();

        if (data.status === "success") {
            Toast.fire({
                icon: "success",
                title: "Account saved successfully"
            });

            setTimeout(() => {
                window.location.href = "account.php";
            }, 1500);

        } else {
            Toast.fire({
                icon: "error",
                title: data.message || "Something went wrong"
            });
        }

    } catch (err) {
        Toast.fire({
            icon: "error",
            title: "Server error"
        });
    }
});
</script>


</body>
</html>
