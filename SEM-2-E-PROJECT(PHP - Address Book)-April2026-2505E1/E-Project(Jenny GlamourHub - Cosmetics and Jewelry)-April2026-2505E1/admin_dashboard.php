<?php
include 'includes/config.php';
include 'includes/functions.php';

// Check authentication if not logged in, redirect to login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Dashboard | Jenny's GlamourHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #e8ddcf;
            color: #2c2b28;
            overflow-x: hidden;
        }

        :root {
            --banner-green: #2d4c3e;
            --banner-camel: #b89463;
            --banner-sand: #e8ddcf;
            --text-dark: #2c2b28;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .navbar {
            background: var(--banner-green);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo h1 {
            font-size: 1.6rem;
            color: white;
            letter-spacing: -0.5px;
        }

        .logo h1 i {
            color: var(--banner-camel);
            margin-right: 8px;
        }

        .logo p {
            font-size: 0.7rem;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .admin-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 18px;
            border-radius: 60px;
            font-weight: 500;
            color: white;
        }

        .logout-btn {
            background: var(--banner-camel);
            padding: 8px 20px;
            border-radius: 60px;
            color: white;
            text-decoration: none;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: white;
            color: var(--banner-green);
            transform: translateY(-2px);
        }

        .main-bg {
            background-image: url('image/adminpanel.png');
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            background-attachment: fixed;
            padding: 2rem 0;
            min-height: calc(100vh - 140px);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(232, 221, 207, 0.8);
            backdrop-filter: blur(3px);
            border-radius: 28px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid #b89463;
            box-shadow: 0 8px 32px rgba(184, 148, 99, 0.2);
        }

        .stat-card i {
            font-size: 2rem;
            color: var(--banner-camel);
        }

        .stat-card h3 {
            font-size: 1.8rem;
            margin: 0.5rem 0;
        }

        .section {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(3px);
            border-radius: 32px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            border-left: 4px solid var(--banner-camel);
            padding-left: 1rem;
            font-weight: 600;
            color: #1e2a2a;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
        }

        .admin-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
        }

        .admin-btn {
            background: #2d4c3e;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 60px;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .admin-btn:hover {
            background: var(--banner-camel);
            transform: translateY(-2px);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #1e2a2a;
            text-shadow: 0 1px 1px rgba(255, 255, 255, 0.2);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 60px;
            font-family: inherit;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(3px);
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            background: rgba(255, 255, 255, 0.95);
            outline: none;
            box-shadow: 0 0 0 2px var(--banner-camel);
        }

        .result-box {
            background: rgba(232, 221, 207, 0.8);
            border-radius: 28px;
            padding: 1.2rem;
            margin-top: 1rem;
            border: 1px solid #b89463;
            box-shadow: 0 8px 32px rgba(184, 148, 99, 0.2);
        }

        .result-box h3 {
            color: #2d4c3e;
            text-shadow: none;
            margin-bottom: 1rem;
        }

        .result-box .form-group label {
            color: #2d4c3e;
            text-shadow: none;
        }

        .result-box .form-group input,
        .result-box .form-group select,
        .result-box .form-group textarea {
            background: white;
            border: none;
            border-radius: 60px;
            padding: 10px 16px;
        }

        .result-box button {
            background: #2d4c3e;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 60px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 0.5rem;
        }

        .result-box button:hover {
            background: #b89463;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 20px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        th {
            background: var(--banner-green);
            color: white;
        }

        .delete-btn,
        .edit-btn {
            background: #c0392b;
            border: none;
            padding: 5px 12px;
            border-radius: 30px;
            color: white;
            cursor: pointer;
        }

        .edit-btn {
            background: #f39c12;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 30px;
            display: none;
        }

        .success {
            background: #2e7d64;
            color: white;
        }

        .error {
            background: #c0392b;
            color: white;
        }

        footer {
            background: var(--banner-green);
            color: #cbd5e1;
            padding: 3rem 2rem 1.5rem;
            margin-top: 0;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-col h3 {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }

        .footer-col h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--banner-camel);
        }

        .footer-col p,
        .footer-col ul {
            margin: 0.5rem 0;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.3rem;
        }

        .footer-col ul li a {
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-col ul li a:hover {
            color: var(--banner-camel);
            padding-left: 5px;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            transition: 0.2s;
        }

        .social-icons a:hover {
            background: var(--banner-camel);
            color: var(--banner-green);
            transform: translateY(-3px);
        }

        .member-list {
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .member-list li {
            margin-bottom: 0.25rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
        }

        .footer-bottom .designer-names {
            margin-top: 0.3rem;
            font-weight: 500;
        }

        @media (max-width: 900px) {
            .footer-container {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }
        }


        select {
            appearance: none;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%236b6b6b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
        }

        .update-select {
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .update-select select {
            background: white;
            border: 1px solid #d4c4b0;
            border-radius: 60px;
            padding: 10px 20px;
            width: 100%;
            font-family: inherit;
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 1200;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 28px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            position: relative;
            animation: scaleIn 0.2s ease;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="nav-container">
            <div class="logo">
                <h1><i class="fas fa-spa"></i> Jenny's GlamourHub</h1>
                <p>Administration Panel</p>
            </div>
            <div class="nav-links" style="display: flex; align-items: center; gap: 1rem;">
                <span class="admin-badge"><i class="fas fa-user-shield"></i> Admin</span>
                <a href="javascript:void(0);" class="logout-btn" onclick="openLogoutModal()"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
    <div class="main-bg">
        <div class="container">
            <div class="stats" id="statsContainer"></div>
            <div class="section">
                <div class="section-title"><i class="fas fa-tools"></i> Management Tools</div>
                <div class="admin-buttons">
                    <button class="admin-btn" onclick="showAddCategory()"><i class="fas fa-folder-plus"></i> Add Category</button>
                    <button class="admin-btn" onclick="showDeleteCategory()"><i class="fas fa-folder-minus"></i> Delete Category</button>
                    <button class="admin-btn" onclick="showAddProduct()"><i class="fas fa-cart-plus"></i> Add Product</button>
                    <button class="admin-btn" onclick="showUpdateProduct()"><i class="fas fa-edit"></i> Update Product</button>
                    <button class="admin-btn" onclick="showDeleteProduct()"><i class="fas fa-trash-alt"></i> Delete Product</button>
                    <button class="admin-btn" onclick="backupDatabase()"><i class="fas fa-database"></i> Backup DB</button>
                    <button class="admin-btn" onclick="showTopProducts()"><i class="fas fa-chart-line"></i> Top 10 Products</button>
                    <button class="admin-btn" onclick="showTopClients()"><i class="fas fa-trophy"></i> Top 10 Clients</button>
                </div>
                <div id="adminResult"></div>
            </div>
        </div>
    </div>
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>Jenny's GlamourHub</h3>
                <p>Premium cosmetics & imitation jewelry.<br>Elegance delivered to your door.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#products">Shop Now</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns & Exchanges</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p><i class="fas fa-phone-alt"></i> +1 234 567 890</p>
                <p><i class="fas fa-envelope"></i> hello@jennysglamour.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Beauty Street<br>Fashion District, NY 10001</p>
            </div>
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p>Get 10% off your first order!</p>
                <form action="#" method="POST" style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="email" placeholder="Your email address" required style="flex: 1; padding: 10px 12px; border: none; border-radius: 60px; background: rgba(255,255,255,0.9); font-family: inherit;">
                    <button type="submit" style="background: var(--banner-camel); border: none; padding: 10px 18px; border-radius: 60px; color: white; cursor: pointer; font-weight: 500;">Subscribe</button>
                </form>
                <p style="font-size: 0.7rem; margin-top: 0.5rem;">Subscribe to receive exclusive offers.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Designed with <i class="fas fa-heart" style="color:var(--banner-camel);"></i> for elegance</p>
            <div class="designer-names">
                By SYED WAJIH UDDIN | SYEDA HOORAIN TUFAIL | BUSHRA ANDLEEB | SUMMAIYA AZAM
            </div>
        </div>
    </footer>
    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="modal">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <i class="fas fa-sign-out-alt" style="font-size: 3rem; color: #c0392b; margin-bottom: 1rem;"></i>
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to logout?</p>
            <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1.5rem;">
                <button class="admin-btn" onclick="confirmLogout()" style="background: #c0392b;">Yes, Logout</button>
                <button class="admin-btn" onclick="closeLogoutModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function showMessage(msg, type) {
            let div = $('<div class="message ' + type + '">' + msg + '</div>');
            $('#adminResult').prepend(div);
            div.show();
            setTimeout(() => div.fadeOut(), 3000);
        }

        function loadStats() {
            $.ajax({
                url: 'admin_get_stats.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        console.log('Stats error:', data.error);
                        return;
                    }
                    let html = '<div class="stat-card"><i class="fas fa-boxes"></i><h3>' + data.total_products + '</h3><p>Products</p></div>' +
                        '<div class="stat-card"><i class="fas fa-tags"></i><h3>' + data.total_categories + '</h3><p>Categories</p></div>' +
                        '<div class="stat-card"><i class="fas fa-shopping-cart"></i><h3>' + data.total_orders + '</h3><p>Orders</p></div>' +
                        '<div class="stat-card"><i class="fas fa-users"></i><h3>' + data.total_clients + '</h3><p>Clients</p></div>';
                    $('#statsContainer').html(html);
                },
                error: function(xhr, status, error) {
                    console.log('AJAX error loading stats:', status, error);
                    console.log('Response:', xhr.responseText);
                }
            });
        }
        // ==================== ADD CATEGORY ====================
        function showAddCategory() {
            $('#adminResult').html(`<div class="result-box"><h3>Add Category</h3><div class="form-group"><label>Category Name</label><input type="text" id="catName"></div><button class="admin-btn" onclick="addCategory()">Create</button></div>`);
        }

        function addCategory() {
            let name = $('#catName').val();
            if (!name.trim()) {
                showMessage('Please enter a category name', 'error');
                return;
            }
            $.ajax({
                url: 'admin_add_category.php',
                type: 'POST',
                data: {
                    name: name
                },
                dataType: 'json',
                xhrFields: {
                    withCredentials: true
                },
                crossDomain: true,
                success: function(res) {
                    if (res.success) {
                        showMessage('Category added', 'success');
                        showAddCategory();
                        loadStats();
                    } else {
                        showMessage('Error: ' + (res.error || 'Unknown error'), 'error');
                    }
                },
                error: function(xhr) {
                    console.log('AJAX error:', xhr.status, xhr.responseText);
                    showMessage('AJAX error: ' + xhr.status, 'error');
                }
            });
        }

        // ==================== DELETE CATEGORY ====================
        function showDeleteCategory() {
            $.get('get_categories.php', function(cats) {
                if (cats.length === 0) {
                    $('#adminResult').html('<div class="result-box"><p>No categories found.</p></div>');
                    return;
                }
                let html = '<div class="result-box"><h3>Delete Category</h3><table><thead><tr><th>ID</th><th>Category Name</th><th>Action</th></tr></thead><tbody>';
                cats.forEach(c => {
                    html += `<tr>
                          <td>${c.id}</td>
                          <td>${escapeHtml(c.name)}</td>
                          <td><button class="delete-btn" onclick="deleteCategory(${c.id})">Delete</button></td>
                       </tr>`;
                });
                html += '</tbody></table></div>';
                $('#adminResult').html(html);
            }, 'json');
        }

        function deleteCategory(id) {
            if (confirm('Delete category? All products in it will also be deleted!')) {
                $.post('admin_delete_category.php', {
                    id: id
                }, function(res) {
                    if (res.success) {
                        showMessage('Deleted', 'success');
                        showDeleteCategory();
                        loadStats();
                    } else showMessage('Error', 'error');
                }, 'json');
            }
        }

        // ==================== ADD PRODUCT ====================
        function showAddProduct() {
            $.get('get_categories.php', function(cats) {
                let opts = '<select id="productCat">';
                cats.forEach(c => opts += `<option value="${c.id}">${c.name}</option>`);
                opts += '</select>';
                let html = `<div class="result-box"><h3>Add Product</h3>
            <div class="form-group"><label>Category</label>${opts}</div>
            <div class="form-group"><label>Name</label><input type="text" id="productName"></div>
            <div class="form-group"><label>Price ($)</label><input type="number" id="productPrice" step="0.01"></div>
            <div class="form-group"><label>Description</label><textarea id="productDesc"></textarea></div>
            <div class="form-group"><label>Stock</label><input type="number" id="productStock" value="100"></div>
            <div class="form-group"><label>Product Image</label><input type="file" id="productImage" accept="image/*"></div>
            <button class="admin-btn" onclick="addProduct()">Add Product</button></div>`;
                $('#adminResult').html(html);
            }, 'json');
        }

        function addProduct() {
            let formData = new FormData();
            formData.append('category_id', $('#productCat').val());
            formData.append('name', $('#productName').val());
            formData.append('price', $('#productPrice').val());
            formData.append('description', $('#productDesc').val());
            formData.append('stock', $('#productStock').val());
            if ($('#productImage')[0].files[0]) formData.append('image', $('#productImage')[0].files[0]);
            $.ajax({
                url: 'admin_add_product.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        showMessage('Product added', 'success');
                        showAddProduct();
                        loadStats();
                    } else showMessage('Error: ' + res.error, 'error');
                }
            });
        }

        // ==================== UPDATE PRODUCT ====================
        function showUpdateProduct() {
            $.get('get_products.php', {}, function(prods) {
                if (prods.length === 0) {
                    $('#adminResult').html('<div class="result-box"><p>No products found.</p></div>');
                    return;
                }
                let options = '<option value="">-- Select a product --</option>';
                prods.forEach(p => {
                    options += `<option value="${p.id}">${escapeHtml(p.name)} (ID: ${p.id})</option>`;
                });
                let html = `<div class="result-box">
                        <h3>Update Product</h3>
                        <div class="update-select">
                            <select id="updateProductSelect" onchange="loadProductForUpdate()">
                                ${options}
                            </select>
                        </div>
                        <div id="updateForm"></div>
                    </div>`;
                $('#adminResult').html(html);
            }, 'json');
        }

        function loadProductForUpdate() {
            let pid = $('#updateProductSelect').val();
            if (!pid) {
                $('#updateForm').html('');
                return;
            }
            $.get('get_products.php', {
                id: pid
            }, function(prods) {
                let p = prods[0];
                $.get('get_categories.php', function(cats) {
                    let opts = '';
                    cats.forEach(c => {
                        opts += `<option value="${c.id}" ${c.id == p.category_id ? 'selected' : ''}>${c.name}</option>`;
                    });

                    let html = `<div class="form-group"><label>Category</label><select id="updateCat">${opts}</select></div>
                        <div class="form-group"><label>Name</label><input type="text" id="updateName" value="${escapeHtml(p.name)}"></div>
                        <div class="form-group"><label>Price ($)</label><input type="number" id="updatePrice" step="0.01" value="${p.price}"></div>
                        <div class="form-group"><label>Description</label><textarea id="updateDesc">${escapeHtml(p.description)}</textarea></div>
                        <div class="form-group"><label>Stock</label><input type="number" id="updateStock" value="${p.stock}"></div>
                        <div class="form-group"><label>Current Image</label><br>${p.image ? `<img src="assets/products/${p.image}" style="max-width:100px; margin-bottom:10px;"><br>` : ''}<input type="file" id="updateImage" accept="image/*"></div>
                        <button class="admin-btn" onclick="updateProduct(${p.id})">Update Product</button>`;
                    $('#updateForm').html(html);
                }, 'json');
            }, 'json');
        }

        function updateProduct(pid) {
            let formData = new FormData();
            formData.append('id', pid);
            formData.append('category_id', $('#updateCat').val());
            formData.append('name', $('#updateName').val());
            formData.append('price', $('#updatePrice').val());
            formData.append('description', $('#updateDesc').val());
            formData.append('stock', $('#updateStock').val());
            if ($('#updateImage')[0].files[0]) formData.append('image', $('#updateImage')[0].files[0]);
            $.ajax({
                url: 'admin_update_product.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        showMessage('Product updated', 'success');
                        showUpdateProduct();
                        loadStats();
                    } else showMessage('Error: ' + res.error, 'error');
                }
            });
        }

        function showDeleteProduct() {
            $.get('get_products.php', {}, function(prods) {
                if (prods.length === 0) {
                    $('#adminResult').html('<div class="result-box"><p>No products found.</p></div>');
                    return;
                }
                $.get('get_categories.php', function(cats) {
                    let catMap = {};
                    cats.forEach(c => {
                        catMap[c.id] = c.name;
                    });
                    let html = '<div class="result-box"><h3>Delete Product</h3><table><thead><tr><th>#</th><th>Product Name</th><th>Category</th><th>Price</th><th>Action</th></tr></thead><tbody>';
                    prods.forEach((p, index) => {
                        html += `<tr>
                            <td>${index + 1}</td>
                            <td>${escapeHtml(p.name)}</td>
                            <td>${catMap[p.category_id] || p.category_id}</td>
                            <td>$${parseFloat(p.price).toFixed(2)}</td>
                            <td><button class="delete-btn" onclick="deleteProduct(${p.id})">Delete</button></td>
                         </tr>`;
                    });
                    html += '</tbody></table></div>';
                    $('#adminResult').html(html);
                }, 'json');
            }, 'json');
        }

        function deleteProduct(id) {
            if (confirm('Delete this product?')) {
                $.post('admin_delete_product.php', {
                    id: id
                }, function(res) {
                    if (res.success) {
                        showMessage('Deleted', 'success');
                        showDeleteProduct();
                        loadStats();
                    } else showMessage('Error', 'error');
                }, 'json');
            }
        }

        // ==================== REPORTS & BACKUP ====================
        function backupDatabase() {
            window.location.href = 'admin_backup.php';
        }

        function showTopProducts() {
            $.ajax({
                url: 'admin_top_products.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log("Raw response:", data);
                    if (data && data.error) {
                        showMessage('Error: ' + data.error, 'error');
                        return;
                    }
                    if (!data || !Array.isArray(data) || data.length === 0) {
                        $('#adminResult').html('<div class="result-box"><p>No orders yet. Place some orders first.</p></div>');
                        return;
                    }
                    let html = '<div class="result-box"><h3>Top 10 Best Selling Products</h3>';
                    html += '<div style="overflow-x: auto;"><table style="width:100%; border-collapse:collapse; background:white; border-radius:20px;">';
                    html += '<thead><tr><th>#</th><th>Product</th><th>Sold</th><th>Revenue</th></tr></thead><tbody>';
                    data.forEach((p, i) => {
                        html += '<tr>' +
                            '<td style="padding:12px;">' + (i + 1) + '</td>' +
                            '<td style="padding:12px;">' + escapeHtml(p.name) + '</td>' +
                            '<td style="padding:12px;">' + p.total_sold + '</td>' +
                            '<td style="padding:12px;">$' + parseFloat(p.revenue).toFixed(2) + '</td>' +
                            '</tr>';
                    });
                    html += '</tbody></table></div></div>';
                    $('#adminResult').html(html);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                    console.error("Response text:", xhr.responseText);
                    showMessage('AJAX error: ' + status, 'error');
                }
            });
        }

        function showTopClients() {
            $.ajax({
                url: 'admin_top_clients.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        showMessage('Error: ' + data.error, 'error');
                        return;
                    }
                    if (!data.length) {
                        $('#adminResult').html('<div class="result-box"><p>No client orders yet.</p></div>');
                        return;
                    }
                    let html = '<div class="result-box"><h3>Top 10 Clients</h3><table><thead><tr><th>#</th><th>Client</th><th>Orders</th><th>Total Spent</th></tr></thead><tbody>';
                    data.forEach((c, i) => {
                        html += '<tr>' +
                            '<td>' + (i + 1) + '</td>' +
                            '<td>' + escapeHtml(c.name) + '</td>' +
                            '<td>' + c.total_orders + '</td>' +
                            '<td>$' + parseFloat(c.total_spent).toFixed(2) + '</td>' +
                            '</tr>';
                    });
                    html += '</tbody></table></div>';
                    $('#adminResult').html(html);
                },
                error: function(xhr, status, error) {
                    console.log('Response text:', xhr.responseText);
                    showMessage('AJAX error: ' + status + ' - ' + error, 'error');
                }
            });
        }

        function escapeHtml(s) {
            return $('<div/>').text(s).html();
        }

        function openLogoutModal() {
            $('#logoutModal').css('display', 'flex');
        }

        function closeLogoutModal() {
            $('#logoutModal').hide();
        }

        function confirmLogout() {
            window.location.href = 'logout.php';
        }
        loadStats();
    </script>
</body>

</html>