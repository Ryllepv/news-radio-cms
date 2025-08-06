<?php
// Prevent direct access
if (!defined('ADMIN_PAGE')) {
    header('Location: ../index.php');
    exit();
}

// Handle member deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM station_members WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Member deleted successfully!";
    } catch (Exception $e) {
        $error = "Error deleting member: " . $e->getMessage();
    }
}

// Fetch all members
$stmt = $pdo->query("SELECT * FROM station_members ORDER BY name ASC");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-people fs-1 text-muted"></i>
        </div>
        <div>
            <h1 class="h3 mb-1">Station Members Management</h1>
            <p class="text-muted mb-0">Manage your radio station staff and DJs</p>
        </div>
    </div>
    <div>
        <a href="index.php?tab=members&action=add" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Add New Member
        </a>
    </div>
</div>

<div class="row">
    <!-- Members List -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-people-fill me-2"></i>Station Members
                    <span class="badge bg-primary ms-2"><?= count($members) ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($members)): ?>
                    <div class="alert alert-info m-3">
                        <i class="bi bi-info-circle"></i> No members found. Add your first station member.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="12%">Photo</th>
                                    <th width="25%">Name</th>
                                    <th width="25%">Position</th>
                                    <th width="23%">Program</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($member['image_url'])): ?>
                                                <img src="../<?= htmlspecialchars($member['image_url']) ?>" alt="<?= htmlspecialchars($member['name']) ?>"
                                                     class="img-thumbnail rounded-circle" style="width: 60px; height: 60px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="bi bi-person-fill" style="font-size: 1.8rem;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($member['name']) ?></td>
                                        <td><?= htmlspecialchars($member['position']) ?></td>
                                        <td>
                                            <?php if (!empty($member['program'])): ?>
                                                <?= htmlspecialchars($member['program']) ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="index.php?tab=members&action=edit&id=<?= $member['id'] ?>" class="btn btn-outline-primary" title="Edit Member">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="index.php?tab=members&delete=<?= $member['id'] ?>" class="btn btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this member?')" title="Delete Member">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
