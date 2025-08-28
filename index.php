<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Attendance</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f7fb;
      color: #333;
    }

    header {
      background: #2c3e50;
      color: #fff;
      padding: 1rem;
      text-align: center;
      font-size: 1.5rem;
      font-weight: bold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .container {
      max-width: 900px;
      margin: 2rem auto;
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    h2 {
      margin-bottom: 1.5rem;
      color: #2c3e50;
    }

    form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    select, input[type="date"] {
      padding: 0.6rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 100%;
      font-size: 1rem;
      outline: none;
      transition: border 0.3s;
    }

    select:focus, input[type="date"]:focus {
      border-color: #2980b9;
    }

    button {
      background: #2980b9;
      color: #fff;
      padding: 0.7rem 1.2rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s;
    }

    button:hover {
      background: #1f5f87;
    }

  .attendance-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
    table-layout: fixed;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.attendance-table th, .attendance-table td {
    padding: 0.8rem;
    text-align: left;
    border-bottom: 1px solid #eee;
    word-wrap: break-word;
}

.attendance-table th {
    background: #2980b9;
    color: #fff;
    font-weight: 600;
}

.attendance-table tbody tr:nth-child(even) {
    background: #f9f9f9;
}

.attendance-table tbody tr:hover {
    background: #f1f7ff;
}

.attendance-options {
    display: flex;
    gap: 1rem;
    flex-wrap: nowrap; /* all options in one line */
}

.attendance-options label {
    display: flex;
    align-items: center;
    cursor: pointer;
    margin: 0;
}

.attendance-options input[type="radio"] {
    margin-right: 5px;
}

.save-btn {
    display: block;
    width: 100%;
    margin-top: 1.5rem;
    background: #27ae60;
    padding: 0.8rem;
    border-radius: 10px;
    font-weight: 600;
    text-align: center;
    color: #fff;
    border: none;
    cursor: pointer;
}

.save-btn:hover {
    background: #1e874b;
}


/* Status colors */
.present { color: #27ae60; }
.absent { color: #e74c3c; }
.sick { color: #f39c12; }
.other { color: #7f8c8d; }

/* Responsive */
@media(max-width: 600px) {
  .attendance-table th, .attendance-table td {
    font-size: 0.9rem;
    padding: 0.5rem;
  }
  .attendance-options {
    gap: 0.3rem;
  }
}
  </style>
</head>
<body>
  <!-- HEADER -->
  <header>Attendance System</header>

  <div class="container">
    <h2>Student Attendance</h2>

    <form id="loadForm">
      <div>
        <select name="class" required>
          <option value="">Select Class Name</option>
          <?php 
          include "myCodes.php";
          $co = new Codes();
          $co->fillCombo("SELECT cl_no, CONCAT(c.cl_name,' -- ',d.dept_name) 
                          FROM class c 
                          JOIN departments d ON d.dp_no = c.dp_no 
                          ORDER BY cl_no");
          ?>
        </select>
      </div>

      <div>
        <select name="period" required>
          <option value="">Select Period</option>
          <?php 
          $co->fillCombo("SELECT prd_no, CONCAT(prd_name,' -- ',start_time) FROM periods");
          ?>
        </select>
      </div>

      <div>
        <input type="date" name="date" required>
      </div>

      <button type="submit">Show Students</button>
    </form>

    <div id="studentList"></div>
  </div>

  <script>
  $("#loadForm").on("submit", function(e) {
      e.preventDefault();
      $.post("fields.php", $(this).serialize() + "&load_students=1", function(data) {
          $("#studentList").html(data);
      });
  });
  // Save button click handler
$(document).on("click", "#save", function(e) {
    e.preventDefault(); // prevent default behavior

    // Check if the form exists
    let $form = $("#attendanceForm");
    if ($form.length === 0) return;

    // Submit the form via AJAX
    $.post("fields.php", $form.serialize() + "&save_attendance=1", function(data) {
        alert(data);
        $("#studentList").html(""); 
    });
});

  
  </script>
</body>
</html>
