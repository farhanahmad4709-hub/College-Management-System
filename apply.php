<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Specific styles for the apply page */
        .apply-section {
            padding: 50px 0;
            background-color: #f8f9fa;
        }
        .apply-form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .btn-primary {
            background-color: #f44336;
            border-color: #f44336;
        }
        .btn-primary:hover {
            background-color: #d32f2f;
            border-color: #d32f2f;
        }
        .alert {
            margin-top: 20px;
        }
        .form-control-file { /* Style for file input */
            padding-top: .375rem;
            padding-bottom: .375rem;
        }
    </style>
</head>
<body>
    <section class="sub-header">
<?php include('header.php');?>
    <h2 class="text-center mb-4">Apply for Admission to GDCKKK College</h2>
    </section>


 
  <section class="apply-section">
    <div class="container">
    <p class="text-center text-muted mb-5">Please fill out the form carefully with accurate information.</p>        

                    <div class="apply-form-container">
                        <form action="apply_submit.php" method="POST"> <h4>Personal Information</h4>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="first_name">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" required value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" required value="">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gender">Gender <span class="text-danger">*</span></label>
                                        <select class="form-control" id="gender" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="email" name="email" required value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g., +923XXYYYYYYY" required value="">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="cnic">CNIC Number (e.g., XXXXXXXXXXXXX) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cnic" name="cnic" placeholder="13 digits without hyphens" pattern="[0-9]{13}" title="CNIC must be 13 digits" required value="">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="profile_pic">Upload Profile Picture (JPG, PNG, GIF, Max 5MB)</label>
                                    <input type="file" class="form-control-file" id="profile_pic" name="profile_pic" accept="image/jpeg, image/png, image/gif">
                                </div>
                            </div>

                            <h4>Address Information</h4>
                            <hr>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="address">Street Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="address" name="address" required value="">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">City <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="city" name="city" required value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="province">Province <span class="text-danger">*</span></label>
                                        <select class="form-control" id="province" name="province" required>
                                            <option value="">Select Province</option>
                                            <option value="KP">Khyber Pakhtunkhwa</option>
                                            <option value="Punjab">Punjab</option>
                                            <option value="Sindh">Sindh</option>
                                            <option value="Balochistan">Balochistan</option>
                                            <option value="GB">Gilgit-Baltistan</option>
                                            <option value="AJK">Azad Jammu & Kashmir</option>
                                            <option value="Islamabad">Islamabad Capital Territory</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="zip_code">Zip Code (Optional)</label>
                                        <input type="text" class="form-control" id="zip_code" name="zip_code" value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="country">Country <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="country" name="country" required value="Pakistan">
                                    </div>
                                </div>
                            </div>

                            <h4>Academic Information</h4>
                            <hr>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="previous_degree">Previous Degree/Qualification <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="previous_degree" name="previous_degree" placeholder="e.g., Intermediate, FSc, A-Levels, Bachelor's" required value="">
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="previous_institute">Previous Institute/College/University <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="previous_institute" name="previous_institute" required value="">
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="gpa">GPA / Percentage (e.g., 3.50 or 85.00) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="gpa" name="gpa" required value="">
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-group">
                                    <label for="admission_course">Applying for Course <span class="text-danger">*</span></label>
                                    <select class="form-control" id="admission_course" name="admission_course" required>
                                        <option value="">Select a Course</option>
                                        <option value="1">Bachelor of Science in Computer Science</option>
                                        <option value="2">Bachelor of Business Administration</option>
                                        <option value="3">Associate Degree in Arts</option>
                                        <option value="4">BS Chemistry</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Submit Application</button>
                        </form>
                    </div>
    </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<!---------Footer-------->

<?php include('footer.php');?>

    <!---------javaScript for Menu-------->
    <script>
  var navLinks = document.getElementById('navLinks');
 

  function showMenu() {
    navLinks.style.right="0";
  }
  function hideMenu() {
    navLinks.style.right="-200px";
  }

  closeBtn.addEventListener('click', function () {
    navLinks.classList.remove('show');
  });
</script>


</body>
</html>
