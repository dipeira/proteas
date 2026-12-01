<?php
// Generic CRUD page created for Proteas
////////////////////////////////////////
// CRUD OPTIONS
////////////////////////////////////////
// Table name to generate CRUD for
$table = 'postgrad';
// Columns to be displayed on list view
$table_list_columns = array('category','title','idryma','aitisi_protocol','gnhsiothta','synafeia');
// Columns to be hidden on edit view
$hide_edit_columns = array('id', 'afm');
// Columns to be skipped on add view
$skip_add_columns  = array('id', 'updated');
// Page display name
$page_name = "Μεταπτυχιακοί Τίτλοι";
// Search column (WHERE column = $_GET['column'])
$search_column = 'afm';
////////////////////////////////////////

// Demand authorization                
require "../tools/class.login.php";
$log = new logmein();
if($log->logincheck($_SESSION['loggedin']) == false) {
  header("Location: ../tools/login.php");
}
header('Content-type: text/html; charset=utf-8');
require_once "../config.php";
require_once "../include/functions.php";

// Connect to the database
$mysqli = new mysqli($db_host, $db_user, $db_password, $db_name);
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

// Get table columns with comments
$query = "
    SELECT COLUMN_NAME, COLUMN_COMMENT, DATA_TYPE, COLUMN_TYPE 
    FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = '$db_name' AND TABLE_NAME = '$table'
";
$result = $mysqli->query($query);
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        
        // Filter the columns to exclude those in $skip_add_columns
        $filtered_columns = array_filter($columns, function($column) use ($skip_add_columns) {
            return !in_array($column['COLUMN_NAME'], $skip_add_columns);
        });
        
        // Get column names and values from the filtered columns
        $fields = implode(", ", array_column($filtered_columns, 'COLUMN_NAME'));
        $values = [];
        foreach ($filtered_columns as $column) {
            $column_name = $column['COLUMN_NAME'];
            $value = $_POST[$column_name] ?? ''; # Default to empty string if not set

            # Special handling for 'tinyint' columns (checkboxes)
            if ($column['DATA_TYPE'] === 'tinyint') {
                $value = isset($_POST[$column_name]) ? 1 : 0;
            } else {
                $value = $mysqli->real_escape_string($value);
            }
            $values[] = $value;
        }
        
        $values_str = implode("', '", $values);
        $query = "INSERT INTO $table ($fields) VALUES ('$values_str')";
        // echo $query;
        $mysqli->query($query);
        // Redirect to list view after successful creation
        $afm_value = $_POST[$search_column];
        $redirect_url = "?$search_column=$afm_value";
        header("Location: postgrad.php$redirect_url");
        exit;
    } elseif (isset($_POST['update'])) {
        $id = $_POST['id'];
        $updates = [];
        foreach ($columns as $column) {
            if ($column['COLUMN_NAME'] != 'id') {
                $columnName = $column['COLUMN_NAME'];
                
                // Special handling for 'updated' column - set to current timestamp
                if ($columnName == 'updated') {
                    $updates[] = "$columnName = NOW()";
                    continue;
                }
                
                $value = $_POST[$columnName];
                 
                // Check if the column is a checkbox (assuming 'tinyint' is used for checkboxes)
                if ($column['DATA_TYPE'] === 'tinyint') {
                    $value = isset($_POST[$columnName]) ? 1 : 0;
                } else {
                    $value = $mysqli->real_escape_string($value);
                }
                 
                $updates[] = "$columnName = '$value'";
            }
        }
        $query = "UPDATE $table SET " . implode(", ", $updates) . " WHERE id = $id";
        $mysqli->query($query);
        // Redirect to list view after successful update
        $afm_value = $_POST[$search_column];
        $redirect_url = "?$search_column=$afm_value";
        header("Location: postgrad.php$redirect_url");
        exit;
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        // Get afm before deleting to redirect properly
        $result = $mysqli->query("SELECT $search_column FROM $table WHERE id = $id");
        $row = $result->fetch_assoc();
        $afm_value = $row[$search_column];
        $query = "DELETE FROM $table WHERE id = $id";
        $mysqli->query($query);
        // Redirect to list view after successful deletion
        $redirect_url = "?$search_column=$afm_value";
        header("Location: postgrad.php$redirect_url");
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <LINK href="../css/style.css" rel="stylesheet" type="text/css">
    <LINK href="../css/jquery-ui.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="../js/jquery.js"></script>
    <script type="text/javascript" src="../js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="../js/jquery.tablesorter.min.js"></script>
    <title><?php echo $page_name; ?></title>
    <style>
        /* Postgrad page styling - matching employee.php */
        body {
            padding: 20px;
        }

        body h1.postgrad-title {
            font-size: 1.75rem !important;
            color: #0f3f66 !important;
            margin-bottom: 18px !important;
        }
        
        /* Main header styling */
        .imagetable th {
            background: linear-gradient(135deg, #4FC5D6 0%, #3BA8B8 50%, #2A8B9A 100%) !important;
            color: white;
            font-size: 1.125rem;
            font-weight: 700;
            padding: 14px 16px;
            text-transform: none;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15);
        }
        
        /* Table row styling */
        .imagetable tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .imagetable tbody tr:hover {
            background-color: #f8fafc;
        }
        
        /* Label cells styling - first column */
        .imagetable td:first-child {
            background: linear-gradient(90deg, #f0f9ff 0%, #e0f2fe 100%);
            font-weight: 600;
            color: #1e40af;
            padding: 12px 16px;
            border-right: 2px solid #bae6fd;
            width: 25%;
            vertical-align: top;
        }
        
        /* Data cells styling - second column */
        .imagetable td:nth-child(2) {
            padding: 12px 16px;
            color: #374151;
            vertical-align: top;
            background: #ffffff;
        }
        
        /* Alternate row styling for visual separation */
        .imagetable tbody tr:nth-child(even) td:first-child {
            background: linear-gradient(90deg, #e0f7fa 0%, #b2ebf2 100%);
        }
        
        /* Hover effect for rows */
        .imagetable tbody tr:hover td:nth-child(2) {
            background-color: #f8fafc;
        }
        
        /* Link styling */
        .imagetable a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .imagetable a:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }
        
        /* Form inputs */
        .imagetable input[type="text"],
        .imagetable input[type="date"],
        .imagetable input[type="submit"],
        .imagetable textarea,
        .imagetable select {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 9px 12px;
            font-size: 14px;
            color: #1f2937;
            background-color: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
            box-sizing: border-box;
        }

        .imagetable input[type="text"]:disabled,
        .imagetable input[type="date"]:disabled,
        .imagetable textarea:disabled,
        .imagetable select:disabled {
            background-color: #f1f5f9;
            color: #64748b;
            border-color: #e2e8f0;
            cursor: not-allowed;
        }
        
        .imagetable textarea {
            min-height: 88px;
            resize: vertical;
            line-height: 1.5;
        }
        
        .imagetable input[type="text"]:focus,
        .imagetable input[type="date"]:focus,
        .imagetable textarea:focus,
        .imagetable select:focus {
            outline: none;
            border-color: #4FC5D6;
            box-shadow: 0 0 0 3px rgba(79, 197, 214, 0.18);
        }
        
        /* Buttons styling */
        .imagetable button,
        .imagetable input[type="submit"],
        .imagetable input[type="button"] {
            background: linear-gradient(135deg, #4FC5D6 0%, #3BA8B8 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(79, 197, 214, 0.3);
            width: auto;
            margin: 0;
        }
        
        .imagetable button:hover,
        .imagetable input[type="submit"]:hover,
        .imagetable input[type="button"]:hover {
            background: linear-gradient(135deg, #3BA8B8 0%, #2A8B9A 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(79, 197, 214, 0.4);
        }
        
        .btn-link {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%) !important;
        }
        
        .btn-link a {
            color: white !important;
        }
        
        .btn-red {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
        }
        
        .btn-yellow {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        }
        
        /* Checkbox styling */
        .imagetable input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #4FC5D6;
            cursor: pointer;
            box-sizing: border-box;
            margin: 0;
        }

        /* Edit & Create form layout */
        .postgrad-form-wrapper {
            max-width: 780px;
            margin: 8px auto 28px;
        }

        .postgrad-form-table {
            width: 100% !important;
            margin: 0 auto;
        }

        .postgrad-form-table thead th {
            display: table-cell;
            padding: 16px 20px;
            font-size: 1.1rem;
            text-transform: none !important;
        }

        .postgrad-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .postgrad-form-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            letter-spacing: 0.3px;
        }

        .postgrad-form-table tbody td:first-child {
            width: 32%;
            min-width: 170px;
            vertical-align: middle;
            padding: 12px 18px;
        }

        .postgrad-form-table tbody td:first-child label {
            display: block;
            margin: 0;
            line-height: 1.35;
        }

        .postgrad-form-table tbody tr.is-textarea td:first-child {
            vertical-align: top;
            padding-top: 16px;
        }

        .postgrad-form-table tbody td:nth-child(2) {
            padding: 10px 18px;
            vertical-align: middle;
        }

        .postgrad-form-table .checkbox-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
            cursor: pointer;
            color: #475569;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .postgrad-form-table .readonly-value {
            display: inline-block;
            color: #475569;
            font-size: 0.875rem;
            background: #f1f5f9;
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .postgrad-form-table tbody tr.form-actions-row td {
            background: #f8fafc !important;
            border-right: none !important;
            border-top: 2px solid #e2e8f0 !important;
            padding: 14px 18px !important;
            width: auto !important;
        }

        .postgrad-form-table tbody tr.form-actions-row:hover td {
            background: #f8fafc !important;
            box-shadow: none;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .postgrad-form-table tbody tr.form-actions-row td a.btn-back-list {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
            color: #334155 !important;
            background: #e2e8f0;
            text-decoration: none !important;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
        }

        .postgrad-form-table tbody tr.form-actions-row td a.btn-back-list:hover {
            background: #cbd5e1;
            color: #0f172a !important;
            text-decoration: none !important;
            transform: translateY(-1px);
        }

        .imagetable button.btn-save {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
            padding: 10px 24px;
            font-size: 0.9375rem;
        }

        .imagetable button.btn-save:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.35);
        }
        
        /* Modal-specific styling */
        #postgrad-modal .imagetable {
            width: 100%;
            margin: 0;
        }
        
        #postgrad-modal h1,
        #postgrad-modal h2 {
            color: #0f3f66;
            margin-top: 0;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .imagetable td:first-child {
                width: 30%;
            }
            .postgrad-form-table tbody td:first-child {
                width: 38%;
                min-width: 120px;
                padding: 10px 12px;
            }
            .postgrad-form-table tbody td:nth-child(2) {
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>

<?php
/**
 * Render an HTML input control for a database column in edit/create forms.
 */
function renderPostgradFormField(array $column, $value, bool $is_disabled): string {
    $name = $column['COLUMN_NAME'];
    $field_id = 'field_' . htmlspecialchars($name, ENT_QUOTES);
    $safe_name = htmlspecialchars($name, ENT_QUOTES);
    $disabled_attr = $is_disabled ? ' disabled' : '';

    switch ($column['DATA_TYPE']) {
        case 'varchar':
        case 'int':
            return "<input type='text' id='{$field_id}' name='{$safe_name}' value='" . htmlspecialchars((string)($value ?? ''), ENT_QUOTES) . "'{$disabled_attr}>";
        case 'date':
            return "<input type='date' id='{$field_id}' name='{$safe_name}' value='" . htmlspecialchars((string)($value ?? ''), ENT_QUOTES) . "'{$disabled_attr}>";
        case 'tinyint':
            $is_checked = ((int)$value === 1) ? ' checked' : '';
            return "<input type='checkbox' id='{$field_id}' name='{$safe_name}'{$is_checked}{$disabled_attr}>";
        case 'text':
            return "<textarea id='{$field_id}' name='{$safe_name}' rows='4' cols='80'{$disabled_attr}>" . htmlspecialchars((string)($value ?? ''), ENT_QUOTES) . "</textarea>";
        case 'enum':
            preg_match("/^enum\((.*)\)$/", $column['COLUMN_TYPE'], $matches);
            $enum_values = str_getcsv($matches[1] ?? '', ',', "'");
            $html = "<select id='{$field_id}' name='{$safe_name}'{$disabled_attr}>";
            foreach ($enum_values as $option_val) {
                $is_selected = ((string)$value === (string)$option_val) ? ' selected' : '';
                $safe_opt = htmlspecialchars($option_val, ENT_QUOTES);
                $html .= "<option value='{$safe_opt}'{$is_selected}>{$safe_opt}</option>";
            }
            $html .= "</select>";
            return $html;
        case 'timestamp':
            $formatted = (!empty($value) && strpos((string)$value, '0000-00-00') !== 0)
                ? date("d-m-Y, H:i:s", strtotime($value))
                : '—';
            return "<span class='readonly-value'>" . htmlspecialchars($formatted, ENT_QUOTES) . "</span>";
        default:
            return '';
    }
}

/**
 * Build the "return to employee card" button HTML for a given AFM, or '' if none matches.
 */
function renderEmployeeProfileLink(mysqli $mysqli, string $afm_value): string {
    if ($afm_value === '' || $afm_value === 'all') {
        return '';
    }
    $escaped_afm = $mysqli->real_escape_string($afm_value);
    $sources = [
        'ektaktoi' => 'ektaktoi.php',
        'employee' => 'employee.php',
    ];
    foreach ($sources as $tbl => $target_page) {
        $res = $mysqli->query("SELECT id FROM $tbl WHERE afm LIKE '%$escaped_afm%' LIMIT 1");
        if ($res && mysqli_num_rows($res) > 0) {
            $row = $res->fetch_assoc();
            $id = (int)$row['id'];
            return "<p><button class='btn-link'><a href='{$target_page}?id={$id}&op=view'>← Επιστροφή στην καρτέλα εκπαιδευτικού</a></button></p>";
        }
    }
    return '';
}

// Fetch single record for editing
$edit_record = null;
if (isset($_GET['edit'])):
    $edit_id = (int)$_GET['edit'];
    $result = $mysqli->query("SELECT * FROM $table WHERE id = $edit_id");
    $edit_record = $result ? $result->fetch_assoc() : null;
?>
<!-- Edit Form -->
<div class="postgrad-form-wrapper">
    <h1 class="postgrad-title"><?php echo $page_name; ?></h1>
    <?php if (!$edit_record): ?>
        <p>Η εγγραφή δεν βρέθηκε.</p>
    <?php else: ?>
    <form method="POST">
        <input type="hidden" name="<?php echo htmlspecialchars($search_column, ENT_QUOTES); ?>" value="<?php echo htmlspecialchars((string)$edit_record[$search_column], ENT_QUOTES); ?>">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$edit_record['id'], ENT_QUOTES); ?>">
        <table class="imagetable postgrad-form-table">
            <thead>
                <tr>
                    <th colspan="2">
                        <div class="postgrad-form-header">
                            <span>Επεξεργασία εγγραφής</span>
                            <span class="postgrad-form-badge">ID: <?php echo htmlspecialchars((string)$edit_record['id'], ENT_QUOTES); ?></span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($columns as $column):
                    $col_name = $column['COLUMN_NAME'];
                    $is_disabled = in_array($col_name, $hide_edit_columns);
                    $input = renderPostgradFormField($column, $edit_record[$col_name] ?? '', $is_disabled);
                    $row_class = ($column['DATA_TYPE'] === 'text') ? ' class="is-textarea"' : '';
                    $label_text = $column['COLUMN_COMMENT'] ?: $col_name;
                    ?>
                    <tr<?php echo $row_class; ?>>
                        <td><label for="field_<?php echo htmlspecialchars($col_name, ENT_QUOTES); ?>"><?php echo htmlspecialchars($label_text, ENT_QUOTES); ?>:</label></td>
                        <td><?php echo $input; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="form-actions-row">
                    <td colspan="2">
                        <div class="form-actions">
                            <a class="btn-back-list" href="?<?php echo urlencode($search_column); ?>=<?php echo urlencode((string)$edit_record[$search_column]); ?>">← Επιστροφή στη λίστα</a>
                            <button type="submit" name="update" class="btn-save">Ενημέρωση</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
    <?php endif; ?>
</div>

<?php elseif (isset($_GET['add']) && isset($_GET[$search_column])):
    $add_search_value = (string)$_GET[$search_column];
?>
<!-- Create Form -->
<div class="postgrad-form-wrapper">
    <h1 class="postgrad-title"><?php echo $page_name; ?></h1>
    <form method="POST">
        <input type="hidden" name="<?php echo htmlspecialchars($search_column, ENT_QUOTES); ?>" value="<?php echo htmlspecialchars($add_search_value, ENT_QUOTES); ?>">
        <table class="imagetable postgrad-form-table">
            <thead>
                <tr>
                    <th colspan="2">
                        <div class="postgrad-form-header">
                            <span>Νέα εγγραφή</span>
                            <span class="postgrad-form-badge">ΑΦΜ: <?php echo htmlspecialchars($add_search_value, ENT_QUOTES); ?></span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($columns as $column):
                    $col_name = $column['COLUMN_NAME'];
                    if (in_array($col_name, $skip_add_columns)) continue;
                    $is_disabled = in_array($col_name, $hide_edit_columns);
                    $default_val = ($col_name === $search_column) ? $add_search_value : '';
                    $input = renderPostgradFormField($column, $default_val, $is_disabled);
                    $row_class = ($column['DATA_TYPE'] === 'text') ? ' class="is-textarea"' : '';
                    $label_text = $column['COLUMN_COMMENT'] ?: $col_name;
                    ?>
                    <tr<?php echo $row_class; ?>>
                        <td><label for="field_<?php echo htmlspecialchars($col_name, ENT_QUOTES); ?>"><?php echo htmlspecialchars($label_text, ENT_QUOTES); ?>:</label></td>
                        <td><?php echo $input; ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="form-actions-row">
                    <td colspan="2">
                        <div class="form-actions">
                            <a class="btn-back-list" href="?<?php echo urlencode($search_column); ?>=<?php echo urlencode($add_search_value); ?>">← Επιστροφή στη λίστα</a>
                            <button type="submit" name="create" class="btn-save">Δημιουργία</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</div>

<?php elseif (isset($_GET[$search_column])):
    echo '<h1 class="postgrad-title">' . $page_name . '</h1>';
    // Fetch all records (if search_column == 'all')
    if ($_GET[$search_column] == 'all'){
        $query = "SELECT * FROM $table ";    
    } else {
    // Fetch records filtered by search_column
        $query = "SELECT * FROM $table WHERE $search_column = '".$mysqli->real_escape_string($_GET[$search_column])."'";
    }
    // echo $query;
    $result = $mysqli->query($query);
    $records = [];
    $afm_value = (string)$_GET[$search_column];
    $profile_link = renderEmployeeProfileLink($mysqli, $afm_value);
    if (mysqli_num_rows($result) == 0){
        echo "<h2>Δε βρέθηκαν εγγραφές</h2>";
        echo $profile_link;
        echo "<p><button class='btn-link'><a href='postgrad.php?add=1&" . urlencode($search_column) . "=" . urlencode($afm_value) . "'>Προσθήκη</a></button></p>";
        $mysqli->close();
        echo "</body></html>";
        die();
    }
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
?>
    <!-- Records List -->
    <h2>Λίστα εγγραφών</h2>
    <?php echo $profile_link; ?>
    <table border="1" class="imagetable tablesorter" style="width:100%;">
        <thead>
        <tr>
            <?php foreach ($columns as $column): 
                if (!in_array($column['COLUMN_NAME'],$table_list_columns)) continue;
                ?>
                <th><?php echo $column['COLUMN_COMMENT'] ?: $column['COLUMN_NAME']; ?></th>
            <?php endforeach; ?>
            <th>Ενέργειες</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <?php foreach ($columns as $column): 
                    if (!in_array($column['COLUMN_NAME'],$table_list_columns)) continue;
                    ?>
                    <td><?php if ($column['DATA_TYPE'] == 'tinyint') { 
                            $is_checked = $record[$column['COLUMN_NAME']] == 1 ? 'checked' : '';
                            echo "<input type='checkbox' name='". $column['COLUMN_NAME'] ."' ". $is_checked ." disabled/>";
                        } else {
                            echo htmlspecialchars($record[$column['COLUMN_NAME']] ?? '');
                        }
                    ?></td>
                <?php endforeach; ?>
                <td>
                    <button class="btn-link"><a href="postgrad.php?edit=<?php echo $record['id']; ?>">Επεξεργασία</a></button>
                    <form method="POST" style="display:inline;" onsubmit="return confirmDelete();">
                        <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
                        <button class="btn-red" type="submit" name="delete">Διαγραφή</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr><td>
        <button class="btn-link"><a href="postgrad.php?add=1&<?php echo $search_column; ?>=<?php echo $record[$search_column]; ?>">Προσθήκη</a></button>
        </td><td colspan="<?php echo count($table_list_columns) + 1; ?>"></td></tr>
        </tfoot>
    </table>
<?php else: ?>
    <h1 class="postgrad-title">Δεν υπάρχουν εγγραφές για εμφάνιση</h1>
<?php endif; ?>

<script>
function confirmDelete() {
    return confirm('Είστε σίγουροι ότι θέλετε να διαγράψετε αυτή την εγγραφή;');
}

$(document).ready(function() {
    $('table.tablesorter').tablesorter({widgets: ['zebra']});
});
</script>
</body>
</html>

<?php
$mysqli->close();
?>
