<!doctype html>
<html lang="en">

<head>
    <title>Question Bank</title>
    <meta charset="UTF-8">
    
    <!-- meta description -->
    <meta name="description" content="Government Arts and Science College, Palkulam, Kanyakumari, offers diverse academic programs in arts, science, and technology, aiming to empower students for future success." />
    
    <meta name="keywords" content="Gasckk, Gascpkk, Government Arts and Science College Palkulam Kanyakumari, gasckk Palkulam, gasckk kanyakumari, government arts and science college palkulam, government arts and science college kanyakumari, government arts and science college kk, govt college kanyakumari, govt college palkulam kanyakumari, govt clg kanyakumari" />
    
    <meta name="google-site-verification" content="FjfF09TFbNLpA8rXWwKDHEFqVlNRvY0JTQz5cRZ5FOg" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Favicon -->
    <link rel="shortcut icon" href="images/college-logo-01.png" type="image/png">
    
    <!-- CSS Links -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/aos.animation.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/jquery.nice-number.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/default.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <style>
        .result-section {
            margin-top: 2rem;
            display: none; /* Hidden by default, will display after form submission */
        }
    </style>
</head>
<body>
    
    <!--====== HEADER PART START ======-->
    
  <?php
    include_once("header.php");
    ?>
    
    <!--====== HEADER PART ENDS ======-->
    <!--====== PAGE BANNER PART START ======-->
    
    <section id="page-banner" class="pt-105 pb-110 bg_cover" data-overlay="8" style="background-image: url(images/banner/question-download.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-banner-cont">
                        <h1 class="dept-head" data-aos="fade-in">Question Bank</h1> 
                        
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Question Bank</li>
                            </ol>
                        
                    </div>  <!-- page banner cont -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    

<div class="container mt-5">
    <h2 class="mb-4">Question Bank</h2>

    <!-- Form for selecting graduation, course, semester, and year -->
    <form id="questionForm" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="graduation" class="form-label">Graduation</label>
            <select id="graduation" name="graduation" class="form-select" required onchange="updateCoursesSemesters()">
                <option value="" disabled selected>Select Graduation</option>
                <option value="UG">UG</option>
                <option value="PG">PG</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="course" class="form-label">Course</label>
            <select id="course" name="course" class="form-select" required>
                <option value="" disabled selected>Select Course</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="semester" class="form-label">Semester</label>
            <select id="semester" name="semester" class="form-select" required>
                <option value="" disabled selected>Select Semester</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="year" class="form-label">Year</label>
            <select id="year" name="year" class="form-select" required>
                <option value="" disabled selected>Select Year</option>
                <option value="2020">2020</option>
                <option value="2021">2021</option>
                <option value="2022">2022</option>
                <option value="2023">2023</option>
                <option value="2024">2024</option>
                <option value="2025">2025</option>
                 <option value="2026">2026</option>
                  <option value="2027">2027</option>
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>


    <!-- Result Section for displaying fetched data -->
    <div id="questionBankTable" class="result-section">
        <!-- <h4>Results:</h4> -->
        <div id="resultsContainer"></div>
    </div>
</div>


<!--====== FOOTER PART START ======-->
      <?php
    include_once("footer.php");
    ?>
    <!--====== FOOTER PART ENDS ======-->


<script>
    // Function to update courses and semesters based on graduation selection
    function updateCoursesSemesters() {
        var graduation = document.getElementById("graduation").value;
        var courseSelect = document.getElementById("course");
        var semesterSelect = document.getElementById("semester");
        // Clear existing options
        courseSelect.innerHTML = '<option value="" disabled selected>Select Course</option>';
        semesterSelect.innerHTML = '<option value="" disabled selected>Select Semester</option>';
        var ugCourses = [
            { name: "B.A. English", value: "B.A. English" },
            { name: "B.B.A.", value: "B.B.A. Business Administration" },
            { name: "B.Com", value: "B.Com. (Commerce)" },
            { name: "B.Sc. Mathematics", value: "B.Sc. Mathematics" },
            { name: "B.Sc. Physics", value: "B.Sc. Physics" },
            { name: "B.Sc. Chemistry", value: "B.Sc. Chemistry" },
            { name: "B.C.A", value: "B.C.A. Bachelor of Computer Application" }
        ];
        var pgCourses = [
            { name: "M.A. English", value: "M.A English" },
            { name: "M.Sc. Mathematics", value: "M.Sc Maths" },
            { name: "M.Com", value: "M.Com" }
        ];
        var semesters = [];
        var courses = [];

        if (graduation === "UG") {
                semesters = ["semester 1", "semester 2", "semester 3", "semester 4", "semester 5", "semester 6"];
                courses = ugCourses;
            } else if (graduation === "PG") {
                semesters = ["semester 1", "semester 2", "semester 3", "semester 4"];
                courses = pgCourses;
            }

            // Populate course options with custom display text
            courses.forEach(function(course) {
                var option = document.createElement("option");
                option.value = course.value;  // Original value for backend processing
                option.text = course.name;    // Custom text for display
                courseSelect.add(option);
            });

            // Populate semester options with Roman numerals for display
            semesters.forEach(function(semester) {
                var semesterNumber = semester.split(' ')[1]; // Extracting the numeric part
                var option = document.createElement("option");
                option.value = semester; // Keep original value for backend processing
                option.text = "Semester " + convertToRoman(semesterNumber); // Display "Semester I", "Semester II", etc.
                semesterSelect.add(option);
            });
        }

        // Function to convert numbers to Roman numerals
        function convertToRoman(num) {
            const romanNumerals = ['I', 'II', 'III', 'IV', 'V', 'VI'];
            return romanNumerals[num - 1] || num; // Return the Roman numeral or the number itself if out of bounds
        }
    // Function to handle form submission and fetch question papers using AJAX
    document.getElementById("questionForm").addEventListener("submit", function(event) {
        event.preventDefault(); // Prevent form from submitting normally
        var formData = new FormData(this);
        // Send AJAX request to PHP script
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "fetch_questions.php", true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById("resultsContainer").innerHTML = xhr.responseText;
                document.getElementById("questionBankTable").style.display = 'block';
                window.scrollTo({
                    top: document.getElementById("questionBankTable").offsetTop,
                    behavior: 'smooth'
                });
            }
        };
        xhr.send(formData);
    });
</script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <!-- jQuery (necessary for Owl Carousel) -->
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
     <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!--====== jquery js ======-->
    
    <script src="js/vendor/jquery-1.12.4.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="js/bootstrap.min.js"></script>
    
    <!--====== Slick js ======-->
    <script src="js/slick.min.js"></script>
    
    <!--====== Magnific Popup js ======-->
    <script src="js/jquery.magnific-popup.min.js"></script>
    
    <!--====== Counter Up js ======-->
    <script src="js/waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    
    <!--====== Nice Select js ======-->
    <script src="js/jquery.nice-select.min.js"></script>
    
    <!--====== Nice Number js ======-->
    <script src="js/jquery.nice-number.min.js"></script>
    
    <!--====== Count Down js ======-->
    <script src="js/jquery.countdown.min.js"></script>
    
    <!--====== Validator js ======-->
    <script src="js/validator.min.js"></script>
    
    <!--====== Ajax Contact js ======-->
    <script src="js/ajax-contact.js"></script>
    
    <!--====== Main js ======-->
    <!--<script src="js/main.js"></script>-->
    
    <!--====== owl carousel js ======-->
    <script src="js/owl.carousel.min.js"></script>
    
     <script src="js/script.js"></script>


</body>
</html>
