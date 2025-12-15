<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventory - OC Brand (View Only)</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body { display:flex; min-height:100vh; background:#f5f5f5; }
.main-content { flex:1; padding:60px 40px 40px 40px; margin-left:250px; overflow-y:auto; transition:margin-left 0.3s; }
.container { background: #fff; padding: 25px 20px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
h1 { margin: 0 0 20px; font-size: 24px; font-weight: 600; text-align: center; color: #333; }

/* SEARCH */
.top-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; justify-content: flex-start; align-items: center; }
.search-input { flex: 1; padding: 8px 14px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); transition: 0.2s; }
.search-input:focus { border-color: #28a745; box-shadow: 0 0 5px rgba(40,167,69,0.3); outline: none; }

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

/* HIDE ACTION BUTTONS */
.action-btn { display: none; }
</style>
</head>
<body>

<?php include "sidebar.php" ?>

<div class="main-content">
    <div class="container">
        <h1>Inventory</h1>

        <!-- SEARCH -->
        <div class="top-bar">
            <input type="text" id="searchBar" class="search-input" placeholder="Search product...">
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
            </tr>
        </table>
    </div>
</div>

<script>
let products = [
    { brand:"OC Brand", name:"Ocean Breeze Perfume", category:"Perfumes", price:350, quantity:10, image:"https://i.ebayimg.com/images/g/9FgAAOSwi9Nm2GJ-/s-l1200.jpg" },
    { brand:"OC Brand", name:"Classic White Shirt", category:"Shirts", price:199, quantity:25, image:"https://us.kowtowclothing.com/cdn/shop/products/oversized_boxy_tee-white-grid-01copy.jpg?v=1754281192&width=1946" },
    { brand:"OC Brand", name:"Blue Denim Shorts", category:"Shorts", price:250, quantity:15, image:"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ182v7ey0Qpt42cKpy82VlrzzSqQaNcKtN4Q&s" },
    { brand:"OC Brand", name:"Black Baseball Cap", category:"Caps", price:150, quantity:30, image:"https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/026397/01/fnd/PHL/fmt/png/PUMA-Class-Baseball-Cap" }
];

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
        </tr>
    `;

    products.forEach((p) => {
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
                </tr>
            `;
        }
    });
}

document.getElementById("categoryFilter").addEventListener("change", loadTable);
document.getElementById("searchBar").addEventListener("keyup", loadTable);
loadTable();
</script>
</body>
</html>
