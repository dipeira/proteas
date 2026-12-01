<?php
require_once "../config.php";
require_once '../include/functions.php';
header('Content-type: text/html; charset=utf-8');
?>
<html>

<head>
  <?php
  $root_path = '../';
  $page_title = 'Εισαγωγή δεδομένων Μεταπτυχιακών';
  require '../etc/head.php';
  ?>
  <LINK href="../css/style.css" rel="stylesheet" type="text/css">
  <script type="text/javascript" src="../js/jquery.js"></script>
  <script type="text/javascript">
    $(document).ready(function () {
      $('input[name="import_type"]').change(function () {
        if ($(this).val() === 'postgrad') {
          $('#postgrad-section').show();
          $('#comments-section').hide();
        } else {
          $('#postgrad-section').hide();
          $('#comments-section').show();
        }
      });
    });
  </script>
  <style>
    .import-container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 30px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .import-header {
      text-align: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 2px solid #e5e7eb;
    }

    .import-section {
      margin: 30px 0;
      padding: 25px;
      background: #f9fafb;
      border-radius: 12px;
      border-left: 4px solid #4FC5D6;
    }

    .import-section h4 {
      margin-top: 0;
      color: #1f2937;
      font-weight: 600;
    }

    #mytbl.import-table {
      width: 100%;
      border-collapse: collapse;
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      margin: 20px 0;
      table-layout: fixed;
    }

    #mytbl.import-table thead th {
      background: linear-gradient(135deg, #4FC5D6 0%, #3BA8B8 100%);
      color: #ffffff;
      padding: 16px 20px;
      text-align: left;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 13px;
      letter-spacing: 0.5px;
      border: none;
    }

    #mytbl.import-table thead th:first-child {
      width: 200px;
    }

    #mytbl.import-table thead th:last-child {
      width: auto;
    }

    #mytbl.import-table tbody td {
      padding: 16px 20px;
      border-bottom: 1px solid #e5e7eb;
      vertical-align: top;
      word-wrap: break-word;
    }

    #mytbl.import-table tbody tr:last-child td {
      border-bottom: none;
    }

    #mytbl.import-table tbody tr:hover {
      background: #f0f9ff;
    }

    #mytbl.import-table tbody td:first-child {
      font-weight: 600;
      color: #1f2937;
      background: #f3f4f6;
      width: 200px;
      vertical-align: middle;
      text-align: center;
      padding: 20px;
    }

    #mytbl.import-table tbody td:last-child {
      color: #374151;
      vertical-align: middle;
      padding-left: 20px;
    }

    .file-upload-section {
      margin: 30px 0;
      padding: 25px;
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f7fa 100%);
      border-radius: 12px;
      border: 2px dashed #4FC5D6;
    }

    .file-input-wrapper {
      position: relative;
      display: inline-block;
      width: 100%;
      margin: 15px 0;
    }

    input[type="file"] {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      background: #ffffff;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    input[type="file"]:hover {
      border-color: #4FC5D6;
      box-shadow: 0 0 0 3px rgba(79, 197, 214, 0.1);
    }

    .warning-box {
      background: #fef3c7;
      border-left: 4px solid #f59e0b;
      padding: 15px 20px;
      border-radius: 8px;
      margin: 20px 0;
      color: #92400e;
    }

    .info-box {
      background: #dbeafe;
      border-left: 4px solid #3b82f6;
      padding: 15px 20px;
      border-radius: 8px;
      margin: 20px 0;
      color: #1e40af;
      font-size: 13px;
      line-height: 1.6;
    }

    .form-actions {
      display: flex;
      gap: 15px;
      margin-top: 30px;
      padding-top: 20px;
      border-top: 2px solid #e5e7eb;
    }

    .link-sample {
      color: #4FC5D6;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .link-sample:hover {
      color: #3BA8B8;
      text-decoration: underline;
    }

    .result-message {
      padding: 20px;
      border-radius: 12px;
      margin: 20px 0;
    }

    .result-success {
      background: #d1fae5;
      border-left: 4px solid #10b981;
      color: #065f46;
    }

    .result-error {
      background: #fee2e2;
      border-left: 4px solid #ef4444;
      color: #991b1b;
    }

    .result-warning {
      background: #fef3c7;
      border-left: 4px solid #f59e0b;
      color: #92400e;
    }

    .columns-table {
      width: 100%;
      border-collapse: collapse;
      background: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
      margin: 15px 0;
    }

    .columns-table th {
      background: #f3f4f6;
      padding: 12px;
      text-align: left;
      font-weight: 600;
      border-bottom: 2px solid #e5e7eb;
    }

    .columns-table td {
      padding: 10px 12px;
      border-bottom: 1px solid #e5e7eb;
    }

    .columns-table tr:hover {
      background: #f9fafb;
    }
  </style>
</head>

<body>

  <?php
  include_once("class.login.php");
  $log = new logmein();

  if ($_SESSION['loggedin'] == false) {
    header("Location: login.php");
  } else
    $loggedin = 1;

  // check if admin
  if ($_SESSION['userlevel'] > 0) {
    echo "<br><br><h3>Δεν έχετε δικαίωμα για την πραγματοποίηση αυτής της ενέργειας. Επικοινωνήστε με το διαχειριστή σας.</h3>";
    die();
  }

  if (!isset($_POST['submit'])) {
    require '../etc/menu.php';
    echo "<div class='import-container'>";
    echo "<div class='import-header'>";
    echo "<h2>Εισαγωγή δεδομένων Μεταπτυχιακών Σπουδών</h2>";
    echo "</div>";

    echo "<form enctype='multipart/form-data' action='import_postgrad.php' method='post'>";

    echo "<div class='import-section'>";
    echo "<h4>Επιλογή τύπου εισαγωγής</h4>";
    echo "<label style='margin-right: 30px;'>";
    echo "<input type='radio' name='import_type' value='postgrad' checked> Εισαγωγή Μεταπτυχιακών Σπουδών";
    echo "</label>";
    echo "<label>";
    echo "<input type='radio' name='import_type' value='comments'> Εισαγωγή Σχολίων";
    echo "</label>";
    echo "</div>";

    echo "<div class='import-section'>";
    echo "<h4>Οδηγίες</h4>";
    echo "<p>Κατεβάστε το δείγμα των δεδομένων που θέλετε να εισάγετε και αφού του προσθέσετε δεδομένα εισάγετε το.</p>";
    echo "<p>Το αρχείο θα πρέπει να είναι σε μορφή CSV (χωρισμένο με ερωτηματικό ;).</p>";
    echo "</div>";

    echo "<div class='import-section' id='postgrad-section'>";
    echo "<h4>Δομή αρχείου - Μεταπτυχιακές Σπουδές</h4>";
    echo "<p>Το αρχείο θα πρέπει να περιέχει τις ακόλουθες στήλες με αυτή τη σειρά:</p>";
    echo "<table class='columns-table'>";
    echo "<thead><tr>";
    echo "<th>Σειρά</th>";
    echo "<th>Πεδίο</th>";
    echo "<th>Τύπος</th>";
    echo "<th>Περιγραφή</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    echo "<tr><td>1</td><td>afm</td><td>Αριθμός</td><td>Αριθμός Φορολογικού Μητρώου</td></tr>";
    echo "<tr><td>2</td><td>category</td><td>Κατηγορία</td><td>Ένα από τα: Μεταπτυχιακό / Διδακτορικό / Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master) (δεκτά και με κεφαλαία)</td></tr>";
    echo "<tr><td>3</td><td>title</td><td>Κείμενο</td><td>Τίτλος Σπουδών</td></tr>";
    echo "<tr><td>4</td><td>idryma</td><td>Κείμενο</td><td>Ίδρυμα</td></tr>";
    echo "<tr><td>5</td><td>aitisi_protocol</td><td>Αριθμός</td><td>Αριθμός Πρωτοκόλλου Αίτησης</td></tr>";
    echo "<tr><td>6</td><td>praxi</td><td>Κείμενο</td><td>Πράξη Αναγνώρισης Συνάφειας</td></tr>";
    echo "<tr><td>7</td><td>synafeia</td><td>0/1 ή ΝΑΙ/NAI/ΟΧΙ/OXI</td><td>Συνάφεια (0 ή ΟΧΙ=Όχι, 1 ή ΝΑΙ=Ναι)</td></tr>";
    echo "</tbody>";
    echo "</table>";
    echo "<p><strong>Σημ.:</strong> Κατά την εισαγωγή ενημερώνεται αυτόματα και το πεδίο <strong>met_did</strong> στον πίνακα μόνιμων (<code>employee</code>) ή αναπληρωτών (<code>ektaktoi</code>) ανάλογα με την κατηγορία (1: Μεταπτυχιακό, 2: Διδακτορικό, 3: Μεταπτυχιακό &amp; Διδακτορικό, 4: Integrated master).</p>";
    echo "<p style='margin-top: 15px;'><a href='templates/postgrad.csv' class='link-sample' download>📥 Λήψη δείγματος CSV Μεταπτυχιακών (postgrad.csv)</a></p>";
    echo "</div>";

    echo "<div class='import-section' id='comments-section' style='display:none;'>";
    echo "<h4>Δομή αρχείου - Σχόλια</h4>";
    echo "<p>Το αρχείο θα πρέπει να περιέχει τις ακόλουθες στήλες με αυτή τη σειρά:</p>";
    echo "<table class='columns-table'>";
    echo "<thead><tr>";
    echo "<th>Σειρά</th>";
    echo "<th>Πεδίο</th>";
    echo "<th>Τύπος</th>";
    echo "<th>Περιγραφή</th>";
    echo "</tr></thead>";
    echo "<tbody>";
    echo "<tr><td>1</td><td>afm / am</td><td>Αριθμός</td><td>Αριθμός Φορολογικού Μητρώου (για μόνιμους ή αναπληρωτές) ή Αριθμός Μητρώου (για μόνιμους)</td></tr>";
    echo "<tr><td>2</td><td>category</td><td>Κατηγορία</td><td>Ένα από τα: Μεταπτυχιακό / Διδακτορικό / Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master)</td></tr>";
    echo "<tr><td>3</td><td>comment</td><td>Κείμενο</td><td>Σχόλιο που θα προστεθεί</td></tr>";
    echo "</tbody>";
    echo "</table>";
    echo "<p><strong>Σημ.:</strong> Το σχόλιο θα προστεθεί στο τέλος του υπάρχοντος και το πεδίο <strong>met_did</strong> θα ενημερωθεί ανάλογα με την κατηγορία.</p>";
    echo "<p style='margin-top: 15px;'><a href='templates/postgrad_comments.csv' class='link-sample' download>📥 Λήψη δείγματος CSV Σχολίων (postgrad_comments.csv)</a></p>";
    echo "</div>";

    echo "<div class='file-upload-section'>";
    echo "<h4>Υποβολή συμπληρωμένου αρχείου προς εισαγωγή</h4>";
    echo "<div class='file-input-wrapper'>";
    echo "<input type='file' name='filename' accept='.csv,.xlsx,.xls' required>";
    echo "</div>";
    echo "</div>";

    echo "<div class='info-box'>";
    echo "<strong>ΣΗΜ.:</strong> Η εισαγωγή ενδέχεται να διαρκέσει μερικά λεπτά για μεγάλα αρχεία.<br>Μη φύγετε από τη σελίδα αν δεν έχετε ολοκληρωθεί.";
    echo "</div>";

    echo "<div class='form-actions'>";
    echo "<input type='submit' name='submit' value='Μεταφόρτωση' class='btn btn-primary'>";
    echo "<INPUT TYPE='button' class='btn btn-red' VALUE='Επιστροφή' onClick=\"parent.location='../index.php'\">";
    echo "</div>";

    echo "</form>";
    echo "</div>";
    exit;
  }

  $mysqlconnection = mysqli_connect($db_host, $db_user, $db_password, $db_name);
  mysqli_query($mysqlconnection, "SET NAMES 'utf8'");
  mysqli_query($mysqlconnection, "SET CHARACTER SET 'utf8'");

  /**
   * Validate and normalize postgrad category string.
   *
   * @param string $category Raw category from CSV.
   * @return string|false Normalized category or false if invalid.
   */
  function normalizePostgradCategory($category)
  {
    $map = array(
      'Μεταπτυχιακό' => 'Μεταπτυχιακό',
      'ΜΕΤΑΠΤΥΧΙΑΚΟ' => 'Μεταπτυχιακό',
      'Διδακτορικό' => 'Διδακτορικό',
      'ΔΙΔΑΚΤΟΡΙΚΟ' => 'Διδακτορικό',
      'Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master)' => 'Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master)',
      'ΕΝΙΑΙΟΣ ΚΑΙ ΑΔΙΑΣΠΑΣΤΟΣ ΤΙΤΛΟΣ ΣΠΟΥΔΩΝ ΜΕΤΑΠΤΥΧΙΑΚΟΥ ΕΠΙΠΕΔΟΥ (INTEGRATED MASTER)' => 'Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master)',
    );
    return isset($map[$category]) ? $map[$category] : false;
  }

  /**
   * Compute new met_did value combining existing value and imported category.
   *
   * @param int|null $current_met_did Existing met_did value.
   * @param string $category Normalized category string.
   * @return int Updated met_did value (1, 2, 3, or 4).
   */
  function computeMetDid($current_met_did, $category)
  {
    $current = intval($current_met_did);
    if ($category === 'Μεταπτυχιακό') {
      return ($current === 2 || $current === 3) ? 3 : 1;
    }
    if ($category === 'Διδακτορικό') {
      return ($current === 1 || $current === 3) ? 3 : 2;
    }
    if ($category === 'Ενιαίος και αδιάσπαστος τίτλος σπουδών μεταπτυχιακού επιπέδου (Integrated master)') {
      return ($current === 1 || $current === 2 || $current === 3) ? $current : 4;
    }
    return $current;
  }

  /**
   * Locate a teacher in employee (first) or ektaktoi by AFM.
   *
   * @param mysqli $mysqlconnection Active database connection.
   * @param string $raw_afm Raw AFM value from CSV.
   * @return array|null Teacher record metadata or null if not found.
   */
  function findTeacherByAfm($mysqlconnection, $raw_afm)
  {
    $id_num = intval($raw_afm);
    $raw_esc = mysqli_real_escape_string($mysqlconnection, $raw_afm);
    $padded = (strlen($raw_afm) == 8) ? '0' . $raw_afm : $raw_afm;
    $padded_esc = mysqli_real_escape_string($mysqlconnection, $padded);
    $where = "afm = '$raw_esc' OR afm = '$padded_esc' OR afm = $id_num";

    foreach (array('employee', 'ektaktoi') as $table) {
      $qry = "SELECT id, comments, met_did FROM $table WHERE $where LIMIT 1";
      $res = mysqli_query($mysqlconnection, $qry);
      if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        return array(
          'table' => $table,
          'id' => intval($row['id']),
          'comments' => $row['comments'],
          'met_did' => $row['met_did'],
        );
      }
    }
    return null;
  }

  // Check import type
  $import_type = isset($_POST['import_type']) ? $_POST['import_type'] : 'postgrad';

  //Upload File
  if (is_uploaded_file($_FILES['filename']['tmp_name'])) {
    require '../etc/menu.php';
    echo "<div class='import-container'>";

    //Import uploaded file to Database
    $handle = fopen($_FILES['filename']['tmp_name'], "r");

    $num = 0;
    $saves = 0;
    $checked = 0;
    $headers = 1;
    $error = false;
    $warnings = 0;
    $warn_msg = '';
    $er_msg = '';
    $employee_updated = 0;
    $ektaktoi_updated = 0;
    $postgrad_inserted = 0;
    $log_entries = array();

    // set max execution time (for large files)
    set_time_limit(480);

    // initialize arrays for queries
    $update_queries = array();
    $pending_met_did = array();

    // Determine number of columns based on import type
    $expected_cols = ($import_type === 'comments') ? 3 : 7;

    // read csv line by line
    while (($data = fgetcsv($handle, 10000, ";")) !== FALSE) {
      // skip header line
      if ($headers) {
        $headers = 0;
        continue;
      }

      // check if csv & table columns are equal
      if (!$checked) {
        $csvcols = count($data);

        if ($csvcols != $expected_cols) {
          echo "<div class='result-message result-error'>";
          echo "<h3>Σφάλμα: Λάθος αρχείο (Στήλες αρχείου: $csvcols <> απαιτούμενες στήλες: $expected_cols)</h3>";
          echo "<a href='import_postgrad.php' class='btn btn-primary'>Επιστροφή</a>";
          echo "</div>";
          echo "</div>";
          die();
        } else
          $checked = 1;
      }

      // trim whitespace
      $data = array_map('trim', $data);

      // comment importing
      if ($import_type === 'comments') {
        // COMMENTS IMPORT LOGIC
        $raw_id = trim($data[0]);
        $category = $data[1];
        $comment = $data[2];

        // Determine if 1st column is AM (permanent teachers) or AFM
        $is_am = (strlen($raw_id) <= 7);
        $id_type = $is_am ? 'ΑΜ' : 'ΑΦΜ';
        $log_entries[] = "Γραμμή " . ($num + 2) . ": $id_type=$raw_id, Κατηγορία=$category";

        // validate identifier
        $id_num = intval($raw_id);
        if ($id_num <= 0) {
          $error = true;
          $er_msg = "Σφάλμα: Άκυρο $id_type '$raw_id' στη γραμμή " . ($num + 2);
          break;
        }

        // validate & normalize category
        $normalized_category = normalizePostgradCategory($category);
        if ($normalized_category === false) {
          $error = true;
          $er_msg = "Σφάλμα: Άκυρη κατηγορία '$category' στη γραμμή " . ($num + 2);
          break;
        }
        $category = $normalized_category;

        // validate comment
        if (empty($comment)) {
          $error = true;
          $er_msg = "Σφάλμα: Σχόλιο κενό στη γραμμή " . ($num + 2);
          break;
        }

        $target_table = null;
        $target_id = null;
        $existing_comment = null;
        $existing_met_did = 0;

        if ($is_am) {
          // Search in employee table by AM
          $qry_emp = "SELECT id, comments, met_did FROM employee WHERE am = $id_num";
          $result_emp = mysqli_query($mysqlconnection, $qry_emp);

          if (mysqli_num_rows($result_emp) > 0) {
            $row_emp = mysqli_fetch_assoc($result_emp);
            $target_table = 'employee';
            $target_id = $row_emp['id'];
            $existing_comment = $row_emp['comments'];
            $existing_met_did = $row_emp['met_did'];
          } else {
            // AM not found in permanent teachers
            $warnings++;
            $warn_msg .= "Προειδοποίηση: ΑΜ $raw_id δεν βρέθηκε στους μονίμους (γραμμή " . ($num + 2) . ")<br>";
          }
        } else {
          $teacher = findTeacherByAfm($mysqlconnection, $raw_id);
          if ($teacher !== null) {
            $target_table = $teacher['table'];
            $target_id = $teacher['id'];
            $existing_comment = $teacher['comments'];
            $existing_met_did = $teacher['met_did'];
          } else {
            // Teacher not found
            $warnings++;
            $warn_msg .= "Προειδοποίηση: ΑΦΜ $raw_id δεν βρέθηκε ούτε στους μονίμους ούτε στους αναπληρωτές (γραμμή " . ($num + 2) . ")<br>";
          }
        }

        // If teacher was found, check and update comments
        if ($target_table !== null) {
          if (!empty($existing_comment) && stripos($existing_comment, $comment) !== false) {
            // Comment already exists
            $warnings++;
            $warn_msg .= "Προειδοποίηση: Το σχόλιο για $id_type $raw_id υπάρχει ήδη και δεν θα ξαναπροστεθεί (γραμμή " . ($num + 2) . ")<br>";
          } else {
            // Append new comment and update met_did
            $met_did = computeMetDid($existing_met_did, $category);
            $new_comment = empty($existing_comment) ? $comment : $existing_comment . "\n" . $comment;
            $new_comment = mysqli_real_escape_string($mysqlconnection, $new_comment);

            $update_query = "UPDATE $target_table SET comments = '$new_comment', met_did = $met_did WHERE id = $target_id";
            $update_queries[] = array('table' => $target_table, 'query' => $update_query);
            $saves++;
          }
        }

        // postgrad detail importing
      } else {
        // POSTGRAD IMPORT LOGIC
        $raw_afm = trim($data[0]);
        $afm = intval($raw_afm);
        $category = $data[1];
        $title = $data[2];
        $idryma = $data[3];
        $aitisi_protocol = $data[4];
        $praxi = $data[5];
        $synafeia_raw = $data[6]; // Keep original value before conversion
        $log_entries[] = "Γραμμή " . ($num + 2) . ": ΑΦΜ=$afm, Κατηγορία=$category, Τίτλος=$title";

        // check if afm is valid
        if ($afm <= 0) {
          $error = true;
          $er_msg = "Σφάλμα: Άκυρο ΑΦΜ στη γραμμή " . ($num + 2);
          break;
        }

        // validate & normalize category
        $normalized_category = normalizePostgradCategory($category);
        if ($normalized_category === false) {
          $error = true;
          $er_msg = "Σφάλμα: Άκυρη κατηγορία '$category' στη γραμμή " . ($num + 2);
          break;
        }
        $category = $normalized_category;

        // check if title and institution are not empty
        if (empty($title) || empty($idryma)) {
          $error = true;
          $er_msg = "Σφάλμα: Τίτλος ή Ίδρυμα κενά στη γραμμή " . ($num + 2);
          break;
        }

        // check if protocol number is valid
        if ($aitisi_protocol < 0) {
          $error = true;
          $er_msg = "Σφάλμα: Άκυρος αριθμός πρωτοκόλλου στη γραμμή " . ($num + 2);
          break;
        }

        // validate synafeia (0 or 1 or ΝΑΙ/NAI or ΟΧΙ/OXI)
        $synafeia = strtoupper(trim($synafeia_raw));

        // Convert text values to 0/1
        if ($synafeia == 'ΟΧΙ' || $synafeia == 'OXI') {
          $synafeia = 0;
        } else if ($synafeia == 'ΝΑΙ' || $synafeia == 'NAI') {
          $synafeia = 1;
        } else {
          $synafeia = intval($synafeia);
        }

        // Validate the final synafeia value
        if ($synafeia !== 0 && $synafeia !== 1) {
          $error = true;
          $er_msg = "Σφάλμα: Συνάφεια πρέπει να είναι 0, 1, ΝΑΙ, NAI, ΟΧΙ ή OXI στη γραμμή " . ($num + 2);
          break;
        }

        // escape strings for SQL
        $title = mysqli_real_escape_string($mysqlconnection, $title);
        $idryma = mysqli_real_escape_string($mysqlconnection, $idryma);
        $aitisi_protocol_esc = mysqli_real_escape_string($mysqlconnection, $aitisi_protocol);
        $praxi = mysqli_real_escape_string($mysqlconnection, $praxi);

        // check if afm-title-protocol already exists in postgrad table
        $qry = "SELECT id FROM postgrad WHERE afm = $afm AND title = '$title' AND aitisi_protocol = '$aitisi_protocol_esc'";
        if (mysqli_num_rows(mysqli_query($mysqlconnection, $qry)) > 0) {
          $warnings++;
          $warn_msg .= "Προειδοποίηση: Ο συνδυασμός ΑΦΜ - Τίτλος - Πρωτόκολλο (για το ΑΦΜ: $afm) υπάρχει ήδη (γραμμή " . ($num + 2) . "). Η εισαγωγή παραλείφθηκε.<br>";
          $num++;
          continue;
        }

        // prepare insert query
        $import = "INSERT INTO postgrad (afm, category, title, idryma, aitisi_protocol, praxi, synafeia, anagnwrish, gnhsiothta)
                     VALUES ('$afm', '$category', '$title', '$idryma', '$aitisi_protocol_esc', '$praxi', '$synafeia', 0, 0)";

        $update_queries[] = array('table' => 'postgrad', 'query' => $import);
        $saves++;

        // Queue met_did update for employee / ektaktoi
        $teacher = findTeacherByAfm($mysqlconnection, $raw_afm);
        if ($teacher !== null) {
          $t_key = $teacher['table'] . ':' . $teacher['id'];
          if (!isset($pending_met_did[$t_key])) {
            $pending_met_did[$t_key] = array(
              'table' => $teacher['table'],
              'id' => $teacher['id'],
              'original' => $teacher['met_did'],
              'met_did' => intval($teacher['met_did']),
            );
          }
          $pending_met_did[$t_key]['met_did'] = computeMetDid($pending_met_did[$t_key]['met_did'], $category);
        } else {
          $warnings++;
          $warn_msg .= "Προειδοποίηση: ΑΦΜ $raw_afm δεν βρέθηκε στους μονίμους ή αναπληρωτές για ενημέρωση του met_did (γραμμή " . ($num + 2) . ")<br>";
        }
      }

      $num++;
    }

    fclose($handle);

    // Enqueue one met_did update per affected employee / ektaktoi record
    if (!$error && $import_type !== 'comments') {
      foreach ($pending_met_did as $entry) {
        if ($entry['original'] === null || intval($entry['original']) !== $entry['met_did']) {
          $update_queries[] = array(
            'table' => $entry['table'],
            'query' => "UPDATE {$entry['table']} SET met_did = {$entry['met_did']} WHERE id = {$entry['id']}",
          );
        }
      }
    }

    // if errors detected
    if ($error) {
      echo "<div class='result-message result-error'>";
      echo "<h3>$er_msg</h3>";
      echo "<a href='import_postgrad.php' class='btn btn-primary'>Επιστροφή</a>";
      echo "</div>";
      echo "</div>";
      die();
    }

    // execute queries
    $successful = 0;
    $failed = 0;

    foreach ($update_queries as $q_data) {
      // Handle both formats: array(table, query) and string (old format)
      if (is_array($q_data)) {
        $table = $q_data['table'];
        $q_str = $q_data['query'];
      } else {
        $q_str = $q_data;
        $table = 'postgrad';
      }

      if (mysqli_query($mysqlconnection, $q_str)) {
        $successful++;
        if ($table === 'postgrad') {
          $postgrad_inserted++;
        } else if ($table === 'employee') {
          $employee_updated++;
        } else if ($table === 'ektaktoi') {
          $ektaktoi_updated++;
        }
      } else {
        $failed++;
        echo "<div class='result-message result-error'>";
        echo "<p>Σφάλμα εισαγωγής: " . mysqli_error($mysqlconnection) . "</p>";
        echo "</div>";
      }
    }

    $result_class = ($failed == 0) ? 'result-success' : ($successful > 0 ? 'result-warning' : 'result-error');
    echo "<div class='result-message $result_class'>";
    if ($failed == 0) {
      echo "<p><strong>Το αρχείο " . htmlspecialchars($_FILES['filename']['name']) . " ανέβηκε με επιτυχία.</strong></p>";
      echo "<h3>Εισαγωγή ολοκληρώθηκε!</h3>";
    } else if ($successful > 0) {
      echo "<h3>Η εισαγωγή ολοκληρώθηκε με μερικά σφάλματα</h3>";
    } else {
      echo "<h3>Η εισαγωγή απέτυχε</h3>";
    }

    if ($import_type === 'comments') {
      // Display statistics for comments import
      echo "<p><strong>Στατιστικά Εισαγωγής Σχολίων:</strong></p>";
      echo "<ul>";
      echo "<li>Ενημερωμένοι Μόνιμοι: <strong>$employee_updated</strong></li>";
      echo "<li>Ενημερωμένοι Αναπληρωτές: <strong>$ektaktoi_updated</strong></li>";
      echo "<li>Σύνολο Ενημερωμένων: <strong>$successful</strong></li>";
      echo "</ul>";
    } else {
      // Display statistics for postgrad import
      echo "<p><strong>Εγγραφές που εισήχθησαν: $postgrad_inserted</strong></p>";
      echo "<ul>";
      echo "<li>Ενημερωμένοι Μόνιμοι (met_did): <strong>$employee_updated</strong></li>";
      echo "<li>Ενημερωμένοι Αναπληρωτές (met_did): <strong>$ektaktoi_updated</strong></li>";
      echo "</ul>";
    }

    if ($failed > 0) {
      echo "<p><strong>Αποτυχίες: $failed</strong></p>";
    }
    if ($warnings > 0) {
      echo "<p><strong>Προειδοποιήσεις ($warnings):</strong><br>$warn_msg</p>";
    }
    echo "</div>";

    // Generate log content
    $log_timestamp = date('Y-m-d H:i:s');
    $log_type = ($import_type === 'comments') ? 'Σχολίων' : 'Μεταπτυχιακών Σπουδών';

    $log_content = "=====================================\n";
    $log_content .= "ΑΡΧΕΊΟ ΚΑΤΑΓΡΑΦΗΣ ΕΙΣΑΓΩΓΗΣ ΔΕΔΟΜΈΝΩΝ\n";
    $log_content .= "=====================================\n\n";
    $log_content .= "Τύπος Εισαγωγής: $log_type\n";
    $log_content .= "Ημερομηνία/Ώρα: $log_timestamp\n";
    $log_content .= "Αρχείο: " . htmlspecialchars($_FILES['filename']['name']) . "\n\n";

    $log_content .= "ΣΤΑΤΙΣΤΙΚΑ\n";
    $log_content .= "----------\n";
    if ($import_type === 'comments') {
      $log_content .= "Ενημερωμένοι Μόνιμοι: $employee_updated\n";
      $log_content .= "Ενημερωμένοι Αναπληρωτές: $ektaktoi_updated\n";
      $log_content .= "Σύνολο Ενημερωμένων: $successful\n";
    } else {
      $log_content .= "Εγγραφές που εισήχθησαν: $postgrad_inserted\n";
      $log_content .= "Ενημερωμένοι Μόνιμοι (met_did): $employee_updated\n";
      $log_content .= "Ενημερωμένοι Αναπληρωτές (met_did): $ektaktoi_updated\n";
    }
    $log_content .= "Αποτυχίες: $failed\n";
    $log_content .= "Προειδοποιήσεις: $warnings\n\n";

    if ($warnings > 0) {
      $log_content .= "ΠΡΟΕΙΔΟΠΟΙΗΣΕΙΣ\n";
      $log_content .= "---------------\n";
      $log_content .= strip_tags($warn_msg) . "\n\n";
    }

    $log_content .= "ΛΕΠΤΟΜΕΡΕΙΕΣ ΕΓΓΡΑΦΩΝ\n";
    $log_content .= "---------------------\n";
    foreach ($log_entries as $entry) {
      $log_content .= $entry . "\n";
    }

    // Store log in session for download
    $_SESSION['import_log_content'] = $log_content;

    echo "<div class='form-actions'>";
    echo "<a href='import_postgrad.php' class='btn btn-primary'>Νέα εισαγωγή</a>";
    echo "<a href='download_log.php' class='btn btn-primary' style='background-color: #4FC5D6;'>Λήψη καταγραφής αρχείου</a>";
    echo "<INPUT TYPE='button' class='btn btn-red' VALUE='Επιστροφή' onClick=\"parent.location='../index.php'\">";
    echo "</div>";

  } else {
    require '../etc/menu.php';
    echo "<div class='import-container'>";
    echo "<div class='result-message result-error'>";
    echo "<h3>Σφάλμα: Δεν ανέβηκε αρχείο.</h3>";
    echo "<a href='import_postgrad.php' class='btn btn-primary'>Επιστροφή</a>";
    echo "</div>";
    echo "</div>";
  }

  mysqli_close($mysqlconnection);
  ?>

</body>

</html>