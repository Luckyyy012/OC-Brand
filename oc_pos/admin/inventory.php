<!DOCTYPE html>
<html lang="en">

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

$pageTitle = ucfirst(str_replace('_', ' ', $currentPage));
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory - OC Brand</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }
body { display:flex; min-height:100vh; background:#f5f5f5; }
.main-content { flex:1; padding:60px 40px 40px 40px; margin-left:250px; overflow-y:auto; transition:margin-left 0.3s; }
.container { background: #fff; padding: 25px 20px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h1 { margin: 0 0 20px; font-size: 24px; font-weight: 600; text-align: center; color: #333; }

/* SEARCH & ADD */
.top-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; justify-content: space-between; align-items: center; }
.search-add-wrapper { display: flex; gap: 10px; flex: 1; min-width: 250px; }
.search-input { flex: 1; padding: 8px 14px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: 0.2s; }
.search-input:focus { border-color: #28a745; box-shadow: 0 0 5px rgba(40,167,69,0.3); outline: none; }
.add-btn { padding: 0 16px; height: 36px; font-size: 14px; background: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
.add-btn i { margin-right: 6px; }
.add-btn:hover { background: #218838; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }

/* FILTER */
.filter-bar { display: flex; gap: 10px; margin-bottom: 15px; }
.category-select { padding: 6px 12px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; height: 36px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.08); }

/* TABLE */
table { width: 100%; border-collapse: collapse; font-size: 13px; }
th, td { padding: 8px; text-align: center; border-bottom: 1px solid #eee; }
th { background: #333; color: white; font-weight: 500; position: sticky; top: 0; }
tr:nth-child(even) td { background: #fafafa; }
tr:hover td { background: #eef6ff; }
td img { width: 50px; height: 50px; border-radius: 6px; object-fit: cover; }
.low-stock { background-color: #ffe6e6 !important; }
.low-stock-label { color: #cc0000; font-weight: bold; }

/* ACTION BUTTONS */
.edit-btn, .restock-btn { padding: 4px 8px; font-size: 12px; border: none; border-radius: 6px; cursor: pointer; transition: 0.2s; margin: 0 2px; }
.edit-btn { background: #007bff; color: white; }
.edit-btn:hover { background: #0056b3; }
.restock-btn { background: #ffc107; color: #333; }
.restock-btn:hover { background: #e0a800; }

/* MODAL */
.modal { background: rgba(0,0,0,0.4); position: fixed; top: 0; left: 0; width: 100%; height: 100%; display: none; justify-content: center; align-items: center; }
.modal-content { background: #fff; width: 320px; padding: 15px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
input, select { width: 100%; padding: 6px 10px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; font-size: 13px; height: 30px; }
.close { float: right; font-size: 18px; cursor: pointer; color: #cc0000; }
.modal .add-btn { height: 32px; font-size: 13px; padding: 0 12px; }
</style>
</head>
<body>

<?php include "sidebar.php" ?>

<div class="main-content">
    <div class="container">
        <h1>Inventory</h1>

        <!-- SEARCH & ADD -->
        <div class="top-bar">
            <div class="search-add-wrapper">
                <input type="text" id="searchBar" class="search-input" placeholder="Search product...">
                <button class="add-btn" onclick="openModal()"><i class="fa fa-plus"></i> Add</button>
            </div>
        </div>

        <!-- CATEGORY FILTER -->
        <div class="filter-bar">
            <select class="category-select" id="categoryFilter">
                <option value="All">All Categories</option>
                <option value="Perfumes">Perfumes</option>
                <option value="Shirts">Shirts</option>
                <option value="Shorts">Shorts</option>
                <option value="Caps">Caps</option>
            </select>
        </div>

        <!-- TABLE -->
        <table id="productTable">
            <tr>
                <th>Image</th>
                <th>Brand</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price (₱)</th>
                <th>Stocks</th>
                <th>Action</th>
            </tr>
        </table>
    </div>
</div>

<!-- ADD MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">X</span>
        <h3>Add Product</h3>
        <input type="text" id="pname" placeholder="Product Name">
        <select id="pcategory">
            <option value="Perfumes">Perfumes</option>
            <option value="Shirts">Shirts</option>
            <option value="Shorts">Shorts</option>
            <option value="Caps">Caps</option>
        </select>
        <input type="number" id="pprice" placeholder="Price">
        <input type="number" id="pqty" placeholder="Stocks">
        <input type="text" id="pimage" placeholder="Image URL">
        <button class="add-btn" onclick="addProduct()">Save</button>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <span class="close" onclick="closeEditModal()">X</span>
        <h3>Edit Product</h3>
        <input type="text" id="editName" placeholder="Product Name">
        <input type="number" id="editPrice" placeholder="Price">
        <input type="number" id="editQty" placeholder="Stocks">
        <button class="add-btn" onclick="saveEdit()">Save Changes</button>
    </div>
</div>

<script>
let products = [
    { brand:"OC Brand", name:"Ocean Breeze Perfume", category:"Perfumes", price:350, quantity:10, image:"https://i.ebayimg.com/images/g/9FgAAOSwi9Nm2GJ-/s-l1200.jpg" },
    { brand:"OC Brand", name:"Classic White Shirt", category:"Shirts", price:199, quantity:25, image:"https://us.kowtowclothing.com/cdn/shop/products/oversized_boxy_tee-white-grid-01copy.jpg?v=1754281192&width=1946" },
    { brand:"OC Brand", name:"Blue Denim Shorts", category:"Shorts", price:250, quantity:15, image:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ182v7ey0Qpt42cKpy82VlrzzSqQaNcKtN4Q&s" },
    { brand:"OC Brand", name:"Black Baseball Cap", category:"Caps", price:150, quantity:30, image:"https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/026397/01/fnd/PHL/fmt/png/PUMA-Class-Baseball-Cap" }
];

let editIndex = null;

function loadTable() {
    const table = document.getElementById("productTable");
    const category = document.getElementById("categoryFilter").value;
    const search = document.getElementById("searchBar").value.toLowerCase();

    table.innerHTML = `
        <tr>
            <th>Image</th>
            <th>Brand</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₱)</th>
            <th>Stocks</th>
            <th>Action</th>
        </tr>
    `;

    products.forEach((p, index) => {
        if ((category === "All" || p.category === category) &&
            (p.name.toLowerCase().includes(search) || p.brand.toLowerCase().includes(search))) {
            
            const lowStockClass = p.quantity < 10 ? "low-stock" : "";
            const stockDisplay = p.quantity < 10 ? `${p.quantity} <span class="low-stock-label">Low Stock</span>` : p.quantity;

            table.innerHTML += `
                <tr class="${lowStockClass}">
                    <td><img src="${p.image}"></td>
                    <td>${p.brand}</td>
                    <td>${p.name}</td>
                    <td>${p.category}</td>
                    <td>${p.price.toFixed(2)}</td>
                    <td>${stockDisplay}</td>
                    <td>
                        <button class="edit-btn" onclick="openEditModal(${index})"><i class="fa fa-edit"></i></button>
                        <button class="restock-btn" onclick="restockProduct(${index})"><i class="fa fa-plus"></i></button>
                        <button class="restock-btn" onclick="reduceStock(${index})"><i class="fa fa-minus"></i></button>
                    </td>
                </tr>
            `;
        }
    });
}

function openModal() { document.getElementById("modal").style.display = "flex"; }
function closeModal() { document.getElementById("modal").style.display = "none"; }

function openEditModal(index) {
    editIndex = index;
    document.getElementById("editName").value = products[index].name;
    document.getElementById("editPrice").value = products[index].price;
    document.getElementById("editQty").value = products[index].quantity;
    document.getElementById("editModal").style.display = "flex";
}
function closeEditModal() { document.getElementById("editModal").style.display = "none"; }

function addProduct() {
    products.push({
        brand: "OC Brand",
        name: document.getElementById("pname").value,
        category: document.getElementById("pcategory").value,
        price: parseFloat(document.getElementById("pprice").value),
        quantity: parseInt(document.getElementById("pqty").value),
        image: document.getElementById("pimage").value
    });
    closeModal();
    loadTable();
}

function saveEdit() {
    products[editIndex].name = document.getElementById("editName").value;
    products[editIndex].price = parseFloat(document.getElementById("editPrice").value);
    products[editIndex].quantity = parseInt(document.getElementById("editQty").value);
    closeEditModal();
    loadTable();
}

function restockProduct(index) {
    products[index].quantity += 1;
    loadTable();
}

function reduceStock(index) {
    if(products[index].quantity > 0) products[index].quantity -= 1;
    loadTable();
}

document.getElementById("categoryFilter").addEventListener("change", loadTable);
document.getElementById("searchBar").addEventListener("keyup", loadTable);
loadTable();
</script>
</body>
</html>
