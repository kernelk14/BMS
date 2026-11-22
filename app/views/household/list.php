<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo escape($messageType); ?>">
        <?php echo escape($message); ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors) && is_array($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?php echo escape($err); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2 fw-bold mb-0">Households</h1>
    <a href="<?php echo escape(route('household.create')); ?>" class="btn btn-danger btn-sm">Add Household</a>
</div>
<?php if (empty($households)): ?>
    <p class="text-muted">No households found.</p>
<?php else: ?>
    <div class="table-responsive bg-white">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Household No.</th>
                    <th>Family Head</th>
                    <th>Status</th>
                    <th>Dwelling</th>
                    <th>Families</th>
                    <th>Members</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($households as $h): ?>
                    <tr>
                        <td><?php echo escape(isset($h['id']) ? $h['id'] : (isset($h['household_id']) ? $h['household_id'] : '')); ?></td>
                        <td><?php echo escape(isset($h['household_no']) ? $h['household_no'] : ''); ?></td>
                        <td><?php echo escape(isset($h['husband_name']) ? $h['husband_name'] : ''); ?></td>
                        <td><?php echo escape(isset($h['house_status']) ? $h['house_status'] : ''); ?></td>
                        <td><?php echo escape(isset($h['dwelling_type']) ? $h['dwelling_type'] : ''); ?></td>
                        <td><?php echo escape(isset($h['families_count']) ? $h['families_count'] : '0'); ?></td>
                        <td><?php echo escape(isset($h['members_count']) ? $h['members_count'] : '0'); ?></td>
                        <td class="text-end">
                            <?php $hid = isset($h['id']) ? $h['id'] : (isset($h['household_id']) ? $h['household_id'] : ''); ?>
                            <a href="<?php echo escape(route('household.show', array($hid))); ?>" class="btn btn-sm btn-outline-danger">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($paginator) && $paginator->hasPages()): ?>
        <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
            <small class="text-muted">Showing <?php echo escape($paginator->from()); ?>-<?php echo escape($paginator->to()); ?> of <?php echo escape($paginator->total()); ?></small>
            <div><?php echo $paginator->links(); ?></div>
        </div>
    <?php endif; ?>
<?php endif; ?>
