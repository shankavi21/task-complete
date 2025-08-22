<?php 
include 'config.php'; 

if(isset($_GET['id'])){ 
    $id = $_GET['id']; 
    $sql = "SELECT * FROM entries WHERE id=$id"; 
    $result = $conn->query($sql); 
    $row = $result->fetch_assoc(); 
} 

if(isset($_POST['update'])){ 
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $phone = $_POST['phone']; 
    $district = $_POST['district'];
    $msg = $_POST['message'];

    $sql = "UPDATE entries SET 
            name='$name', 
            email='$email', 
            phone='$phone', 
            district='$district', 
            message='$msg' 
            WHERE id=$id"; 

    if($conn->query($sql) === TRUE){ 
        header("Location: view.php"); 
    } else { 
        echo "Error updating record: " . $conn->error; 
    } 
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Entry</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Update Entry</h2>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>District</label>
            <select name="district" class="form-control" required>
                <option value="">Select District</option>
                <?php 
                $districts = ["Colombo","Gampaha","Kalutara","Kandy","Matale","Nuwara Eliya","Galle","Matara","Hambantota","Jaffna","Kilinochchi","Mannar","Vavuniya","Mullaitivu","Batticaloa","Ampara","Trincomalee","Kurunegala","Puttalam","Anuradhapura","Polonnaruwa","Badulla","Moneragala","Ratnapura","Kegalle"];
                foreach($districts as $d){
                    $selected = ($row['district'] == $d) ? "selected" : "";
                    echo "<option value='$d' $selected>$d</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="3" required><?php echo htmlspecialchars($row['message']); ?></textarea>
        </div>
        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="view.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
