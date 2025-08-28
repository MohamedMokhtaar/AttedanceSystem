<?php
include "myCodes.php";
$co = new Codes();
$co->setConnect();
$db = $co->db;

// Save attendance via AJAX
if (isset($_POST['save_attendance'])) {
    $class  = $_POST['class'];
    $period = $_POST['period'];
    $date   = $_POST['date'];
    $statuses = $_POST['status'];

    $stmt = $db->prepare("INSERT INTO attendance (student_id, class_id, period_id, date, status) VALUES (?, ?, ?, ?, ?)");

    foreach ($statuses as $studentId => $status) {
        if (!in_array($status, ['Present','Absent','Sick','Other'])) $status = 'Other';
        $stmt->bind_param("iiiss", $studentId, $class, $period, $date, $status);
        $stmt->execute();
    }
    echo "✅ Attendance saved successfully!";
    exit;
}

// Load students via AJAX
if (isset($_POST['load_students'])) {
    $class  = $_POST['class'];
    $period = $_POST['period'];
    $date   = $_POST['date'];

    $sql = "SELECT s.id AS ID, CONCAT(p.name,' -- ',p.phone) AS arday
            FROM students s
            JOIN people p ON s.p_no = p.p_no
            JOIN student_class sc ON s.id = sc.id
            JOIN class c ON c.cl_no = sc.cl_no
            WHERE c.cl_no = $class";

    $students = $db->query($sql);

    if ($students->num_rows > 0) {
        echo "<h3>📋 Mark Attendance for Class $class - $period ($date)</h3>";
        echo "<form id='attendanceForm'>";
        echo "<input type='hidden' name='class' value='$class'>";
        echo "<input type='hidden' name='period' value='$period'>";
        echo "<input type='hidden' name='date' value='$date'>";

        echo "<table class='attendance-table'>
                <thead>
                  <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Attendance</th>
                  </tr>
                </thead>
                <tbody>";

        while ($row = $students->fetch_assoc()) {
            $studentId = $row['ID'];
            $studentName = $row['arday'];
            echo "<tr>
                    <td>{$studentId}</td>
                    <td>{$studentName}</td>
                    <td class='attendance-options'>
                        <label class='option present'>
                            <input type='radio' name='status[{$studentId}]' value='Present' required> Present
                        </label>
                        <label class='option absent'>
                            <input type='radio' name='status[{$studentId}]' value='Absent'> Absent
                        </label>
                        <label class='option sick'>
                            <input type='radio' name='status[{$studentId}]' value='Sick'> Sick
                        </label>
                       
                    </td>
                  </tr>";
        }

        echo "</tbody></table>
              </form>
               <button type='submit' id='save' class='save-btn'>💾 Save Attendance</button>
              ";
    } else {
        echo "<p style='color: #e74c3c;'>⚠ No students found in this class.</p>";
    }
}
?>
