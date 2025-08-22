<?php
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $district = $_POST['district'];
    $msg = $_POST['message'];

    $sql = "INSERT INTO entries (name, email, phone, district, message) 
            VALUES ('$name', '$email', '$phone', '$district', '$msg')";

    if ($conn->query($sql) === TRUE) {
        $message = "New entry added successfully!";
        $name = $email = $phone = $district = $msg = "";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Entry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {background-color: #f8f9fa;}
    .container {background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 600px;}
    h2 {margin-bottom: 30px;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="home.html">Explore Sri Lanka</a>
    <div>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="home.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="form.php">Form</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="insert.php">Add Details</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center">Add New Entry</h2>

    <?php if(!empty($message)) { ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" id="name" class="form-control" required 
                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                   oninput="this.value = this.value.toUpperCase()">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" required 
                   value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" 
                   oninput="this.value=this.value.replace(/[^0-9]/g,'')">
        </div>
        <div class="mb-3">
            <label>District</label>
            <select name="district" class="form-control" required>
                <option value="">Select District</option>
                <?php
                $districts = ["Colombo","Gampaha","Kalutara","Kandy","Matale","Nuwara Eliya","Galle","Matara","Hambantota","Jaffna","Kilinochchi","Mannar","Vavuniya","Mullaitivu","Batticaloa","Ampara","Trincomalee","Kurunegala","Puttalam","Anuradhapura","Polonnaruwa","Badulla","Moneragala","Ratnapura","Kegalle"];
                foreach($districts as $d){
                    $selected = (isset($district) && $district == $d) ? "selected" : "";
                    echo "<option value='$d' $selected>$d</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="3" required><?php echo isset($msg) ? htmlspecialchars($msg) : ''; ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Entry</button>
        <a href="view.php" class="btn btn-secondary">View Entries</a>
    </form>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; 2025 Explore Sri Lanka. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS Real-time Validation for Name -->
<script>
document.getElementById("name").addEventListener("input", function() {
    let name = this.value;
    if(name.length < 3){
        this.style.borderColor = "red";
    } else {
        this.style.borderColor = "green";
    }
});
</script>

</body>
</html>
