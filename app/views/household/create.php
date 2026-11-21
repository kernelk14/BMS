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
        <p class="text-muted">Choose which family each member belongs to. Add one row per member.</p>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle" id="membersTable">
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
                <tbody>
                    <tr>
                        <td><select class="form-select" name="member_family[]" required></select></td>
                        <td>
                            <select class="form-select" name="member_relationship[]" required>
                                <option value="">Select</option>
                                <option value="Husband">Husband</option>
                                <option value="Wife">Wife</option>
                                <option value="Child">Child</option>
                                <option value="Other">Other</option>
                            </select>
                        </td>
                        <td><input class="form-control" name="member_name[]" required></td>
                        <td><input class="form-control" type="date" name="member_dob[]"></td>
                        <td><input class="form-control" name="member_occupation[]"></td>
                        <td><input class="form-control" type="number" name="member_income[]" min="0" step="0.01"></td>
                        <td>
                            <select class="form-select" name="member_immunization[]">
                                <option value="">Select</option>
                                <option value="Complete">Complete</option>
                                <option value="Incomplete">Incomplete</option>
                                <option value="Not immunized">Not immunized</option>
                                <option value="Not applicable">Not applicable</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-select" name="member_feeding_method[]">
                                <option value="">Select</option>
                                <option value="Breastfed">Breastfed</option>
                                <option value="Artificial">Artificial</option>
                                <option value="Mixed">Mixed</option>
                            </select>
                        </td>
                        <td>
                            <select class="form-select" name="member_pregnant[]">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </td>
                        <td><input class="form-control" type="date" name="member_lmp[]"></td>
                        <td><input class="form-control" type="date" name="member_edd[]"></td>
                        <td><button class="btn btn-outline-danger btn-sm remove-row" type="button" aria-label="Remove member">-</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button class="btn btn-outline-primary btn-sm mb-4" type="button" id="addMember">Add Member</button>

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
    var tableBody = document.querySelector("#membersTable tbody");
    var familyCountInput = document.getElementById("family_count");

    function updateFamilyOptions() {
        var count = parseInt(familyCountInput.value, 10) || 1;
        count = Math.max(1, count);
        var selects = document.querySelectorAll('select[name="member_family[]"]');
        for (var s = 0; s < selects.length; s++) {
            var select = selects[s];
            var previousValue = select.value;
            select.innerHTML = "";
            for (var i = 1; i <= count; i++) {
                var option = document.createElement("option");
                option.value = i;
                option.textContent = "Family " + i;
                select.appendChild(option);
            }
            select.value = (previousValue && parseInt(previousValue, 10) <= count) ? previousValue : "1";
        }
    }

    document.getElementById("addMember").addEventListener("click", function() {
        var newRow = tableBody.rows[0].cloneNode(true);
        var inputs = newRow.querySelectorAll("input");
        for (var i = 0; i < inputs.length; i++) { inputs[i].value = ""; }
        var selects = newRow.querySelectorAll("select");
        for (var j = 0; j < selects.length; j++) { selects[j].selectedIndex = 0; }
        tableBody.appendChild(newRow);
        updateFamilyOptions();
    });

    tableBody.addEventListener("click", function(event) {
        var target = event.target || event.srcElement;
        if (target && target.className && target.className.indexOf("remove-row") !== -1 && tableBody.rows.length > 1) {
            var tr = target;
            while (tr && tr.nodeName !== "TR") { tr = tr.parentNode; }
            if (tr) { tr.parentNode.removeChild(tr); }
        }
    });

    familyCountInput.addEventListener("input", updateFamilyOptions);
    familyCountInput.addEventListener("change", updateFamilyOptions);
    updateFamilyOptions();
})();
</script>
