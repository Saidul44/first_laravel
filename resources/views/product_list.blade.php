
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product List - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-size: 14px;
            color: #344054;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #fff;
            position: fixed;
            top: 0;
            left: 0;
            border-right: 1px solid #e9edf3;
            padding: 22px 15px;
        }

        .sidebar .brand {
            font-size: 22px;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 35px;
        }

        .sidebar .nav-link {
            color: #667085;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #eaf2ff;
            color: #0d6efd;
        }

        .main-content {
            margin-left: 240px;
            padding: 25px;
        }

        .topbar {
            background: #fff;
            padding: 15px 25px;
            margin: -25px -25px 25px;
            border-bottom: 1px solid #e9edf3;
        }

        .card {
            border: 1px solid #eaecf0;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,.02);
        }

        .product-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 7px;
            background: #f1f3f5;
        }

        .table th {
            background: #f9fafb;
            color: #667085;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 15px;
        }

        .table td {
            padding: 14px 15px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .product-name {
            color: #101828;
            font-weight: 600;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        @media(max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                margin: -15px -15px 20px;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-box-seam"></i> AdminPanel
    </div>

    <small class="text-secondary fw-bold px-3">MAIN MENU</small>

    <nav class="nav flex-column mt-3">
        <a href="#" class="nav-link">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <a href="#" class="nav-link active">
            <i class="bi bi-box-seam me-2"></i> Products
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-tags me-2"></i> Categories
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-cart me-2"></i> Orders
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-people me-2"></i> Customers
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-gear me-2"></i> Settings
        </a>
    </nav>
</aside>

<!-- Main Content -->
<main class="main-content">

    <!-- Topbar -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold">Product Management</h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell fs-5"></i>
            <div class="d-flex align-items-center gap-2">
                <img src="https://i.pravatar.cc/40?img=12"
                     class="rounded-circle" width="35" height="35">
                <span class="fw-semibold">Admin</span>
            </div>
        </div>
    </div>

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Products</h4>
            <p class="text-secondary mb-0">Manage your products and inventory.</p>
        </div>

        <a href="product-create.html" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add New Product
        </a>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Total Products</p>
                        <h4 class="fw-bold mb-0">1,250</h4>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Active Products</p>
                        <h4 class="fw-bold mb-0">1,180</h4>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Low Stock</p>
                        <h4 class="fw-bold mb-0">24</h4>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Product Table -->
    <div class="card">

        <div class="card-header bg-white border-0 p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <h6 class="fw-bold mb-0">All Products</h6>

                <div class="d-flex gap-2 flex-wrap">

                    <div class="input-group" style="width:220px">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput"
                               class="form-control"
                               placeholder="Search products...">
                    </div>

                    <select class="form-select" id="categoryFilter" style="width:150px">
                        <option value="">All Categories</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Accessories">Accessories</option>
                    </select>

                    <button class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer"></i>
                    </button>

                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0" id="productTable">

                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" class="form-check-input">
                        </th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://placehold.co/80x80/e9efff/2855b9?text=Phone" class="product-img">
                                <div>
                                    <div class="product-name">iPhone 15 Pro</div>
                                    <small class="text-secondary">Apple</small>
                                </div>
                            </div>
                        </td>
                        <td>PRD-001</td>
                        <td>Electronics</td>
                        <td class="fw-semibold">৳ 125,000</td>
                        <td>45</td>
                        <td><span class="badge bg-success-subtle text-success">Active</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://placehold.co/80x80/fce9e9/b92929?text=Watch" class="product-img">
                                <div>
                                    <div class="product-name">Smart Watch</div>
                                    <small class="text-secondary">Samsung</small>
                                </div>
                            </div>
                        </td>
                        <td>PRD-002</td>
                        <td>Accessories</td>
                        <td class="fw-semibold">৳ 8,500</td>
                        <td>8 <span class="badge bg-warning-subtle text-warning">Low</span></td>
                        <td><span class="badge bg-success-subtle text-success">Active</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://placehold.co/80x80/e7f5ed/21854b?text=Shoes" class="product-img">
                                <div>
                                    <div class="product-name">Running Shoes</div>
                                    <small class="text-secondary">Nike</small>
                                </div>
                            </div>
                        </td>
                        <td>PRD-003</td>
                        <td>Fashion</td>
                        <td class="fw-semibold">৳ 5,500</td>
                        <td>120</td>
                        <td><span class="badge bg-success-subtle text-success">Active</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>

                    <tr>
                        <td><input type="checkbox" class="form-check-input"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://placehold.co/80x80/fff3dd/a76b12?text=Headphone" class="product-img">
                                <div>
                                    <div class="product-name">Wireless Headphone</div>
                                    <small class="text-secondary">Sony</small>
                                </div>
                            </div>
                        </td>
                        <td>PRD-004</td>
                        <td>Electronics</td>
                        <td class="fw-semibold">৳ 4,200</td>
                        <td>0</td>
                        <td><span class="badge bg-danger-subtle text-danger">Inactive</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light"><i class="bi bi-eye"></i></button>
                            <button class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white border-0 p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-secondary">
                    Showing 1 to 4 of 1,250 products
                </small>

                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>

            </div>
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Product Search and Category Filter
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');

    function filterProducts() {
        const search = searchInput.value.toLowerCase();
        const category = categoryFilter.value.toLowerCase();

        document.querySelectorAll('#productTable tbody tr').forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowCategory = row.cells[3].innerText.toLowerCase();

            row.style.display =
                text.includes(search) &&
                (!category || rowCategory === category)
                ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterProducts);
    categoryFilter.addEventListener('change', filterProducts);
</script>

</body>
</html>
