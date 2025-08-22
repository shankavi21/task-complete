<?php 
include 'config.php'; 

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM entries 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%' 
        ORDER BY id DESC"; 
$result = $conn->query($sql); 
?> 

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Entries</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {background-color: #f8f9fa;}
    .container {background-color: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);}
    h2 {margin-bottom: 30px;}
    .search-box {max-width: 400px;}
    tr:hover {background-color: #f2f2f2;}
    th {cursor: pointer;}
</style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">All Entries</h2>

    <form method="GET" class="d-flex mb-4 search-box mx-auto">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by Name or Email" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if(!empty($search)) { ?>
            <a href="view.php" class="btn btn-secondary ms-2">Reset</a>
        <?php } ?>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover" id="entriesTable">
            <thead class="table-dark">
                <tr>
                    <th onclick="sortTable(0)">ID</th>
                    <th onclick="sortTable(1)">Name</th>
                    <th onclick="sortTable(2)">Email</th>
                    <th onclick="sortTable(3)">Phone</th>
                    <th onclick="sortTable(4)">District</th>
                    <th>Message</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            if ($result->num_rows > 0) { 
                while($row = $result->fetch_assoc()) { 
            ?> 
                <tr>
                    <td><?php echo $row['id']; ?></td> 
                    <td><?php echo htmlspecialchars($row['name']); ?></td> 
                    <td><?php echo htmlspecialchars($row['email']); ?></td> 
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['district']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>

                        <!-- Delete button triggers modal -->
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Delete</button>

                        <!-- Modal -->
                        <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Confirm Delete</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                Are you sure you want to delete this entry?
                              </div>
                              <div class="modal-footer">
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Yes, Delete</a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                </tr>
            <?php 
                } 
            } else { 
                echo "<tr><td colspan='7' class='text-center'>No entries found</td></tr>"; 
            } 
            ?> 
            </tbody>
        </table>
        <a href="insert.php" class="btn btn-success mt-3">Add New Entry</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS Table Sorting -->
<script>
function sortTable(n) {
  let table, rows, switching, i, x, y, shouldSwitch;
  table = document.getElementById("entriesTable");
  switching = true;
  while (switching) {
    switching = false;
    rows = table.rows;
    for (i = 1; i < (rows.length - 1); i++) {
      shouldSwitch = false;
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      if(x && y && x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
</script>
</body>
</html>
