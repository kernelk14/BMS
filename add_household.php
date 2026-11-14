<?php
session_start();
require_once __DIR__ . "/config.php";

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$username = isset($_SESSION["uname"]) ? $_SESSION["uname"] : "USER";
$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_household"])) {
    $householdNo = trim(isset($_POST["household_no"]) ? $_POST["household_no"] : "");
    $familyCount = (int)(isset($_POST["family_count"]) ? $_POST["family_count"] : 0);

    if ($householdNo === "" || $familyCount < 1 || $familyCount > 100) {
        $message = "Enter a household number and a family count between 1 and 100.";
    } else {
        $conn->begin_transaction();

        try {
            // Household record
            $houseStatus = isset($_POST["house_status"]) ? $_POST["house_status"] : "";
            $drainage = isset($_POST["drainage"]) ? $_POST["drainage"] : "";
            $fence = isset($_POST["fence"]) ? $_POST["fence"] : "";
            $dwellingType = isset($_POST["dwelling_type"]) ? $_POST["dwelling_type"] : "";
            $meralco = isset($_POST["meralco"]) && $_POST["meralco"] === "Yes" ? 1 : 0;
            $telephone = isset($_POST["telephone"]) && $_POST["telephone"] === "Yes" ? 1 : 0;
            $toiletType = isset($_POST["toilet_type"]) ? $_POST["toilet_type"] : "";
            $saltType = isset($_POST["salt_type"]) ? $_POST["salt_type"] : "";

            $stmt = $conn->prepare(
                "INSERT INTO households
                (household_no, house_status, drainage, fence, dwelling_type,
                 meralco, telephone, toilet_type, salt_type)
                 VALUES (?, NULLIF(?, ''), NULLIF(?, ''), NULLIF(?, ''),
                 NULLIF(?, ''), ?, ?, NULLIF(?, ''), NULLIF(?, ''))"
            );
            if (!$stmt) {
                throw new Exception("Could not prepare household insert.");
            }

            $stmt->bind_param(
                "sssssiiss",
                $householdNo,
                $houseStatus,
                $drainage,
                $fence,
                $dwellingType,
                $meralco,
                $telephone,
                $toiletType,
                $saltType
            );
            $stmt->execute();
            $householdId = $conn->insert_id;
            $stmt->close();

            // Create family records.
            $familyIds = array();
            $stmt = $conn->prepare("INSERT INTO families (household_id) VALUES (?)");
            if (!$stmt) {
                throw new Exception("Could not prepare family insert.");
            }

            for ($familyNumber = 1; $familyNumber <= $familyCount; $familyNumber++) {
                $stmt->bind_param("i", $householdId);
                $stmt->execute();
                $familyIds[$familyNumber] = $conn->insert_id;
            }
            $stmt->close();

            // Save family members.
            $memberFamilies = isset($_POST["member_family"]) ? $_POST["member_family"] : array();
            $relationships = isset($_POST["member_relationship"]) ? $_POST["member_relationship"] : array();
            $names = isset($_POST["member_name"]) ? $_POST["member_name"] : array();
            $dobs = isset($_POST["member_dob"]) ? $_POST["member_dob"] : array();
            $occupations = isset($_POST["member_occupation"]) ? $_POST["member_occupation"] : array();
            $incomes = isset($_POST["member_income"]) ? $_POST["member_income"] : array();
            $immunizations = isset($_POST["member_immunization"]) ? $_POST["member_immunization"] : array();
            $feedingMethods = isset($_POST["member_feeding_method"]) ? $_POST["member_feeding_method"] : array();
            $pregnancies = isset($_POST["member_pregnant"]) ? $_POST["member_pregnant"] : array();
            $lmps = isset($_POST["member_lmp"]) ? $_POST["member_lmp"] : array();
            $edds = isset($_POST["member_edd"]) ? $_POST["member_edd"] : array();

            $memberStmt = $conn->prepare(
                "INSERT INTO family_members
                (family_id, relationship, full_name, date_of_birth,
                 occupation, income, immunization, feeding_method)
                 VALUES (?, ?, ?, NULLIF(?, ''), NULLIF(?, ''),
                 NULLIF(?, ''), NULLIF(?, ''), NULLIF(?, ''))"
            );
            if (!$memberStmt) {
                throw new Exception("Could not prepare family-member insert.");
            }

            $savedMembers = array();

            for ($i = 0; $i < count($names); $i++) {
                $name = trim(isset($names[$i]) ? $names[$i] : "");
                if ($name === "") {
                    continue;
                }

                $familyNumber = (int)(isset($memberFamilies[$i]) ? $memberFamilies[$i] : 1);
                if (!isset($familyIds[$familyNumber])) {
                    throw new Exception("A family member has an invalid family number.");
                }

                $familyId = $familyIds[$familyNumber];
                $relationship = isset($relationships[$i]) ? $relationships[$i] : "Other";
                $dob = isset($dobs[$i]) ? $dobs[$i] : "";
                $occupation = isset($occupations[$i]) ? $occupations[$i] : "";
                $income = isset($incomes[$i]) ? $incomes[$i] : "";
                $immunization = isset($immunizations[$i]) ? $immunizations[$i] : "";
                $feeding = isset($feedingMethods[$i]) ? $feedingMethods[$i] : "";

                $memberStmt->bind_param(
                    "isssssss",
                    $familyId,
                    $relationship,
                    $name,
                    $dob,
                    $occupation,
                    $income,
                    $immunization,
                    $feeding
                );
                $memberStmt->execute();
                $memberId = $conn->insert_id;

                $savedMembers[] = array(
                    "member_id" => $memberId,
                    "pregnant" => isset($pregnancies[$i]) ? $pregnancies[$i] : "No",
                    "lmp" => isset($lmps[$i]) ? $lmps[$i] : "",
                    "edd" => isset($edds[$i]) ? $edds[$i] : ""
                );
            }
            $memberStmt->close();

            // Save maternal health details for members marked pregnant.
            $maternalStmt = $conn->prepare(
                "INSERT INTO maternal_health (member_id, is_pregnant, lmp, edd)
                 VALUES (?, 1, NULLIF(?, ''), NULLIF(?, ''))"
            );
            if (!$maternalStmt) {
                throw new Exception("Could not prepare maternal-health insert.");
            }

            foreach ($savedMembers as $member) {
                if ($member["pregnant"] === "Yes") {
                    $memberId = $member["member_id"];
                    $lmp = $member["lmp"];
                    $edd = $member["edd"];
                    $maternalStmt->bind_param("iss", $memberId, $lmp, $edd);
                    $maternalStmt->execute();
                }
            }
            $maternalStmt->close();

            // Save selected household water sources.
            if (isset($_POST["water_sources"]) && is_array($_POST["water_sources"])) {
                $stmt = $conn->prepare(
                    "INSERT INTO household_water_sources (household_id, water_source)
                     VALUES (?, ?)"
                );
                foreach ($_POST["water_sources"] as $waterSource) {
                    $stmt->bind_param("is", $householdId, $waterSource);
                    $stmt->execute();
                }
                $stmt->close();
            }

            // Save selected food production types.
            if (isset($_POST["food_production"]) && is_array($_POST["food_production"])) {
                $stmt = $conn->prepare(
                    "INSERT INTO household_food_production (household_id, production_type)
                     VALUES (?, ?)"
                );
                foreach ($_POST["food_production"] as $productionType) {
                    $stmt->bind_param("is", $householdId, $productionType);
                    $stmt->execute();
                }
                $stmt->close();
            }

            // Save hospitalization, if reported.
            if (isset($_POST["hospitalized"]) && $_POST["hospitalized"] === "Yes") {
                $reason = trim(isset($_POST["hospitalization_reason"])
                    ? $_POST["hospitalization_reason"] : "");
                $hospitalizationDate = isset($_POST["hospitalization_date"])
                    ? $_POST["hospitalization_date"] : "";

                if ($reason !== "") {
                    $stmt = $conn->prepare(
                        "INSERT INTO hospitalizations
                         (household_id, hospitalization_date, reason)
                         VALUES (?, NULLIF(?, ''), ?)"
                    );
                    $stmt->bind_param("iss", $householdId, $hospitalizationDate, $reason);
                    $stmt->execute();
                    $stmt->close();
                }
            }

            // Save death record, if reported.
            if (isset($_POST["member_died"]) && $_POST["member_died"] === "Yes") {
                $deceasedName = trim(isset($_POST["deceased_name"]) ? $_POST["deceased_name"] : "");
                $deathDate = isset($_POST["death_date"]) ? $_POST["death_date"] : "";
                $deathDetails = trim(isset($_POST["death_details"]) ? $_POST["death_details"] : "");

                if ($deceasedName !== "") {
                    $stmt = $conn->prepare(
                        "INSERT INTO family_deaths
                         (household_id, member_name, death_date, details)
                         VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''))"
                    );
                    $stmt->bind_param(
                        "isss",
                        $householdId,
                        $deceasedName,
                        $deathDate,
                        $deathDetails
                    );
                    $stmt->execute();
                    $stmt->close();
                }
            }

            // The form has one family-planning section; associate it with family 1.
            $method = trim(isset($_POST["family_method"]) ? $_POST["family_method"] : "");
            if ($method !== "") {
                $firstFamilyId = $familyIds[1];
                $dateStarted = isset($_POST["method_start_date"]) ? $_POST["method_start_date"] : "";
                $ligationDate = isset($_POST["ligation_date"]) ? $_POST["ligation_date"] : "";

                $stmt = $conn->prepare(
                    "INSERT INTO family_planning
                     (family_id, method, date_started, date_of_ligation)
                     VALUES (?, ?, NULLIF(?, ''), NULLIF(?, ''))"
                );
                $stmt->bind_param(
                    "isss",
                    $firstFamilyId,
                    $method,
                    $dateStarted,
                    $ligationDate
                );
                $stmt->execute();
                $stmt->close();
            }

            $conn->commit();
            $message = "Household details saved successfully.";
            $messageType = "success";
        } catch (Exception $e) {
            $conn->rollback();
            $message = "Could not save the household. Check the form data and database schema.";
            $messageType = "danger";
            error_log($e->getMessage());
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Household</title>
    <link href="assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #fff;
        }

        .topbar {
            height: 58px;
            background: #870d0d;
            color: #fff;
        }

        .brand {
            width: 220px;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.1;
        }

        .sidebar {
            width: 220px;
            min-height: calc(100vh - 58px);
            flex-shrink: 0;
            background: #292929;
        }

        .sidebar a {
            display: block;
            margin: 5px 10px;
            padding: 7px 10px;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #870d0d;
        }

        .sidebar-label {
            margin: 18px 10px 5px;
            color: #ccc;
            font-size: 11px;
        }

        .main-content {
            min-width: 0;
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 170px;
            }

            .brand {
                width: auto;
            }
        }
    </style>

</head>

<body class="bg-light">
    <header class="topbar d-flex align-items-center justify-content-between px-3">
        <div class="brand">🏛 BARANGAY TABORA<br>&nbsp;&nbsp;&nbsp;&nbsp;CITY</div>
        <div class="d-flex align-items-center gap-3">
            <small>Hello, <?php echo h($username); ?>!</small>
            <a href="logout.php" class="btn btn-dark btn-sm">Logout</a>
        </div>
    </header>

    <div class="d-flex">
        <aside class="sidebar py-2">
            <div class="m-2">
                <input class="form-control form-control-sm" type="search" placeholder="Search">
            </div>

            <a href="home.php">Dashboard</a>

            <div class="sidebar-label">Management Tools</div>
            <a href="add_household.php" class="active">Add Household</a>
            <a href="#">Households</a>
            <a href="#">Residents</a>
            <a href="#">Officials</a>

            <div class="sidebar-label">Management Tasks</div>
            <a href="#">Clearances</a>
            <a href="#">Certificates</a>
            <a href="#">Blotter Reports</a>
            <a href="#">Announcements</a>
            <a href="#">Reports</a>
        </aside>

        <main class="main-content flex-grow-1 p-3 p-md-4">
            <h1 class="h2 fw-bold mb-4">Add Household Details</h1>
            <div class="container py-4">
                <?php if ($message !== ""): ?>
                    <div class="alert alert-<?php echo h($messageType); ?>">
                        <?php echo h($message); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="add_household.php">
                    <h2 class="h5">Household</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Household No.</label>
                            <input class="form-control" name="household_no" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. of Families in Household</label>
                            <input class="form-control" type="number" name="family_count"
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
                    <p class="text-muted">
                        Choose which family each member belongs to. Add one row per member.
                    </p>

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
                                    <td>
                                        <select class="form-select" name="member_family[]" required></select>
                                    </td>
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
                                    <td>
                                        <button class="btn btn-outline-danger btn-sm remove-row"
                                            type="button" aria-label="Remove member">×</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <script>
                        (function() {
                            var tableBody = document.querySelector("#membersTable tbody");
                            var familyCountInput = document.getElementById("family_count");

                            function updateFamilyOptions() {
                                var count = parseInt(familyCountInput.value, 10) || 1;
                                count = Math.max(1, count);

                                document.querySelectorAll('select[name="member_family[]"]').forEach(function(select) {
                                    var previousValue = select.value;
                                    select.innerHTML = "";

                                    for (var i = 1; i <= count; i++) {
                                        var option = document.createElement("option");
                                        option.value = i;
                                        option.textContent = "Family " + i;
                                        select.appendChild(option);
                                    }

                                    select.value = previousValue <= count ? previousValue : "1";
                                });
                            }

                            document.getElementById("addMember").addEventListener("click", function() {
                                var newRow = tableBody.rows[0].cloneNode(true);

                                newRow.querySelectorAll("input").forEach(function(input) {
                                    input.value = "";
                                });

                                newRow.querySelectorAll("select").forEach(function(select) {
                                    select.selectedIndex = 0;
                                });

                                tableBody.appendChild(newRow);
                                updateFamilyOptions();
                            });

                            tableBody.addEventListener("click", function(event) {
                                if (event.target.classList.contains("remove-row") && tableBody.rows.length > 1) {
                                    event.target.closest("tr").remove();
                                }
                            });

                            familyCountInput.addEventListener("input", updateFamilyOptions);
                            updateFamilyOptions();
                        })();
                    </script>

                    <button class="btn btn-outline-primary btn-sm mb-4" type="button" id="addMember">
                        Add Member
                    </button>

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

                    <button class="btn btn-danger" type="submit" name="save_household" value="1">
                        Save Household
                    </button>
                </form>
            </div>
        </main>
        <script>
            document.getElementById("addMember").addEventListener("click", function() {
                var body = document.querySelector("#membersTable tbody");
                var row = body.rows[0].cloneNode(true);

                row.querySelectorAll("input").forEach(function(input) {
                    input.value = input.name === "member_family[]" ? "1" : "";
                });
                row.querySelectorAll("select").forEach(function(select) {
                    select.selectedIndex = 0;
                });

                body.appendChild(row);
            });

            document.querySelector("#membersTable tbody").addEventListener("click", function(event) {
                if (event.target.classList.contains("remove-row") && this.rows.length > 1) {
                    event.target.closest("tr").remove();
                }
            });
        </script>
</body>

</html>