<?php
// Include database connection
include 'db_connect.php';

// TODO: STUDENTS SHOULD COMPLETE THIS SECTION
// Fetch all projects from database
// HINT: Use mysqli_query() with a SELECT statement

$sql = "SELECT * FROM projects ORDER BY id DESC";
$result = mysqli_query($conn, $sql);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Projects</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.html">Hackathon 2025</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="form.php">Add Project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="view.php">View Projects</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Projects Section -->
    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>All Student Projects</h2>
            <a href="form.php" class="btn btn-success">
                Add New Project
            </a>
        </div>

        <!-- Projects Table -->
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Student Name</th>
                                <th scope="col">Project Name</th>
                                <th scope="col">Start Date</th>
                                <th scope="col">Description</th>
                                <th scope="col">Languages</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // TODO: STUDENTS SHOULD COMPLETE THIS SECTION
                            // Display projects from database
                            // HINT: Use mysqli_num_rows() and mysqli_fetch_assoc()
                            

                            
                            if (mysqli_num_rows($result) > 0) {
                                $counter = 1;
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<th scope='row'>" . $counter . "</th>";
                                    echo "<td>" . $row['student_name'] . "</td>";
                                    echo "<td>" . $row['project_name'] . "</td>";
                                    echo "<td>" . $row['start_date'] . "</td>";
                                    echo "<td>" . $row['description'] . "</td>";
                                    echo "<td><span class='badge bg-info'>" . $row['programming_languages'] . "</span></td>";
                                    echo "</tr>";
                                    $counter++;
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center'>No projects found. Be the first to add one!</td></tr>";
                            }
                           
                            ?>
<!--                             
                            /* SAMPLE DATA (Remove this when you connect to database)
                            <tr>
                                <th scope="row">1</th>
                                <td>Sample Student</td>
                                <td>Sample Project</td>
                                <td>2024-12-18</td>
                                <td>This is a sample project. Connect your database to see real data!</td>
                                <td><span class="badge bg-info">HTML, CSS, PHP</span></td>
                            </tr> */
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Projects</h5>
                        <p class="display-4">
                            <?php 
                            // TODO: Display total number of projects
                            // echo mysqli_num_rows($result);
                            echo "0"; // Placeholder
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Students Contributing</h5>
                        <p class="display-4">
                            <?php 
                            // TODO: Display unique students count
                            echo "0"; // Placeholder
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Most Used Language</h5>
                        <p class="display-4">PHP</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© 2024 Student Projects Hackathon</p>
    </footer>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
