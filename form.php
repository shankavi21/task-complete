<?php 
include 'config.php'; 

$message = ""; // to hold success/error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $name = trim($_POST['name']); 
    $email = trim($_POST['email']); 
    $phone = trim($_POST['phone']); 

    // PHP email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger'>Invalid email format!</div>";
    } elseif (strlen($name) < 3) {
        $message = "<div class='alert alert-danger'>Name must be at least 3 characters long!</div>";
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $message = "<div class='alert alert-danger'>Phone must be exactly 10 digits!</div>";
    } else {
        // Use prepared statements to insert safely
        $stmt = $conn->prepare("INSERT INTO form (name,email,phone) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $email, $phone);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Entry added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }

    $conn->close(); 
} 
?>

<!DOCTYPE html> 
<html lang="en"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1"> 
<title>Form - Tourism Explorer</title> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head> 
<body class="bg-light"> 
  <!-- Navbar (same as About/Home page style) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="home.html">Explore Sri Lanka</a>
    <div>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="home.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="form.php">Form</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.html">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="insert.php">Add Details</a></li>
      </ul>
    </div>
  </div>
</nav>


<div class="container mt-5"> 
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
          <h4 class="mb-0">Travel Booking Form</h4>
        </div>
        <div class="card-body">
          
          <!-- Show Success/Error Message -->
          <?php if(!empty($message)) echo $message; ?>

          <form method="POST" onsubmit="return validateForm()"> 
            <div class="mb-3"> 
              <label class="form-label">Name</label> 
              <input type="text" id="name" name="name" class="form-control" placeholder="Enter Name"> 
            </div> 
            <div class="mb-3"> 
              <label class="form-label">Email</label> 
              <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email"> 
            </div> 
            <div class="mb-3"> 
              <label class="form-label">Phone</label> 
              <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter Phone"> 
            </div> 

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Submit</button> 
              <button type="reset" class="btn btn-secondary">Clear Form</button> 
              <a href="home.html" class="btn btn-danger">Exit</a>
            </div>
          </form> 

        </div>
      </div>
    </div>
  </div>
</div> 

  <!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  &copy; 2025 Explore Sri Lanka. All rights reserved.
</footer>
<script> 
function validateForm() { 
    let name = document.getElementById("name").value.trim(); 
    let email = document.getElementById("email").value.trim(); 
    let phone = document.getElementById("phone").value.trim(); 

    if (name === "" || email === "" || phone === "") { 
        alert("All fields are required!"); 
        return false; 
    } 
    if (name.length < 3) {
        alert("Name must be at least 3 characters long!");
        return false;
    }
    if (!email.includes("@") || !email.includes(".")) {
        alert("Invalid email format!");
        return false;
    }
    if (!/^\d{10}$/.test(phone)) { 
        alert("Phone must be exactly 10 digits!"); 
        return false; 
    } 
    return true; 
} 
</script> 

</body> 
</html>
