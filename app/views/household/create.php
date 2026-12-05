<?php
$formOld = isset($old) && is_array($old) ? $old : array();
$sel = function($name, $value) use ($formOld) {
    return (isset($formOld[$name]) && (string)$formOld[$name] === (string)$value) ? 'selected' : '';
};
$val = function($name, $default = '') use ($formOld) {
    return isset($formOld[$name]) ? $formOld[$name] : $default;
};
$chk = function($name, $value) use ($formOld) {
    return (isset($formOld[$name]) && is_array($formOld[$name]) && in_array($value, $formOld[$name], true)) ? 'checked' : '';
};
?>
<?php if (!empty($errors) && is_array($errors)): ?>
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Please fix the following:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?php echo escape($err); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php
$isEdit = isset($formMode) && $formMode === 'edit';
$formActionUrl = isset($formAction) ? $formAction : route('household.store');
$submitLabelText = isset($submitLabel) ? $submitLabel : ($isEdit ? 'Update Household' : 'Save Household');
$memberRows = isset($memberRows) && is_array($memberRows) ? $memberRows : array();
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1"><?php echo escape($isEdit ? 'Edit Household' : 'Add Household'); ?></h1>
        <p class="text-muted mb-0"><?php echo escape($isEdit ? 'Update household details, members, and health records.' : 'Register household details, members, and health records.'); ?></p>
    </div>
    <a href="<?php echo escape(route('household.list')); ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back to list</a>
</div>

<form method="post" action="<?php echo escape($formActionUrl); ?>" id="householdForm">
    <?php echo isset($csrf_field) ? $csrf_field : csrf_field(); ?>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-house-door me-2 text-danger"></i>Household Information</h2>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Fields marked with <span class="text-danger">*</span> are required.</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Household No. <span class="text-danger">*</span></label>
                    <input class="form-control <?php echo !empty($errors['household_no']) ? 'is-invalid' : ''; ?>" name="household_no" required value="<?php echo escape($val('household_no')); ?>" placeholder="e.g. HH-001">
                    <?php if (!empty($errors['household_no'])): ?><div class="invalid-feedback"><?php echo escape($errors['household_no']); ?></div><?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">No. of Families in Household <span class="text-danger">*</span></label>
                    <input class="form-control <?php echo !empty($errors['family_count']) ? 'is-invalid' : ''; ?>" type="number" name="family_count" id="family_count" min="1" max="100" value="<?php echo escape($val('family_count', '1')); ?>" required>
                    <?php if (!empty($errors['family_count'])): ?><div class="invalid-feedback"><?php echo escape($errors['family_count']); ?></div><?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">House Status</label>
                    <select class="form-select" name="house_status">
                        <option value="">Select</option>
                        <option <?php echo $sel('house_status','Owned'); ?>>Owned</option>
                        <option <?php echo $sel('house_status','Rented'); ?>>Rented</option>
                        <option <?php echo $sel('house_status','Mortgaged'); ?>>Mortgaged</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Drainage</label>
                    <select class="form-select" name="drainage">
                        <option value="">Select</option>
                        <option <?php echo $sel('drainage','Open'); ?>>Open</option>
                        <option <?php echo $sel('drainage','Blind'); ?>>Blind</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Fence</label>
                    <select class="form-select" name="fence">
                        <option value="">Select</option>
                        <option <?php echo $sel('fence','Present and adequate'); ?>>Present and adequate</option>
                        <option <?php echo $sel('fence','None'); ?>>None</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type of Dwelling</label>
                    <select class="form-select" name="dwelling_type">
                        <option value="">Select</option>
                        <option <?php echo $sel('dwelling_type','Concrete'); ?>>Concrete</option>
                        <option <?php echo $sel('dwelling_type','Semi-concrete'); ?>>Semi-concrete</option>
                        <option <?php echo $sel('dwelling_type','Other'); ?>>Other</option>
                    </select>
                </div>
                <div class="col-12"><hr class="my-1"><div class="small text-muted fw-medium">Utilities &amp; Sanitation</div></div>
                <div class="col-md-4">
                    <label class="form-label">Electrical supply from MERALCO?</label>
                    <select class="form-select" name="meralco">
                        <option value="">Select</option>
                        <option <?php echo $sel('meralco','Yes'); ?>>Yes</option>
                        <option <?php echo $sel('meralco','No'); ?>>No</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Telephone installation?</label>
                    <select class="form-select" name="telephone">
                        <option value="">Select</option>
                        <option <?php echo $sel('telephone','Yes'); ?>>Yes</option>
                        <option <?php echo $sel('telephone','No'); ?>>No</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Type of Toilet</label>
                    <select class="form-select" name="toilet_type">
                        <option value="">Select</option>
                        <option <?php echo $sel('toilet_type','Water-sealed toilet (di buhos)'); ?>>Water-sealed toilet (di buhos)</option>
                        <option <?php echo $sel('toilet_type','Open pit (hukay)'); ?>>Open pit (hukay)</option>
                        <option <?php echo $sel('toilet_type','Flush'); ?>>Flush</option>
                        <option <?php echo $sel('toilet_type','No toilet'); ?>>No toilet</option>
                        <option <?php echo $sel('toilet_type','Shared'); ?>>Shared</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Iodized Salt Used</label>
                    <select class="form-select" name="salt_type">
                        <option value="">Select</option>
                        <option <?php echo $sel('salt_type','Rock'); ?>>Rock</option>
                        <option <?php echo $sel('salt_type','Fine'); ?>>Fine</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-droplet me-2 text-danger"></i>Water Supply &amp; Food Production</h2>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <div class="form-label fw-medium mb-2">Water Supply</div>
                <div class="row g-2">
                    <?php foreach (array('Piped water system (NAWASA)','Dug well (balon)','Spring','Deep well') as $opt): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="water_sources[]" value="<?php echo escape($opt); ?>" id="ws_<?php echo escape(substr(md5($opt),0,6)); ?>" <?php echo $chk('water_sources', $opt); ?>>
                            <label class="form-check-label" for="ws_<?php echo escape(substr(md5($opt),0,6)); ?>"><?php echo escape($opt); ?></label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div>
                <div class="form-label fw-medium mb-2">Food Production</div>
                <div class="row g-2">
                    <?php foreach (array('Backyard home garden','Livestock','Poultry','Swine','Cattle/goat') as $opt): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="food_production[]" value="<?php echo escape($opt); ?>" id="fp_<?php echo escape(substr(md5($opt),0,6)); ?>" <?php echo $chk('food_production', $opt); ?>>
                            <label class="form-check-label" for="fp_<?php echo escape(substr(md5($opt),0,6)); ?>"><?php echo escape($opt); ?></label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-people me-2 text-danger"></i>Family Members</h2>
            <span class="badge text-bg-light border" id="memberCountBadge">0 added</span>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Add each household member. Name and relationship are required per member.</p>

            <div class="border rounded p-3 bg-light-subtle">
                <div class="small fw-semibold text-muted mb-2">New member</div>
                <div class="row g-2">
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Family No. <span class="text-danger">*</span></label>
                        <select id="m_family" class="form-select form-select-sm"></select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Relationship <span class="text-danger">*</span></label>
                        <select id="m_relationship" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="Husband">Husband</option>
                            <option value="Wife">Wife</option>
                            <option value="Child">Child</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-4">
                        <label class="form-label mb-1">Name <span class="text-danger">*</span></label>
                        <input id="m_name" class="form-control form-control-sm" placeholder="Full name">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Date of Birth</label>
                        <input id="m_dob" class="form-control form-control-sm" type="date">
                    </div>
                    <div class="col-md-3 col-sm-4">
                        <label class="form-label mb-1">Occupation</label>
                        <input id="m_occupation" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Income</label>
                        <input id="m_income" class="form-control form-control-sm" type="number" min="0" step="0.01" placeholder="0.00">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Immunization</label>
                        <select id="m_immunization" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="Complete">Complete</option>
                            <option value="Incomplete">Incomplete</option>
                            <option value="Not immunized">Not immunized</option>
                            <option value="Not applicable">Not applicable</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Feeding</label>
                        <select id="m_feeding" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="Breastfed">Breastfed</option>
                            <option value="Artificial">Artificial</option>
                            <option value="Mixed">Mixed</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Pregnant?</label>
                        <select id="m_pregnant" class="form-select form-select-sm">
                            <option value="No">No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">LMP</label>
                        <input id="m_lmp" class="form-control form-control-sm" type="date" disabled>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">EDD</label>
                        <input id="m_edd" class="form-control form-control-sm" type="date" disabled>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-outline-danger btn-sm" id="addMemberBtn"><i class="bi bi-person-plus me-1"></i>Add family member</button>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-sm align-middle mb-0" id="membersAddedTable">
                    <thead class="table-light">
                        <tr>
                            <th>Family No.</th>
                            <th>Relationship</th>
                            <th>Name</th>
                            <th>Date of Birth</th>
                            <th>Occupation</th>
                            <th>Income</th>
                            <th>Immunization</th>
                            <th>Feeding</th>
                            <th>Pregnant?</th>
                            <th>LMP</th>
                            <th>EDD</th>
                            <th style="width:56px;"></th>
                        </tr>
                    </thead>
                    <tbody id="membersAddedBody">
                        <tr id="membersEmptyRow"><td colspan="12" class="text-center text-muted py-3">No family members added yet.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-heart-pulse me-2 text-danger"></i>Family Health</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Hospitalized in past year?</label>
                    <select class="form-select" name="hospitalized">
                        <option value="">Select</option>
                        <option <?php echo $sel('hospitalized','Yes'); ?>>Yes</option>
                        <option <?php echo $sel('hospitalized','No'); ?>>No</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hospitalization date</label>
                    <input class="form-control" type="date" name="hospitalization_date" value="<?php echo escape($val('hospitalization_date')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Reason</label>
                    <input class="form-control" name="hospitalization_reason" value="<?php echo escape($val('hospitalization_reason')); ?>" placeholder="Reason for hospitalization">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Family member died in past year?</label>
                    <select class="form-select" name="member_died">
                        <option value="">Select</option>
                        <option <?php echo $sel('member_died','Yes'); ?>>Yes</option>
                        <option <?php echo $sel('member_died','No'); ?>>No</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Deceased member's name</label>
                    <input class="form-control" name="deceased_name" value="<?php echo escape($val('deceased_name')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date of death</label>
                    <input class="form-control" type="date" name="death_date" value="<?php echo escape($val('death_date')); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Details</label>
                    <input class="form-control" name="death_details" value="<?php echo escape($val('death_details')); ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0"><i class="bi bi-clipboard2-pulse me-2 text-danger"></i>Family Planning</h2>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <?php
                    $methodVal = (string)$val('family_method');
                    $knownMethods = array('Pills','Condom','IUD','Injectable','Implant','Ligation','Vasectomy','Natural','Other');
                    $isOtherMethod = ($methodVal === 'Other') || ($methodVal !== '' && !in_array($methodVal, $knownMethods, true));
                    $methodOtherVal = (string)$val('family_method_other', '');
                    if ($isOtherMethod && $methodOtherVal === '' && $methodVal !== 'Other') { $methodOtherVal = $methodVal; }
                ?>
                <div class="col-md-4">
                    <label class="form-label">Method</label>
                    <select class="form-select" name="family_method" id="family_method">
                        <option value="">Select</option>
                        <option <?php echo ($methodVal === 'Pills') ? 'selected' : ''; ?>>Pills</option>
                        <option <?php echo ($methodVal === 'Condom') ? 'selected' : ''; ?>>Condom</option>
                        <option <?php echo ($methodVal === 'IUD') ? 'selected' : ''; ?>>IUD</option>
                        <option <?php echo ($methodVal === 'Injectable') ? 'selected' : ''; ?>>Injectable</option>
                        <option <?php echo ($methodVal === 'Implant') ? 'selected' : ''; ?>>Implant</option>
                        <option <?php echo ($methodVal === 'Ligation') ? 'selected' : ''; ?>>Ligation</option>
                        <option <?php echo ($methodVal === 'Vasectomy') ? 'selected' : ''; ?>>Vasectomy</option>
                        <option <?php echo ($methodVal === 'Natural') ? 'selected' : ''; ?>>Natural</option>
                        <option <?php echo $isOtherMethod ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-4" id="familyMethodOtherWrap" style="<?php echo $isOtherMethod ? '' : 'display:none;'; ?>">
                    <label class="form-label">Specify method</label>
                    <input class="form-control" name="family_method_other" id="family_method_other" value="<?php echo escape($methodOtherVal); ?>" placeholder="Enter method">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date Started</label>
                    <input class="form-control" type="date" name="method_start_date" value="<?php echo escape($val('method_start_date')); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date of Ligation</label>
                    <input class="form-control" type="date" name="ligation_date" value="<?php echo escape($val('ligation_date')); ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="<?php echo escape(route('household.list')); ?>" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-danger" type="submit" name="save_household" value="1" id="saveHouseholdBtn"><i class="bi bi-save me-1"></i><?php echo escape($submitLabelText); ?></button>
    </div>
</form>

<?php if (!empty($message)): ?>
<script>
Swal.fire({
    icon: <?php echo json_encode(($messageType === 'success') ? 'success' : 'error'); ?>,
    title: <?php echo json_encode(($messageType === 'success') ? 'Saved' : 'Error'); ?>,
    text: <?php echo json_encode($message); ?>,
    confirmButtonColor: '#800020'
});
</script>
<?php endif; ?>

<script>
(function() {
    var familyCountInput = document.getElementById("family_count");
    var mFamily = document.getElementById("m_family");
    var addBtn = document.getElementById("addMemberBtn");
    var addedBody = document.getElementById("membersAddedBody");
    var form = document.getElementById("householdForm");
    var saveBtn = document.getElementById("saveHouseholdBtn");
    var pregnant = document.getElementById("m_pregnant");
    var lmp = document.getElementById("m_lmp");
    var edd = document.getElementById("m_edd");
    var memberCountBadge = document.getElementById("memberCountBadge");
    var familyMethod = document.getElementById("family_method");
    var familyMethodOtherWrap = document.getElementById("familyMethodOtherWrap");
    var familyMethodOther = document.getElementById("family_method_other");

    function syncFamilyMethod() {
        var isOther = familyMethod && familyMethod.value === 'Other';
        if (familyMethodOtherWrap) { familyMethodOtherWrap.style.display = isOther ? '' : 'none'; }
        if (familyMethodOther) {
            familyMethodOther.disabled = !isOther;
            if (!isOther) { familyMethodOther.value = ''; }
        }
    }

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function trim(str) {
        return String(str == null ? '' : str).replace(/^\s+|\s+$/g, '');
    }

    function updateMemberCount() {
        var n = addedBody.querySelectorAll('tr.member-row').length;
        if (memberCountBadge) { memberCountBadge.textContent = n + (n === 1 ? ' added' : ' added'); }
    }

    function ensureEmptyRow() {
        if (addedBody.querySelectorAll('tr.member-row').length === 0) {
            if (!document.getElementById('membersEmptyRow')) {
                var tr = document.createElement('tr');
                tr.id = 'membersEmptyRow';
                tr.innerHTML = '<td colspan="12" class="text-center text-muted py-3">No family members added yet.</td>';
                addedBody.appendChild(tr);
            }
        } else {
            var empty = document.getElementById('membersEmptyRow');
            if (empty && empty.parentNode) { empty.parentNode.removeChild(empty); }
        }
        updateMemberCount();
    }

    function syncPregnancyFields() {
        var isPregnant = pregnant.value === 'Yes';
        lmp.disabled = !isPregnant;
        edd.disabled = !isPregnant;
        if (!isPregnant) { lmp.value = ''; edd.value = ''; }
    }

    function updateFamilyOptions() {
        var count = parseInt(familyCountInput.value, 10) || 1;
        if (count < 1) { count = 1; }
        var prev = mFamily.value;
        mFamily.innerHTML = "";
        for (var i = 1; i <= count; i++) {
            var opt = document.createElement("option");
            opt.value = i;
            opt.textContent = "Family " + i;
            mFamily.appendChild(opt);
        }
        mFamily.value = (prev && parseInt(prev, 10) <= count) ? prev : "1";

        var rows = addedBody.querySelectorAll('tr.member-row');
        for (var r = 0; r < rows.length; r++) {
            var hid = rows[r].querySelector('input[name="member_family[]"]');
            var cell = rows[r].querySelector('td.family-cell');
            if (hid) {
                var val = parseInt(hid.value, 10) || 1;
                if (val > count) { val = count; }
                if (val < 1) { val = 1; }
                hid.value = String(val);
                if (cell) { cell.innerHTML = 'Family ' + esc(val) + '<input type="hidden" name="member_family[]" value="' + esc(val) + '">'; }
            }
        }
    }

    function clearMemberForm() {
        document.getElementById("m_relationship").value = "";
        document.getElementById("m_name").value = "";
        document.getElementById("m_dob").value = "";
        document.getElementById("m_occupation").value = "";
        document.getElementById("m_income").value = "";
        document.getElementById("m_immunization").value = "";
        document.getElementById("m_feeding").value = "";
        pregnant.value = "No";
        lmp.value = "";
        edd.value = "";
        syncPregnancyFields();
        document.getElementById("m_name").focus();
    }

    addBtn.addEventListener("click", function() {
        var name = trim(document.getElementById("m_name").value);
        var relationship = document.getElementById("m_relationship").value;
        if (name === "") {
            Swal.fire({icon:'warning', title:'Name required', text:"Please enter the member's name.", confirmButtonColor:'#800020'});
            return;
        }
        if (relationship === "") {
            Swal.fire({icon:'warning', title:'Relationship required', text:'Please select a relationship.', confirmButtonColor:'#800020'});
            return;
        }
        addMemberRow({
            family_no: mFamily.value || "1",
            relationship: relationship,
            full_name: name,
            dob: document.getElementById("m_dob").value,
            occupation: document.getElementById("m_occupation").value,
            income: document.getElementById("m_income").value,
            immunization: document.getElementById("m_immunization").value,
            feeding: document.getElementById("m_feeding").value,
            pregnant: pregnant.value || "No",
            lmp: lmp.value,
            edd: edd.value
        });
        clearMemberForm();
    });

    addedBody.addEventListener("click", function(e) {
        var target = e.target || e.srcElement;
        while (target && target !== addedBody && !(target.className && String(target.className).indexOf("remove-row") !== -1)) {
            target = target.parentNode;
        }
        if (target && target !== addedBody && String(target.className).indexOf("remove-row") !== -1) {
            var tr = target;
            while (tr && tr.nodeName !== "TR") { tr = tr.parentNode; }
            if (tr) {
                Swal.fire({
                    title: 'Remove member?',
                    text: 'This member row will be removed from the list.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#800020',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Remove'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        if (tr.parentNode) { tr.parentNode.removeChild(tr); }
                        ensureEmptyRow();
                    }
                });
            }
        }
    });

    pregnant.addEventListener('change', syncPregnancyFields);
    if (familyMethod) { familyMethod.addEventListener('change', syncFamilyMethod); }
    familyCountInput.addEventListener("input", updateFamilyOptions);
    familyCountInput.addEventListener("change", updateFamilyOptions);
    form.addEventListener('submit', function() {
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Saving...';
        }
    });
    function addMemberRow(data) {
        var family = data.family_no || mFamily.value || "1";
        var relationship = data.relationship || "";
        var name = trim(data.full_name || "");
        var dob = data.dob || "";
        var occupation = data.occupation || "";
        var income = data.income || "";
        var immunization = data.immunization || "";
        var feeding = data.feeding || "";
        var pregnantVal = data.pregnant || "No";
        var lmpVal = data.lmp || "";
        var eddVal = data.edd || "";
        if (name === "") { return false; }
        var empty = document.getElementById('membersEmptyRow');
        if (empty && empty.parentNode) { empty.parentNode.removeChild(empty); }
        var tr = document.createElement("tr");
        tr.className = "member-row";
        tr.innerHTML =
            '<td class="family-cell">Family ' + esc(family) + '<input type="hidden" name="member_family[]" value="' + esc(family) + '"></td>' +
            '<td>' + esc(relationship) + '<input type="hidden" name="member_relationship[]" value="' + esc(relationship) + '"></td>' +
            '<td>' + esc(name) + '<input type="hidden" name="member_name[]" value="' + esc(name) + '"></td>' +
            '<td>' + esc(dob) + '<input type="hidden" name="member_dob[]" value="' + esc(dob) + '"></td>' +
            '<td>' + esc(occupation) + '<input type="hidden" name="member_occupation[]" value="' + esc(occupation) + '"></td>' +
            '<td>' + esc(income) + '<input type="hidden" name="member_income[]" value="' + esc(income) + '"></td>' +
            '<td>' + esc(immunization) + '<input type="hidden" name="member_immunization[]" value="' + esc(immunization) + '"></td>' +
            '<td>' + esc(feeding) + '<input type="hidden" name="member_feeding_method[]" value="' + esc(feeding) + '"></td>' +
            '<td>' + esc(pregnantVal) + '<input type="hidden" name="member_pregnant[]" value="' + esc(pregnantVal) + '"></td>' +
            '<td>' + esc(lmpVal) + '<input type="hidden" name="member_lmp[]" value="' + esc(lmpVal) + '"></td>' +
            '<td>' + esc(eddVal) + '<input type="hidden" name="member_edd[]" value="' + esc(eddVal) + '"></td>' +
            '<td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm remove-row" aria-label="Remove member"><i class="bi bi-x-lg"></i></button></td>';
        addedBody.appendChild(tr);
        ensureEmptyRow();
        return true;
    }

    var initialMembers = <?php echo json_encode($memberRows); ?>;
    updateFamilyOptions();
    syncPregnancyFields();
    syncFamilyMethod();
    if (initialMembers && initialMembers.length) {
        for (var im = 0; im < initialMembers.length; im++) { addMemberRow(initialMembers[im]); }
    }
    ensureEmptyRow();
})();
</script>
