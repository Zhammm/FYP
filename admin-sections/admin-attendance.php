<?php
include 'config.php';

// Get all approved students
$sql = "SELECT id, student_name FROM student_registration WHERE status = 'approved'";
$result = mysqli_query($conn, $sql);
$students = [];
while ($row = mysqli_fetch_assoc($result)) {
    $students[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Individual Attendance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f6f9;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .search-bar {
            margin-bottom: 20px;
        }

        .search-bar input[type="text"] {
            padding: 10px;
            width: 300px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .attendance-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .student-form {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 10px;
            background-color: #fff;
            width: 300px;
            box-shadow: 0 0 5px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .student-form:hover {
            transform: scale(1.02);
        }

        label {
            font-weight: bold;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            margin-bottom: 10px;
        }

        button {
            padding: 8px 14px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        #popup {
            display: none;
            position: fixed;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            border: 2px solid #1a3c34;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        #popup-message {
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .student-form {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<h2>Individual Student Attendance</h2>

<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Search student by name...">
</div>

<div class="attendance-container" id="attendanceContainer">
    <?php foreach ($students as $row): ?>
        <form method="POST" class="student-attendance-form student-form" data-name="<?= strtolower($row['student_name']) ?>">
            <input type="hidden" name="student_id" value="<?= $row['id'] ?>">

            <label>Student Name:</label>
            <div><?= htmlspecialchars($row['student_name']) ?></div><br>

            <label>Date:</label>
            <input type="date" name="attendance_date" required><br>

            <label>Status:</label>
            <select name="status" required>
                <option value="">--Select--</option>
                <option value="present">Present</option>
                <option value="absent">Absent</option>
                <option value="late">Late</option>
            </select>

            <button type="submit">Save Attendance</button>
        </form>
    <?php endforeach; ?>
</div>

<!-- ✅ Popup Modal -->
<div id="popup">
    <p id="popup-message"></p>
    <button onclick="closePopup()">OK</button>
</div>

<script>
// Close popup
function closePopup() {
    document.getElementById("popup").style.display = "none";
}

// AJAX form submission
document.querySelectorAll(".student-attendance-form").forEach(form => {
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch("save_attendance.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById("popup-message").innerText = data;
            document.getElementById("popup").style.display = "block";
        })
        .catch(error => {
            document.getElementById("popup-message").innerText = "❌ Error saving attendance.";
            document.getElementById("popup").style.display = "block";
        });
    });
});

// Live search filter
document.getElementById("searchInput").addEventListener("input", function() {
    const query = this.value.toLowerCase();
    const forms = document.querySelectorAll(".student-attendance-form");

    forms.forEach(form => {
        const name = form.getAttribute("data-name");
        form.style.display = name.includes(query) ? "block" : "none";
    });
});
</script>

</body>
</html>
