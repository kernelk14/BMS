<?php
$filters = isset($filters) && is_array($filters) ? $filters : array('q' => '', 'house_status' => '', 'dwelling_type' => '');
$hasFilters = (trim((string)(isset($filters['q']) ? $filters['q'] : '')) !== '') || (trim((string)(isset($filters['house_status']) ? $filters['house_status'] : '')) !== '') || (trim((string)(isset($filters['dwelling_type']) ? $filters['dwelling_type'] : '')) !== '');
?>
<?php if (!empty($message)): ?>
    <script>document.addEventListener('DOMContentLoaded', function(){ if(window.Swal){Swal.fire({icon: <?php echo json_encode(($messageType==='success')?'success':'error'); ?>, title: <?php echo json_encode(($messageType==='success')?'Success':'Notice'); ?>, text: <?php echo json_encode($message); ?>, confirmButtonColor:'#800020'});} });</script>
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

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
    <div>
        <h1 class="h3 fw-semibold mb-0">Households</h1>
        <p class="text-muted small mb-0" id="householdCount"><?php echo !empty($paginator) ? escape($paginator->total()) : '0'; ?> record(s)</p>
    </div>
    <a href="<?php echo escape(route('household.create')); ?>" class="btn btn-sm text-white" style="background-color:#800020;border-color:#800020;">Add Household</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" action="<?php echo escape(route('household.list')); ?>" class="row g-2 align-items-end" id="householdFilterForm">
            <div class="col-md-5">
                <label class="form-label small mb-1">Search</label>
                <input type="text" name="q" id="householdLiveSearch" class="form-control form-control-sm" value="<?php echo escape(isset($filters['q']) ? $filters['q'] : ''); ?>" placeholder="Household no. or head name" autocomplete="off">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">House status</label>
                <select name="house_status" class="form-select form-select-sm live-filter">
                    <option value="">All statuses</option>
                    <?php foreach (array('Owned', 'Rented', 'Mortgaged') as $opt): ?>
                        <option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['house_status']) ? $filters['house_status'] : '') === $opt) ? 'selected' : ''; ?>><?php echo escape($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Dwelling type</label>
                <select name="dwelling_type" class="form-select form-select-sm live-filter">
                    <option value="">All types</option>
                    <?php foreach (array('Concrete', 'Semi-concrete', 'Other') as $opt): ?>
                        <option value="<?php echo escape($opt); ?>" <?php echo ((isset($filters['dwelling_type']) ? $filters['dwelling_type'] : '') === $opt) ? 'selected' : ''; ?>><?php echo escape($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Filter</button>
                <?php if ($hasFilters): ?>
                    <a href="<?php echo escape(route('household.list')); ?>" class="btn btn-sm btn-outline-light border text-muted w-100">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div id="householdTableWrap">
    <?php include __DIR__ . '/_table.php'; ?>
</div>

<script>
(function() {
    var input = document.getElementById('householdLiveSearch');
    var form = document.getElementById('householdFilterForm');
    var wrap = document.getElementById('householdTableWrap');
    if (!input || !form || !wrap) return;
    var timer = null;
    var xhr = null;
    function runSearch(pushState) {
        var params = new URLSearchParams(new FormData(form));
        params.delete('page');
        var url = form.action + (params.toString() ? ('?' + params.toString()) : '');
        if (xhr) { xhr.abort(); }
        xhr = new XMLHttpRequest();
        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onreadystatechange = function() {
            if (xhr.readyState !== 4 || xhr.status !== 200) return;
            var doc = document.implementation.createHTMLDocument('');
            doc.documentElement.innerHTML = xhr.responseText;
            var next = doc.getElementById('householdTableWrap');
            if (next) { wrap.innerHTML = next.innerHTML; }
            var nextCount = doc.getElementById('householdCount');
            var count = document.getElementById('householdCount');
            if (nextCount && count) { count.textContent = nextCount.textContent; }
            if (pushState !== false) { window.history.replaceState({}, '', url); }
        };
        xhr.send();
    }
    input.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(function() { runSearch(true); }, 300);
    });
    form.querySelectorAll('.live-filter').forEach(function(el){
        el.addEventListener('change', function(){ runSearch(true); });
    });
})();
</script>
