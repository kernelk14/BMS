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

<h1 class="h2 fw-bold mb-4">Add Household Details</h1>
<div class="container py-2 px-0">
    <form method="post" action="<?php echo escape(route('household.store')); ?>">
        <?php echo isset($csrf_field) ? $csrf_field : csrf_field(); ?>
        <h2 class="h5">Household</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Household No.</label>
                <input class="form-control" name="household_no" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">No. of Families in Household</label>
                <input class="form-control" type="number" name="family_count" id="family_count"
                    min="1" max="100" value="1" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">House</label>
                <select class="form-select" name="house_status">
                    <option value="">Select</option>
                    <option>Owned</option>
                    <option>Rented</option>
                    <option>Mortgaged</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Drainage</label>
                <select class="form-select" name="drainage">
                    <option value="">Select</option>
                    <option>Open</option>
                    <option>Blind</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fence</label>
                <select class="form-select" name="fence">
                    <option value="">Select</option>
                    <option>Present and adequate</option>
                    <option>None</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Type of Dwelling</label>
                <select class="form-select" name="dwelling_type">
                    <option value="">Select</option>
                    <option>Concrete</option>
                    <option>Semi-concrete</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Electrical supply from MERALCO?</label>
                <select class="form-select" name="meralco">
                    <option value="">Select</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Telephone installation?</label>
                <select class="form-select" name="telephone">
                    <option value="">Select</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Type of Toilet</label>
                <select class="form-select" name="toilet_type">
                    <option value="">Select</option>
                    <option>Water-sealed toilet (di buhos)</option>
                    <option>Open pit (hukay)</option>
                    <option>Flush</option>
                    <option>No toilet</option>
                    <option>Shared</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Iodized Salt Used</label>
                <select class="form-select" name="salt_type">
                    <option value="">Select</option>
                    <option>Rock</option>
                    <option>Fine</option>
                </select>
            </div>
        </div>

        <h2 class="h5">Water Supply</h2>
        <div class="mb-4">
            <label class="me-3"><input type="checkbox" name="water_sources[]" value="Piped water system (NAWASA)"> Piped water system (NAWASA)</label>
            <label class="me-3"><input type="checkbox" name="water_sources[]" value="Dug well (balon)"> Dug well (balon)</label>
            <label class="me-3"><input type="checkbox" name="water_sources[]" value="Spring"> Spring</label>
            <label class="me-3"><input type="checkbox" name="water_sources[]" value="Deep well"> Deep well</label>
        </div>

        <h2 class="h5">Food Production</h2>
        <div class="mb-4">
            <label class="me-3"><input type="checkbox" name="food_production[]" value="Backyard home garden"> Backyard home garden</label>
            <label class="me-3"><input type="checkbox" name="food_production[]" value="Livestock"> Livestock</label>
            <label class="me-3"><input type="checkbox" name="food_production[]" value="Poultry"> Poultry</label>
            <label class="me-3"><input type="checkbox" name="food_production[]" value="Swine"> Swine</label>
            <label class="me-3"><input type="checkbox" name="food_production[]" value="Cattle/goat"> Cattle/goat</label>
        </div>

        <h2 class="h5">Family Members</h2>

        <div class="card mb-3">
            <div class="card-body">
                <h3 class="h6 mb-3">Register a family member</h3>
                <div class="row g-2">
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Family No.</label>
                        <select id="m_family" class="form-select form-select-sm"></select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Relationship</label>
                        <select id="m_relationship" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="Husband">Husband</option>
                            <option value="Wife">Wife</option>
                            <option value="Child">Child</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-4">
                        <label class="form-label mb-1">Name</label>
                        <input id="m_name" class="form-control form-control-sm" type="text">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Date of Birth</label>
                        <input id="m_dob" class="form-control form-control-sm" type="date">
                    </div>
                    <div class="col-md-3 col-sm-4">
                        <label class="form-label mb-1">Occupation</label>
                        <input id="m_occupation" class="form-control form-control-sm" type="text">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">Income</label>
                        <input id="m_income" class="form-control form-control-sm" type="number" min="0" step="0.01">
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
                        <input id="m_lmp" class="form-control form-control-sm" type="date">
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <label class="form-label mb-1">EDD</label>
                        <input id="m_edd" class="form-control form-control-sm" type="date">
                    </div>
                </div>
                <button type="button" class="btn btn-primary mt-3" id="addMemberBtn">Add family member</button>
            </div>
        </div>

        <hr class="my-3">

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle" id="membersAddedTable">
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
                        <th></th>
                    </tr>
                </thead>
                <tbody id="membersAddedBody">
                    <tr id="membersEmptyRow"><td colspan="12" class="text-center text-muted">No family members added yet.</td></tr>
                </tbody>
            </table>
        </div>

        <h2 class="h5">Family Health</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Hospitalized in past year?</label>
                <select class="form-select" name="hospitalized">
                    <option value="">Select</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Hospitalization date</label>
                <input class="form-control" type="date" name="hospitalization_date">
            </div>
            <div class="col-md-4">
                <label class="form-label">Reason</label>
                <input class="form-control" name="hospitalization_reason">
            </div>
            <div class="col-md-3">
                <label class="form-label">Family member died in past year?</label>
                <select class="form-select" name="member_died">
                    <option value="">Select</option>
                    <option>Yes</option>
                    <option>No</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Deceased member's name</label>
                <input class="form-control" name="deceased_name">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date of death</label>
                <input class="form-control" type="date" name="death_date">
            </div>
            <div class="col-md-3">
                <label class="form-label">Details</label>
                <input class="form-control" name="death_details">
            </div>
        </div>

        <h2 class="h5">Family Planning</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Method</label>
                <input class="form-control" name="family_method">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date Started</label>
                <input class="form-control" type="date" name="method_start_date">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Ligation</label>
                <input class="form-control" type="date" name="ligation_date">
            </div>
        </div>

        <button class="btn btn-danger" type="submit" name="save_household" value="1">Save Household</button>
    </form>
</div>

<script>
(function() {
    var familyCountInput = document.getElementById("family_count");
    var mFamily = document.getElementById("m_family");
    var addBtn = document.getElementById("addMemberBtn");
    var addedBody = document.getElementById("membersAddedBody");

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

    function ensureEmptyRow() {
        if (addedBody.querySelectorAll('tr.member-row').length === 0) {
            if (!document.getElementById('membersEmptyRow')) {
                var tr = document.createElement('tr');
                tr.id = 'membersEmptyRow';
                tr.innerHTML = '<td colspan="12" class="text-center text-muted">No family members added yet.</td>';
                addedBody.appendChild(tr);
            }
        } else {
            var empty = document.getElementById('membersEmptyRow');
            if (empty && empty.parentNode) { empty.parentNode.removeChild(empty); }
        }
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
        document.getElementById("m_pregnant").value = "No";
        document.getElementById("m_lmp").value = "";
        document.getElementById("m_edd").value = "";
    }

    addBtn.addEventListener("click", function() {
        var family = mFamily.value || "1";
        var relationship = document.getElementById("m_relationship").value;
        var name = trim(document.getElementById("m_name").value);
        var dob = document.getElementById("m_dob").value;
        var occupation = document.getElementById("m_occupation").value;
        var income = document.getElementById("m_income").value;
        var immunization = document.getElementById("m_immunization").value;
        var feeding = document.getElementById("m_feeding").value;
        var pregnant = document.getElementById("m_pregnant").value || "No";
        var lmp = document.getElementById("m_lmp").value;
        var edd = document.getElementById("m_edd").value;

        if (name === "") {
            alert("Please enter the member's name.");
            return;
        }
        if (relationship === "") {
            alert("Please select a relationship.");
            return;
        }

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
            '<td>' + esc(pregnant) + '<input type="hidden" name="member_pregnant[]" value="' + esc(pregnant) + '"></td>' +
            '<td>' + esc(lmp) + '<input type="hidden" name="member_lmp[]" value="' + esc(lmp) + '"></td>' +
            '<td>' + esc(edd) + '<input type="hidden" name="member_edd[]" value="' + esc(edd) + '"></td>' +
            '<td><button type="button" class="btn btn-outline-danger btn-sm remove-row" aria-label="Remove member">-</button></td>';
        addedBody.appendChild(tr);
        clearMemberForm();
    });

    addedBody.addEventListener("click", function(e) {
        var target = e.target || e.srcElement;
        if (target && target.className && target.className.indexOf("remove-row") !== -1) {
            var tr = target;
            while (tr && tr.nodeName !== "TR") { tr = tr.parentNode; }
            if (tr && tr.parentNode) { tr.parentNode.removeChild(tr); }
            ensureEmptyRow();
        }
    });

    familyCountInput.addEventListener("input", updateFamilyOptions);
    familyCountInput.addEventListener("change", updateFamilyOptions);
    updateFamilyOptions();
})();
</script>
