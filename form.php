<?php
// Include database connection
include './db_connect.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $student_name = $_POST['student_name'];
    $project_name = $_POST['project_name'];
    $start_date = $_POST['start_date'];
    $description = $_POST['description'];
    
    // Get selected programming languages (checkboxes)
    $languages = isset($_POST['languages']) ? implode(", ", $_POST['languages']) : "None";
    
    // TODO: STUDENTS SHOULD COMPLETE THIS SECTION
    // Insert data into database
    // HINT: Use mysqli_query() with an INSERT statement
    
    
    $sql = "INSERT INTO projects (student_name, project_name, start_date, description, programming_languages) 
            VALUES ('$student_name', '$project_name', '$start_date', '$description', '$languages')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Project added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Project</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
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
                        <a class="nav-link active" href="form.php">Add Project</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view.php">View Projects</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Form Section -->
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h2 class="mb-0">Add New Project</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="form.php">
                            <!-- Student Name -->
                            <div class="mb-3">
                                <label for="student_name" class="form-label">Student Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="student_name" name="student_name" 
                                       placeholder="Enter your full name" required>
                                <div class="form-text">Who is creating this project?</div>
                            </div>

                            <!-- Project Name -->
                            <div class="mb-3">
                                <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="project_name" name="project_name" 
                                       placeholder="e.g., School Management System" required>
                                <div class="form-text">Give your project a cool name!</div>
                            </div>

                            <!-- Start Date -->
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                                <div class="form-text">When did you start this project?</div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Project Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Describe what your project does and why it's awesome!" required></textarea>
                                <div class="form-text">Tell us about your project (minimum 20 characters)</div>
                            </div>

                            <!-- Programming Languages (Checkboxes) -->
                            <div class="mb-3">
                                <label class="form-label">Programming Languages <span class="text-danger">*</span></label>
                                <div class="form-text mb-2">Select all languages used in your project:</div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="HTML" id="lang_html">
                                    <label class="form-check-label" for="lang_html">
                                        HTML
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="CSS" id="lang_css">
                                    <label class="form-check-label" for="lang_css">
                                        CSS
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="Bootstrap" id="lang_bootstrap">
                                    <label class="form-check-label" for="lang_bootstrap">
                                        Bootstrap
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="PHP" id="lang_php">
                                    <label class="form-check-label" for="lang_php">
                                        PHP
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="MySQL" id="lang_mysql">
                                    <label class="form-check-label" for="lang_mysql">
                                        MySQL
                                    </label>
                                </div>
                                
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="languages[]" 
                                           value="JavaScript" id="lang_js">
                                    <label class="form-check-label" for="lang_js">
                                        JavaScript
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    Submit Project
                                </button>
                                <a href="index.html" class="btn btn-secondary">
                                    ← Back to Home
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© 2025 Student Projects Hackathon </p>
    </footer>

    <script src="/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
