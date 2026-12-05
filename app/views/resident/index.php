<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'relationship' => '');
$hasFilters = (trim((string)(isset($filters['q']) ? $filters['q'] : '')) !== '') || (trim((string)(isset($filters['relationship']) ? $filters['relationship'] : '')) !== '');
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Residents</h1>
        <p class="text-muted small mb-0"><?php echo !empty($paginator) ? escape($paginator->total()) : '0'; ?> record(s)</p>
    </div>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('residents.index')); ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Name, household no., or occupation">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Relationship</label>
                <select name="relationship" class="form-select form-select-sm">
                    <option value="">All</option>
                    <?php foreach (array('Husband','Wife','Child','Other') as $opt): ?>
                        <option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['relationship']) ? $filters['relationship'] : '') === $opt) ? 'selected' : ''; ?>><?php echo escape($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <?php if ($hasFilters): ?><a href="<?php echo escape(route('residents.index')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Name</th>
                    <th>Relationship</th>
                    <th>Household</th>
                    <th>DOB</th>
                    <th>Occupation</th>
                    <th>Immunization</th>
                    <th>Pregnant</th>
                    <th class="text-end pe-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($residents)): ?>
                    <tr><td colspan="8" class="text-muted p-3"><?php echo $hasFilters ? 'No residents match your filters.' : 'No residents found.'; ?></td></tr>
                <?php else: ?>
                    <?php foreach ($residents as $r): ?>
                    <tr>
                        <td class="ps-3"><?php echo escape(isset($r['full_name']) ? $r['full_name'] : ''); ?></td>
                        <td><?php echo escape(isset($r['relationship']) ? $r['relationship'] : ''); ?></td>
                        <td><?php echo escape(isset($r['household_no']) ? $r['household_no'] : ''); ?></td>
                        <td><?php echo escape(isset($r['date_of_birth']) ? $r['date_of_birth'] : ''); ?></td>
                        <td><?php echo escape(isset($r['occupation']) ? $r['occupation'] : ''); ?></td>
                        <td><?php echo escape(isset($r['immunization']) ? $r['immunization'] : ''); ?></td>
                        <td><?php echo (!empty($r['is_pregnant']) && (int)$r['is_pregnant'] === 1) ? '<span class="badge text-bg-light border">Yes</span>' : '<span class="text-muted">No</span>'; ?></td>
                        <td class="text-end pe-3">
                            <a class="btn btn-sm btn-outline-secondary" href="<?php echo escape(route('household.show', array(isset($r['household_id']) ? $r['household_id'] : 0))); ?>">Household</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($paginator) && $paginator->hasPages()): ?>
        <div class="card-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Showing <?php echo escape($paginator->from()); ?>-<?php echo escape($paginator->to()); ?> of <?php echo escape($paginator->total()); ?></small>
            <div><?php echo $paginator->links(); ?></div>
        </div>
    <?php endif; ?>
</div>
