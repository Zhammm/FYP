<?php
include 'config.php';
session_start();

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Collect form data
  $studentName    = $_POST['studentName'];
  $idNumber       = $_POST['idNumber'];
  $age            = $_POST['age'];
  $schoolAddress  = $_POST['schoolAddress'];
  $homeAddress    = $_POST['homeAddress'];
  $guardianName   = $_POST['guardianName'];
  $guardianJob    = $_POST['guardianJob'];
  $phoneNumber    = $_POST['phoneNumber'];
  $classLevel     = $_POST['classLevel'];
  $masteryLevel   = $_POST['masteryLevel'];
  $email          = $_POST['email']; // You can also use $_SESSION['user_email']

  // Use prepared statements to avoid SQL injection
  $stmt = $conn->prepare("INSERT INTO student_registration 
    (student_name, email, class, id_number, age, school_address, home_address, guardian_name, guardian_job, phone_number, class_level, mastery_level)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

  $stmt->bind_param("ssssisssssss", 
    $studentName, $email, $classLevel, $idNumber, $age, 
    $schoolAddress, $homeAddress, $guardianName, $guardianJob, 
    $phoneNumber, $classLevel, $masteryLevel);

  if ($stmt->execute()) {
    $success = true;
  } else {
    echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Kelas Mengaji</title>
  <link rel="stylesheet" href="register.css">
</head>
<body>

  <div class="container">
    <!-- Back Button -->
    <button onclick="window.location.href='class-registration.php'" style="padding: 10px 20px; background-color: #3f2d07; color: white; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 20px;">
      ⬅ Kembali
    </button>

    <h2>Pendaftaran Kelas Mengaji</h2>

    <form action="#" method="post" class="form-grid">
      <div class="form-column">
        <label for="studentName">Nama Pelajar</label>
        <input type="text" id="studentName" name="studentName" required>

        <label for="idNumber">Nombor MyKad/MyKid</label>
        <input type="text" id="idNumber" name="idNumber" required>

        <label for="age">Umur</label>
        <input type="number" id="age" name="age" required>

        <label for="schoolAddress">Alamat Sekolah</label>
        <textarea id="schoolAddress" name="schoolAddress" rows="2" required></textarea>

        <label for="homeAddress">Alamat Rumah</label>
        <textarea id="homeAddress" name="homeAddress" rows="2" required></textarea>
      </div>

      <div class="form-column">
        <label for="guardianName">Nama Ibu Bapa/Penjaga</label>
        <input type="text" id="guardianName" name="guardianName" required>

        <label for="guardianJob">Pekerjaan Ibu Bapa/Penjaga</label>
        <input type="text" id="guardianJob" name="guardianJob" required>

        <label for="phoneNumber">Nombor Telefon</label>
        <input type="tel" id="phoneNumber" name="phoneNumber" required>

        <label>Email:</label>
<input type="email" name="email" required>


        <label for="classLevel">Pilihan Kelas</label>
<select id="classLevel" name="classLevel" required>
  <option value="">-- Sila Pilih --</option>
  <option value="iqra">Iqra’</option>
  <option value="quran">Al-Quran</option>
  <option value="fardhuain">Kelas Fardhu Ain</option>
  <option value="tajwid">Kelas Tajwid</option>
  <option value="hafazan">Kelas Hafazan</option>
</select>

<label for="masteryLevel">Tahap Penguasaan</label>
<select id="masteryLevel" name="masteryLevel" required>
  <option value="">-- Sila Pilih --</option>
  <option value="lancar">Lancar</option>
  <option value="sederhana">Sederhana</option>
  <option value="lemah">Lemah</option>
</select>
      </div>

      <div class="form-full">
        <button type="submit">Hantar Pendaftaran</button>
      </div>
    </form>
    <?php if ($success): ?>
      <p style="color:green; font-weight:bold; text-align:center; margin-top:20px;">
        ✅ Pendaftaran berjaya dihantar!
      </p>
    <?php endif; ?>
  </div>

</body>
</html>
