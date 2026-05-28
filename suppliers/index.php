<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimeCare | Supplier Management</title>
    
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
            <h2 class="m-0 text-success"><i class="bi bi-truck me-2"></i>Supplier Directory</h2>
            <button class="btn btn-girly" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle-fill me-1"></i> New Supplier
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Supplier Name</th>
                        <th>Contact Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Phone</th>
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
                    <h5>Add New Supplier Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Supplier Name</label>
                        <input type="text" name="SupplierName" class="form-control form-girly-input" required placeholder="e.g., Unilab Inc.">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Contact Name</label>
                        <input type="text" name="ContactName" class="form-control form-girly-input" required placeholder="e.g., Juan Dela Cruz">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Address</label>
                        <input type="text" name="Address" class="form-control form-girly-input" required placeholder="Street / Brgy / Highway">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">City</label>
                        <input type="text" name="City" class="form-control form-girly-input" required placeholder="e.g., Surigao City">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Country</label>
                        <input type="text" name="Country" class="form-control form-girly-input" required placeholder="e.g., Philippines">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="Phone" class="form-control form-girly-input" required placeholder="e.g., 09123456789">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_insert" class="btn btn-girly w-100">Save Supplier ✨</button>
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
                    <h5>Update Supplier Info</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="SupplierID" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Supplier Name</label>
                        <input type="text" name="SupplierName" id="edit_name" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Contact Name</label>
                        <input type="text" name="ContactName" id="edit_contact" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Address</label>
                        <input type="text" name="Address" id="edit_address" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">City</label>
                        <input type="text" name="City" id="edit_city" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Country</label>
                        <input type="text" name="Country" id="edit_country" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="Phone" id="edit_phone" class="form-control form-girly-input" required>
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
    document.getElementById('edit_id').value = data.SupplierID;
    document.getElementById('edit_name').value = data.SupplierName;
    document.getElementById('edit_contact').value = data.ContactName;
    document.getElementById('edit_address').value = data.Address;
    document.getElementById('edit_city').value = data.City;
    document.getElementById('edit_country').value = data.Country;
    document.getElementById('edit_phone').value = data.Phone;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteSupplier(id) {
    Swal.fire({
        title: "Are you sure?", 
        text: "This vendor profile framework will be dropped!", 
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