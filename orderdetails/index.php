<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimeCare | Order Line Details</title>
    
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
            <h2 class="m-0 text-success"><i class="bi bi-list-stars me-2"></i>Order Line Details</h2>
            <button class="btn btn-girly" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle-fill me-1"></i> Add Item Line
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Detail ID</th>
                        <th>Order ID</th>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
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
                    <h5>Add Product to Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Order ID (Manual)</label>
                        <input type="number" name="OrderID" class="form-control form-girly-input" required placeholder="e.g., 10248">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Product ID (Manual)</label>
                        <input type="number" name="ProductID" class="form-control form-girly-input" required placeholder="e.g., 12">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Quantity</label>
                        <input type="number" name="Quantity" min="1" class="form-control form-girly-input" required placeholder="e.g., 5">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_insert" class="btn btn-girly w-100">Attach Item Line ✨</button>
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
                    <h5>Modify Item Line Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="OrderDetailID" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Order ID (Manual)</label>
                        <input type="number" name="OrderID" id="edit_order_id" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Product ID (Manual)</label>
                        <input type="number" name="ProductID" id="edit_product_id" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Quantity</label>
                        <input type="number" name="Quantity" id="edit_quantity" min="1" class="form-control form-girly-input" required>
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
    document.getElementById('edit_id').value = data.OrderDetailID;
    document.getElementById('edit_order_id').value = data.OrderID;
    document.getElementById('edit_product_id').value = data.ProductID;
    document.getElementById('edit_quantity').value = data.Quantity;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteDetail(id) {
    Swal.fire({
        title: "Are you sure?", 
        text: "This product line item will be detached from the order frame!", 
        icon: "warning",
        showCancelButton: true, 
        confirmButtonColor: "#65a30d", 
        cancelButtonColor: "#ef4444", 
        confirmButtonText: "Yes, drop it!"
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