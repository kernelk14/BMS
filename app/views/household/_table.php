<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'house_status' => '', 'dwelling_type' => '');
$hasFilters = (trim((string)(isset($filters['q']) ? $filters['q'] : '')) !== '') || (trim((string)(isset($filters['house_status']) ? $filters['house_status'] : '')) !== '') || (trim((string)(isset($filters['dwelling_type']) ? $filters['dwelling_type'] : '')) !== '');
?>
<?php if (empty($households)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-muted">
            <?php echo $hasFilters ? 'No households match your filters.' : 'No households found.'; ?>
        </div>
    </div>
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
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo escape(route('household.show', array($hid))); ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="<?php echo escape(route('household.edit', array($hid))); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="post" action="<?php echo escape(route('household.destroy', array($hid))); ?>" class="d-inline" onsubmit="return confirm('Delete this household and all related records?');">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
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
