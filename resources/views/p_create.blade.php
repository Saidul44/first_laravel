
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-size: 14px;
            color: #344054;
        }

        .main-content {
            max-width: 1150px;
            margin: auto;
            padding: 30px 20px;
        }

        .card {
            border: 1px solid #eaecf0;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card-header {
            background: #fff;
            padding: 17px 20px;
            font-weight: 600;
            border-bottom: 1px solid #eaecf0;
        }

        .card-body {
            padding: 22px;
        }

        .form-label {
            font-weight: 600;
            color: #344054;
            margin-bottom: 7px;
        }

        .form-control, .form-select {
            min-height: 42px;
            border-color: #d0d5dd;
            font-size: 14px;
        }

        textarea.form-control {
            min-height: 110px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .2rem rgba(13,110,253,.1);
        }

        .upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 35px 20px;
            text-align: center;
            background: #fafbff;
            cursor: pointer;
        }

        .upload-box:hover {
            border-color: #0d6efd;
            background: #f0f6ff;
        }

        .upload-box i {
            font-size: 35px;
            color: #0d6efd;
        }

        .preview-img {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .required {
            color: #dc3545;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Create Product</h4>
            <p class="text-secondary mb-0">
                Add a new product to your inventory.
            </p>
        </div>

        <a href="product-list.html" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    <form id="productForm">

        <div class="row">

            <!-- Left Column -->
            <div class="col-lg-8">

                <!-- Basic Information -->
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Basic Information
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-12">
                                <label class="form-label">
                                    Product Name <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control"
                                       name="product_name"
                                       placeholder="Enter product name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    SKU <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control"
                                       name="sku"
                                       placeholder="e.g. PRD-001" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Barcode</label>
                                <input type="text" class="form-control"
                                       name="barcode"
                                       placeholder="Enter barcode">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Category <span class="required">*</span>
                                </label>
                                <select class="form-select" name="category" required>
                                    <option value="">Select Category</option>
                                    <option>Electronics</option>
                                    <option>Fashion</option>
                                    <option>Accessories</option>
                                    <option>Home Appliances</option>
                                    <option>Food & Beverage</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Brand</label>
                                <select class="form-select" name="brand">
                                    <option value="">Select Brand</option>
                                    <option>Apple</option>
                                    <option>Samsung</option>
                                    <option>Sony</option>
                                    <option>Nike</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Unit</label>
                                <select class="form-select" name="unit">
                                    <option value="">Select Unit</option>
                                    <option>Piece</option>
                                    <option>KG</option>
                                    <option>Liter</option>
                                    <option>Box</option>
                                    <option>Packet</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Product Type</label>
                                <select class="form-select" name="product_type">
                                    <option value="physical">Physical Product</option>
                                    <option value="digital">Digital Product</option>
                                    <option value="service">Service</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control"
                                          name="description"
                                          placeholder="Write product description..."></textarea>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Pricing Information -->
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-currency-dollar me-2 text-primary"></i>
                        Pricing Information
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">
                                    Purchase Price (৳)
                                </label>
                                <input type="number" step="0.01"
                                       class="form-control"
                                       name="purchase_price"
                                       placeholder="0.00">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">
                                    Selling Price (৳) <span class="required">*</span>
                                </label>
                                <input type="number" step="0.01"
                                       class="form-control"
                                       name="selling_price"
                                       placeholder="0.00" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">
                                    Discount (%)
                                </label>
                                <input type="number" step="0.01"
                                       class="form-control"
                                       name="discount"
                                       placeholder="0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tax (%)</label>
                                <input type="number" step="0.01"
                                       class="form-control"
                                       name="tax"
                                       placeholder="0">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tax Type</label>
                                <select class="form-select" name="tax_type">
                                    <option value="exclusive">Tax Exclusive</option>
                                    <option value="inclusive">Tax Inclusive</option>
                                </select>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Inventory -->
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-boxes me-2 text-primary"></i>
                        Inventory Information
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control"
                                       name="stock_quantity"
                                       placeholder="Enter quantity">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Alert Quantity</label>
                                <input type="number" class="form-control"
                                       name="alert_quantity"
                                       placeholder="e.g. 10">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Warehouse</label>
                                <select class="form-select" name="warehouse">
                                    <option value="">Select Warehouse</option>
                                    <option>Main Warehouse</option>
                                    <option>Dhaka Branch</option>
                                    <option>Bogura Branch</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Stock Status</label>
                                <select class="form-select" name="stock_status">
                                    <option value="available">Available</option>
                                    <option value="out_of_stock">Out of Stock</option>
                                </select>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column -->
            <div class="col-lg-4">

                <!-- Product Image -->
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-image me-2 text-primary"></i>
                        Product Images
                    </div>

                    <div class="card-body">

                        <label class="form-label">Upload Images</label>

                        <label for="productImages" class="upload-box w-100">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <p class="fw-semibold mb-1 mt-2">
                                Click to upload images
                            </p>
                            <small class="text-secondary">
                                PNG, JPG or WEBP (Max 5MB each)
                            </small>
                        </label>

                        <input type="file" id="productImages"
                               name="images[]" class="d-none"
                               accept="image/*" multiple>

                        <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>

                    </div>
                </div>

                <!-- Product Status -->
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-gear me-2 text-primary"></i>
                        Product Settings
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Product Status</label>
                            <select class="form-select" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                   type="checkbox" name="featured" value="1">
                            <label class="form-check-label">
                                Featured Product
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox" name="show_online" value="1"
                                   checked>
                            <label class="form-check-label">
                                Show on Website
                            </label>
                        </div>

                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-check-circle me-1"></i>
                            Save Product
                        </button>

                        <button type="reset" class="btn btn-outline-secondary w-100">
                            Reset Form
                        </button>
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>

<script>
    // Image Preview
    const imageInput = document.getElementById('productImages');
    const preview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {

            if (!file.type.startsWith('image/')) {
                alert('Please select image files only.');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert(file.name + ' exceeds 5MB.');
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'preview-img';
                preview.appendChild(img);
            };

            reader.readAsDataURL(file);
        });
    });

    // Form Submit Demo
    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();

        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }

        alert('Product form submitted successfully! (Demo only)');
    });
</script>

</body>
</html>
