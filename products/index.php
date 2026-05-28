<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimeCare | Product Inventory</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

<div class="main">
    <div class="content-panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="m-0 text-success"><i class="bi bi-capsule me-2"></i>Product Inventory</h2>
            <button class="btn btn-girly" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle-fill me-1"></i> New Product
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Supplier ID</th>
                        <th>Category ID</th>
                        <th>Unit</th>
                        <th>Price</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php include __DIR__ . '/fetch.php'; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px;">
            <form action="insert.php" method="POST">
                <div class="modal-header bg-light">
                    <h5>Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Product Name</label>
                        <input type="text" name="ProductName" class="form-control form-girly-input" required placeholder="e.g., Amoxicillin 500mg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Supplier ID (Manual)</label>
                        <input type="number" name="SupplierID" class="form-control form-girly-input" required placeholder="e.g., 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category ID (Manual)</label>
                        <input type="number" name="CategoryID" class="form-control form-girly-input" required placeholder="e.g., 5">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Unit</label>
                        <input type="text" name="Unit" class="form-control form-girly-input" required placeholder="e.g., 10 tabs per box">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Price (PHP)</label>
                        <input type="number" step="0.01" name="Price" class="form-control form-girly-input" required placeholder="0.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_insert" class="btn btn-girly w-100">Save Product Data ✨</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px;">
            <form action="update.php" method="POST">
                <div class="modal-header bg-light">
                    <h5>Update Product Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="ProductID" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Product Name</label>
                        <input type="text" name="ProductName" id="edit_name" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Supplier ID (Manual)</label>
                        <input type="number" name="SupplierID" id="edit_supplier" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category ID (Manual)</label>
                        <input type="number" name="CategoryID" id="edit_category" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Unit</label>
                        <input type="text" name="Unit" id="edit_unit" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Price (PHP)</label>
                        <input type="number" step="0.01" name="Price" id="edit_price" class="form-control form-girly-input" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_update" class="btn btn-girly w-100">Commit Changes 🍏</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openEditModal(data) {
    document.getElementById('edit_id').value = data.ProductID;
    document.getElementById('edit_name').value = data.ProductName;
    document.getElementById('edit_supplier').value = data.SupplierID;
    document.getElementById('edit_category').value = data.CategoryID;
    document.getElementById('edit_unit').value = data.Unit;
    document.getElementById('edit_price').value = data.Price;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteProduct(id) {
    Swal.fire({
        title: "Are you sure?", 
        text: "This item will be dropped from the stock framework!", 
        icon: "warning",
        showCancelButton: true, 
        confirmButtonColor: "#65a30d", 
        cancelButtonColor: "#ef4444", 
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) { 
            window.location.href = "delete.php?id=" + id; 
        }
    });
}
</script>

<?php if(isset($_GET['status'])): ?>
<script>
    Swal.fire({ icon: 'success', title: 'Processed! 🍏', text: 'Operation completed successfully.', timer: 2000, showConfirmButton: false });
</script>
<?php endif; ?>
</body>
</html>