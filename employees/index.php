<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimeCare | Employee Directory</title>
    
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
            <h2 class="m-0 text-success"><i class="bi bi-people-fill me-2"></i>Employee Staff Directory</h2>
            <button class="btn btn-girly" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle-fill me-1"></i> New Employee
            </button>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Position / Role</th>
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
                    <h5>Onboard New Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">First Name</label>
                        <input type="text" name="FirstName" class="form-control form-girly-input" required placeholder="e.g., Jane">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Last Name</label>
                        <input type="text" name="LastName" class="form-control form-girly-input" required placeholder="e.g., Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Position / Designation</label>
                        <input type="text" name="Position" class="form-control form-girly-input" required placeholder="e.g., Pharmacist, Clinic Admin">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit_insert" class="btn btn-girly w-100">Save Employee ✨</button>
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
                    <h5>Update Staff Assignment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="EmployeeID" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">First Name</label>
                        <input type="text" name="FirstName" id="edit_firstname" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Last Name</label>
                        <input type="text" name="LastName" id="edit_lastname" class="form-control form-girly-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Position / Designation</label>
                        <input type="text" name="Position" id="edit_position" class="form-control form-girly-input" required>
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
    document.getElementById('edit_id').value = data.EmployeeID;
    document.getElementById('edit_firstname').value = data.FirstName;
    document.getElementById('edit_lastname').value = data.LastName;
    document.getElementById('edit_position').value = data.Position;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteEmployee(id) {
    Swal.fire({
        title: "Are you sure?", 
        text: "This profile assignment will be permanently deleted from database archives!", 
        icon: "warning",
        showCancelButton: true, 
        confirmButtonColor: "#65a30d", 
        cancelButtonColor: "#ef4444", 
        confirmButtonText: "Yes, dismiss staff!"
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