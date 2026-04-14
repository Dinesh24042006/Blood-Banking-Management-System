<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>add donor</title>  
</head>  
<body>  
    <div class="container">  
        <div class="header">  
            <h1>ADD NEW DONOR</h1>  
        </div>  
        
        <!-- Donor Registration Form -->  
        <div class="form-section">  
            <form id="donorForm" method="POST" action="">  
                <?php  
                include 'db.php';  
                  
                // Check if we're in edit mode  
                $edit_id = isset($_GET['edit_id']) ? $_GET['edit_id'] : 0;  
                $edit_data = null;  
                  
                if ($edit_id) {  
                    $sql = "SELECT * FROM donors WHERE id = $edit_id";  
                    $result = $conn->query($sql);  
                    if ($result->num_rows > 0) {  
                        $edit_data = $result->fetch_assoc();  
                    }  
                }  
                ?>  
                  
                <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">  
                  
                <div class="row">  
                    <div class="col-md-6">  
                        <div class="mb-3">  
                            <label for="donorId" class="form-label">Donor ID</label>  
                            <input type="text" class="form-control" id="donorId" name="donorId" placeholder="Auto generated" readonly value="<?php echo isset($edit_data['id']) ? 'D' . $edit_data['id'] : ''; ?>">  
                        </div>  
                        <div class="mb-3">  
                            <label for="name" class="form-label">Name</label>  
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required value="<?php echo isset($edit_data['name']) ? htmlspecialchars($edit_data['name']) : ''; ?>">  
                            <div id="nameError" class="error-message">Name can only contain alphabets and spaces.</div>  
                        </div>  
                        <div class="mb-3">  
                            <label for="father" class="form-label">Father Name</label>  
                            <input type="text" class="form-control" id="father" name="father" placeholder="Enter Father Name" required value="<?php echo isset($edit_data['father']) ? htmlspecialchars($edit_data['father']) : ''; ?>">  
                            <div id="fatherError" class="error-message">Father name can only contain alphabets and spaces.</div>  
                        </div>  
                        <div class="mb-3">  
                            <label for="mother" class="form-label">Mother Name</label>  
                            <input type="text" class="form-control" id="mother" name="mother" placeholder="Enter Mother Name" required value="<?php echo isset($edit_data['mother']) ? htmlspecialchars($edit_data['mother']) : ''; ?>">  
                            <div id="motherError" class="error-message">Mother name can only contain alphabets and spaces.</div>  
                        </div>  
                        <div class="mb-3">  
                            <label for="dob" class="form-label">Date of Birth</label>  
                            <input type="date" class="form-control" id="dob" name="dob" required value="<?php echo isset($edit_data['dob']) ? $edit_data['dob'] : ''; ?>">  
                            <div id="dobError" class="error-message">Donor must be 18 years or older to donate blood.</div>  
                        </div>  
                    </div>  
                    <div class="col-md-6">  
                        <div class="mb-3">  
                            <label for="gender" class="form-label">Gender</label>  
                            <select class="form-control" id="gender" name="gender" required>  
                                <option value="">Select</option>  
                                <option value="Male" <?php echo (isset($edit_data['gender']) && $edit_data['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>  
                                <option value="Female" <?php echo (isset($edit_data['gender']) && $edit_data['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>  
                                <option value="Other" <?php echo (isset($edit_data['gender']) && $edit_data['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>  
                            </select>  
                        </div>  
                        <div class="mb-3">  
                            <label for="blood" class="form-label">Blood Group</label>  
                            <select class="form-control" id="blood" name="blood" required>  
                                <option value="">Select</option>  
                                <option value="A+" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'A+') ? 'selected' : ''; ?>>A+</option>  
                                <option value="A-" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'A-') ? 'selected' : ''; ?>>A-</option>  
                                <option value="B+" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'B+') ? 'selected' : ''; ?>>B+</option>  
                                <option value="B-" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'B-') ? 'selected' : ''; ?>>B-</option>  
                                <option value="AB+" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'AB+') ? 'selected' : ''; ?>>AB+</option>  
                                <option value="AB-" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'AB-') ? 'selected' : ''; ?>>AB-</option>  
                                <option value="O+" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'O+') ? 'selected' : ''; ?>>O+</option>  
                                <option value="O-" <?php echo (isset($edit_data['blood']) && $edit_data['blood'] == 'O-') ? 'selected' : ''; ?>>O-</option>  
                            </select>  
                        </div>  
                        <div class="mb-3">  
                            <label for="weight" class="form-label">Weight (in kg)</label>  
                            <div class="input-group">
                                <input type="number" class="form-control" id="weight" name="weight" placeholder="Enter weight in kg" min="30" max="200" step="0.1" required value="<?php echo isset($edit_data['weight']) ? $edit_data['weight'] : ''; ?>">
                                <span class="input-group-text">kg</span>
                            </div>
                            <div id="weightError" class="error-message">Donor must weigh 50kg or above to donate blood.</div>  
                        </div>  
                        <div class="mb-3">  
                            <label for="address" class="form-label">Address</label>  
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter Complete Address" required><?php echo isset($edit_data['address']) ? htmlspecialchars($edit_data['address']) : ''; ?></textarea>  
                        </div>  
                        <div class="mb-3">  
                            <label for="mobile" class="form-label">Mobile No</label>  
                            <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter 10-digit Mobile Number" required value="<?php echo isset($edit_data['mobile']) ? $edit_data['mobile'] : ''; ?>">  
                            <div id="mobileError" class="error-message">Mobile number must be exactly 10 digits.</div>  
                        </div>  
                    </div>  
                </div>  
                  
                <?php if ($edit_id): ?>  
                    <button type="submit" class="btn btn-success" name="updateDonor">Update Donor</button>  
                    <a href="add donor.php" class="btn btn-secondary">Cancel</a>  
                <?php else: ?>  
                    <button type="submit" class="btn btn-primary" name="addDonor">Add Donor</button>  
                    <button type="reset" class="btn btn-secondary">Reset</button>  
                <?php endif; ?>  
            </form>  
        </div>  

        <!-- Donor List Table -->  
        <div class="table-container">  
            <h2>Donor List</h2>  
            <div class="row mb-3">  
                <div class="col-md-6">  
                    <input type="text" class="form-control" id="searchInput" placeholder="Search...">  
                </div>  
            </div>  
            <table class="table table-bordered table-striped">  
                <thead>  
                    <tr>  
                        <th>ID</th>  
                        <th>Donor Name</th>  
                        <th>Age</th>  
                        <th>Weight</th>
                        <th>Blood Group</th>  
                        <th>Contact</th>  
                        <th>Action</th>  
                    </tr>  
                </thead>  
                <style>  
        /* Navigation */  
        .navbar {  
            background-color: #fff;  
            padding: 15px 30px;  
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);  
            display: flex;  
            gap: 20px;  
            margin-bottom: 20px;  
        }  
        .navbar a { text-decoration: none; color: #555; font-weight: 600; font-size: 16px; }  
        .navbar a:hover { color: #d32f2f; }  
        .navbar a.active { color: #d32f2f; border-bottom: 2px solid #d32f2f; }  
        
        body {  
            font-family: Arial, sans-serif;  
            background-color: #f5f5f5;  
            margin: 0;  
            padding: 20px;  
        }  
        .container {  
            max-width: 1200px;  
            margin: 0 auto;  
            background-color: white;  
            padding: 20px;  
            border-radius: 5px;  
            box-shadow: 0 0 10px rgba(0,0,0,0.1);  
        }  
        .header {  
            background-color: #3c8dbc;  
            color: white;  
            padding: 10px 15px;  
            margin-bottom: 20px;  
            border-radius: 3px;  
        }  
        .form-section {  
            background-color: #f9f9f9;  
            padding: 15px;  
            border-radius: 5px;  
            margin-bottom: 20px;  
        }  
        .table-container {  
            overflow-x: auto;  
        }  
        table {  
            width: 100%;  
            border-collapse: collapse;  
        }  
        th, td {  
            border: 1px solid #ddd;  
            padding: 8px;  
            text-align: left;  
        }  
        th {  
            background-color: #f2f2f2;  
        }  
        .btn-primary {  
            background-color: #3c8dbc;  
            border-color: #367fa9;  
            color: white;  
            padding: 8px 16px;  
            border-radius: 4px;  
            border: none;  
            cursor: pointer;  
        }  
        .btn-success {  
            background-color: #00a65a;  
            border-color: #008d4c;  
            color: white;  
            padding: 8px 16px;  
            border-radius: 4px;  
            border: none;  
            cursor: pointer;  
        }  
        .btn-danger {  
            background-color: #dd4b39;  
            border-color: #d73925;  
            color: white;  
            padding: 8px 16px;  
            border-radius: 4px;  
            border: none;  
            cursor: pointer;  
        }  
        .btn-secondary {  
            background-color: #6c757d;  
            border-color: #6c757d;  
            color: white;  
            padding: 8px 16px;  
            border-radius: 4px;  
            border: none;  
            cursor: pointer;  
        }  
        .btn-sm {  
            padding: 4px 8px;  
            font-size: 14px;  
        }  
        .form-control {  
            width: 100%;  
            padding: 8px 12px;  
            border: 1px solid #ddd;  
            border-radius: 4px;  
            box-sizing: border-box;  
        }  
        .mb-3 {  
            margin-bottom: 15px;  
        }  
        .row {  
            display: flex;  
            flex-wrap: wrap;  
            margin-right: -10px;  
            margin-left: -10px;  
        }  
        .col-md-6 {  
            flex: 0 0 50%;  
            max-width: 50%;  
            padding: 0 10px;  
            box-sizing: border-box;  
        }  
        .col-md-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .col-md-8 {
            flex: 0 0 66.666667%;
            max-width: 66.666667%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .table-striped tbody tr:nth-of-type(odd) {  
            background-color: rgba(0,0,0,.05);  
        }  
        .error-message {  
            color: #dc3545;  
            font-size: 0.875em;  
            margin-top: 5px;  
            display: none;  
        }  
        .is-invalid {  
            border-color: #dc3545;  
        }  
        .text-center {  
            text-align: center;  
        }
        .input-group {
            display: flex;
            align-items: center;
        }
        .input-group-text {
            padding: 8px 12px;
            background-color: #e9ecef;
            border: 1px solid #ddd;
            border-right: none;
            border-radius: 4px 0 0 4px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 4px 4px 0;
        }
    </style>
                <tbody id="donorTableBody">  
                    <?php   
                    // Function to validate name (only alphabets and spaces)
                    function validateName($name) {
                        // Remove multiple spaces and trim
                        $name = trim(preg_replace('/\s+/', ' ', $name));
                        
                        // Check if name contains only alphabets and spaces
                        if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
                            return false;
                        }
                        
                        // Check minimum length (at least 2 characters)
                        if (strlen($name) < 2) {
                            return false;
                        }
                        
                        return true;
                    }
                    
                    // Function to sanitize name
                    function sanitizeName($name) {
                        // Trim and remove multiple spaces
                        $name = trim(preg_replace('/\s+/', ' ', $name));
                        
                        // Capitalize first letter of each word
                        $name = ucwords(strtolower($name));
                        
                        return $name;
                    }
                    
                    // Handle form submission for adding donor  
                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addDonor'])) {  
                        $name = trim($_POST['name']);  
                        $father = trim($_POST['father']);  
                        $mother = trim($_POST['mother']);  
                        $dob = $_POST['dob'];  
                        $gender = $_POST['gender'];  
                        $blood = $_POST['blood'];  
                        $weight = $_POST['weight'];  
                        $address = trim($_POST['address']);  
                        $mobile = $_POST['mobile'];  
                          
                        // Validate names
                        $nameError = '';
                        $fatherError = '';
                        $motherError = '';
                        
                        if (!validateName($name)) {
                            $nameError = 'Name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                        
                        if (!validateName($father)) {
                            $fatherError = 'Father name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                        
                        if (!validateName($mother)) {
                            $motherError = 'Mother name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                        
                        // Calculate age  
                        $birthDate = new DateTime($dob);  
                        $today = new DateTime();  
                        $age = $today->diff($birthDate)->y;  
                          
                        // Validate mobile number (exactly 10 digits)
                        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                            echo "<script>alert('Error: Mobile number must be exactly 10 digits.');</script>";
                        }
                        // Check name validation errors
                        elseif ($nameError !== '' || $fatherError !== '' || $motherError !== '') {
                            $errorMsg = '';
                            if ($nameError !== '') $errorMsg .= "• " . $nameError . "\\n";
                            if ($fatherError !== '') $errorMsg .= "• " . $fatherError . "\\n";
                            if ($motherError !== '') $errorMsg .= "• " . $motherError . "\\n";
                            echo "<script>alert('Error: \\n" . $errorMsg . "');</script>";
                        }
                        // Check if donor is 18 or older  
                        elseif ($age < 18) {  
                            echo "<script>alert('Error: Donor age below 18. Cannot donate blood.');</script>";  
                        } 
                        // Check if donor weight is 50kg or above
                        elseif ($weight < 50) {
                            echo "<script>alert('Error: Donor weight is below 50kg. Minimum 50kg required to donate blood.');</script>";
                        }
                        else {  
                            // Sanitize names (capitalize properly)
                            $name = sanitizeName($name);
                            $father = sanitizeName($father);
                            $mother = sanitizeName($mother);
                            
                            $sql = "INSERT INTO donors (name, father, mother, dob, gender, blood, weight, address, mobile)  
                            VALUES ('$name', '$father', '$mother', '$dob', '$gender', '$blood', '$weight', '$address', '$mobile')";  

                            if ($conn->query($sql) === TRUE) {  
                                echo "<script>alert('New donor added successfully');</script>";  
                                echo "<script>window.location.href = 'add donor.php';</script>";  
                            } else {  
                                echo "<script>alert('Error: " . $conn->error . "');</script>";  
                            }  
                        }  
                    }  
                      
                    // Handle form submission for updating donor  
                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateDonor'])) {  
                        $edit_id = $_POST['edit_id'];  
                        $name = trim($_POST['name']);  
                        $father = trim($_POST['father']);  
                        $mother = trim($_POST['mother']);  
                        $dob = $_POST['dob'];  
                        $gender = $_POST['gender'];  
                        $blood = $_POST['blood'];  
                        $weight = $_POST['weight'];  
                        $address = trim($_POST['address']);  
                        $mobile = $_POST['mobile'];  
                          
                        // Validate names
                        $nameError = '';
                        $fatherError = '';
                        $motherError = '';
                        
                        if (!validateName($name)) {
                            $nameError = 'Name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                        
                        if (!validateName($father)) {
                            $fatherError = 'Father name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                        
                        if (!validateName($mother)) {
                            $motherError = 'Mother name can only contain alphabets and spaces (minimum 2 characters).';
                        }
                          
                        // Calculate age  
                        $birthDate = new DateTime($dob);  
                        $today = new DateTime();  
                        $age = $today->diff($birthDate)->y;  
                          
                        // Validate mobile number (exactly 10 digits)
                        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                            echo "<script>alert('Error: Mobile number must be exactly 10 digits.');</script>";
                        }
                        // Check name validation errors
                        elseif ($nameError !== '' || $fatherError !== '' || $motherError !== '') {
                            $errorMsg = '';
                            if ($nameError !== '') $errorMsg .= "• " . $nameError . "\\n";
                            if ($fatherError !== '') $errorMsg .= "• " . $fatherError . "\\n";
                            if ($motherError !== '') $errorMsg .= "• " . $motherError . "\\n";
                            echo "<script>alert('Error: \\n" . $errorMsg . "');</script>";
                        }
                        // Check if donor is 18 or older  
                        elseif ($age < 18) {  
                            echo "<script>alert('Error: Donor age below 18. Cannot donate blood.');</script>";  
                        } 
                        // Check if donor weight is 50kg or above
                        elseif ($weight < 50) {
                            echo "<script>alert('Error: Donor weight is below 50kg. Minimum 50kg required to donate blood.');</script>";
                        }
                        else {  
                            // Sanitize names (capitalize properly)
                            $name = sanitizeName($name);
                            $father = sanitizeName($father);
                            $mother = sanitizeName($mother);
                            
                            $sql = "UPDATE donors SET   
                                    name='$name',   
                                    father='$father',   
                                    mother='$mother',   
                                    dob='$dob',   
                                    gender='$gender',   
                                    blood='$blood',   
                                    weight='$weight',
                                    address='$address',   
                                    mobile='$mobile'   
                                    WHERE id=$edit_id";  

                            if ($conn->query($sql) === TRUE) {  
                                echo "<script>alert('Donor updated successfully');</script>";  
                                echo "<script>window.location.href = 'add donor.php';</script>";  
                            } else {  
                                echo "<script>alert('Error: " . $conn->error . "');</script>";  
                            }  
                        }  
                    }  

                    // Handle delete action  
                    if (isset($_GET['delete_id'])) {  
                        $delete_id = $_GET['delete_id'];  
                        $sql = "DELETE FROM donors WHERE id=$delete_id";  
                          
                        if ($conn->query($sql) === TRUE) {  
                            echo "<script>alert('Donor deleted successfully');</script>";  
                            echo "<script>window.location.href = 'add donor.php';</script>";  
                        } else {  
                            echo "<script>alert('Error deleting donor: " . $conn->error . "');</script>";  
                        }  
                    }  

                    // Fetch and display donors  
                    $sql = "SELECT id, name, dob, weight, blood, mobile FROM donors";  
                    $result = $conn->query($sql);  

                    if ($result->num_rows > 0) {  
                        while($row = $result->fetch_assoc()) {  
                            // Calculate age from DOB  
                            $birthDate = new DateTime($row['dob']);  
                            $today = new DateTime();  
                            $age = $today->diff($birthDate)->y;  
                              
                            echo "<tr>  
                                <td>D" . $row['id'] . "</td>  
                                <td>" . htmlspecialchars($row['name']) . "</td>  
                                <td>" . $age . " years</td>  
                                <td>" . $row['weight'] . " kg</td>  
                                <td>" . $row['blood'] . "</td>  
                                <td>" . $row['mobile'] . "</td>  
                                <td class='text-center'>  
                                    <a href='add donor.php?edit_id=" . $row['id'] . "' class='btn btn-primary btn-sm'>Edit</a>  
                                    <a href='add donor.php?delete_id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this donor?')\">Delete</a>  
                                </td>  
                            </tr>";  
                        }  
                    } else {  
                        echo "<tr><td colspan='7' class='text-center'>No donors found</td></tr>";  
                    }  
                    ?>  
                </tbody>  
            </table>  
        </div>  
    </div>  

    <script>  
        // Function to validate name (only alphabets and spaces)
        function validateNameInput(value) {
            if (value.trim() === '') {
                return { isValid: false, message: 'This field is required.' };
            }
            
            // Check if contains only alphabets and spaces
            if (!/^[a-zA-Z\s]+$/.test(value)) {
                return { isValid: false, message: 'Only alphabets and spaces are allowed.' };
            }
            
            // Check minimum length (at least 2 characters)
            if (value.trim().length < 2) {
                return { isValid: false, message: 'Minimum 2 characters required.' };
            }
            
            // Check if name contains at least one alphabet (not just spaces)
            if (!/[a-zA-Z]/.test(value)) {
                return { isValid: false, message: 'Name must contain at least one alphabet.' };
            }
            
            return { isValid: true, message: '' };
        }
        
        // Name validation
        const nameInput = document.getElementById('name');
        const nameError = document.getElementById('nameError');
        
        nameInput.addEventListener('input', function() {
            const value = this.value;
            const validation = validateNameInput(value);
            
            if (value === '') {
                this.classList.remove('is-invalid');
                nameError.style.display = 'none';
                return;
            }
            
            if (!validation.isValid) {
                this.classList.add('is-invalid');
                nameError.textContent = validation.message;
                nameError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                nameError.style.display = 'none';
            }
        });
        
        // Father name validation
        const fatherInput = document.getElementById('father');
        const fatherError = document.getElementById('fatherError');
        
        fatherInput.addEventListener('input', function() {
            const value = this.value;
            const validation = validateNameInput(value);
            
            if (value === '') {
                this.classList.remove('is-invalid');
                fatherError.style.display = 'none';
                return;
            }
            
            if (!validation.isValid) {
                this.classList.add('is-invalid');
                fatherError.textContent = validation.message;
                fatherError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                fatherError.style.display = 'none';
            }
        });
        
        // Mother name validation
        const motherInput = document.getElementById('mother');
        const motherError = document.getElementById('motherError');
        
        motherInput.addEventListener('input', function() {
            const value = this.value;
            const validation = validateNameInput(value);
            
            if (value === '') {
                this.classList.remove('is-invalid');
                motherError.style.display = 'none';
                return;
            }
            
            if (!validation.isValid) {
                this.classList.add('is-invalid');
                motherError.textContent = validation.message;
                motherError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                motherError.style.display = 'none';
            }
        });
        
        // Mobile number validation
        const mobileInput = document.getElementById('mobile');
        const mobileError = document.getElementById('mobileError');
        
        mobileInput.addEventListener('input', function() {
            const mobileValue = this.value.trim();
            
            if (mobileValue === '') {
                this.classList.remove('is-invalid');
                mobileError.style.display = 'none';
                return;
            }
            
            // Check if exactly 10 digits and only numbers
            if (!/^[0-9]{10}$/.test(mobileValue)) {
                this.classList.add('is-invalid');
                mobileError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                mobileError.style.display = 'none';
            }
        });
        
        // Age validation
        const dobInput = document.getElementById('dob');
        const dobError = document.getElementById('dobError');
        
        dobInput.addEventListener('change', function() {
            const dobValue = this.value;
            
            if (!dobValue) {
                this.classList.remove('is-invalid');
                dobError.style.display = 'none';
                return;
            }
            
            const birthDate = new Date(dobValue);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            if (age < 18) {
                this.classList.add('is-invalid');
                dobError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                dobError.style.display = 'none';
            }
        });
        
        // Weight validation
        const weightInput = document.getElementById('weight');
        const weightError = document.getElementById('weightError');
        
        weightInput.addEventListener('input', function() {
            const weightValue = parseFloat(this.value);
            
            if (isNaN(weightValue)) {
                this.classList.remove('is-invalid');
                weightError.style.display = 'none';
                return;
            }
            
            if (weightValue < 50) {
                this.classList.add('is-invalid');
                weightError.style.display = 'block';
            } else {
                this.classList.remove('is-invalid');
                weightError.style.display = 'none';
            }
        });
        
        // Form validation before submission
        document.getElementById('donorForm').addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessages = [];
            
            // Validate name
            const nameValue = nameInput.value.trim();
            const nameValidation = validateNameInput(nameValue);
            if (!nameValidation.isValid) {
                nameInput.classList.add('is-invalid');
                nameError.textContent = nameValidation.message;
                nameError.style.display = 'block';
                isValid = false;
                errorMessages.push('• Name: ' + nameValidation.message);
            }
            
            // Validate father name
            const fatherValue = fatherInput.value.trim();
            const fatherValidation = validateNameInput(fatherValue);
            if (!fatherValidation.isValid) {
                fatherInput.classList.add('is-invalid');
                fatherError.textContent = fatherValidation.message;
                fatherError.style.display = 'block';
                isValid = false;
                errorMessages.push('• Father Name: ' + fatherValidation.message);
            }
            
            // Validate mother name
            const motherValue = motherInput.value.trim();
            const motherValidation = validateNameInput(motherValue);
            if (!motherValidation.isValid) {
                motherInput.classList.add('is-invalid');
                motherError.textContent = motherValidation.message;
                motherError.style.display = 'block';
                isValid = false;
                errorMessages.push('• Mother Name: ' + motherValidation.message);
            }
            
            // Validate mobile number
            const mobileValue = mobileInput.value.trim();
            if (!/^[0-9]{10}$/.test(mobileValue)) {
                mobileInput.classList.add('is-invalid');
                mobileError.style.display = 'block';
                isValid = false;
                errorMessages.push('• Mobile: Must be exactly 10 digits');
            }
            
            // Validate age
            const dobValue = dobInput.value;
            if (dobValue) {
                const birthDate = new Date(dobValue);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                if (age < 18) {
                    dobInput.classList.add('is-invalid');
                    dobError.style.display = 'block';
                    isValid = false;
                    errorMessages.push('• Age: Donor must be 18 years or older');
                }
            }
            
            // Validate weight
            const weightValue = parseFloat(weightInput.value);
            if (weightValue < 50) {
                weightInput.classList.add('is-invalid');
                weightError.style.display = 'block';
                isValid = false;
                errorMessages.push('• Weight: Must be 50kg or above');
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fix the following errors:\n\n' + errorMessages.join('\n'));
            }
        });
        
        // Auto-format names on blur (capitalize first letter of each word)
        nameInput.addEventListener('blur', function() {
            if (this.value.trim() !== '' && /^[a-zA-Z\s]+$/.test(this.value)) {
                // Remove extra spaces and capitalize each word
                this.value = this.value.trim().replace(/\s+/g, ' ')
                    .toLowerCase()
                    .replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
            }
        });
        
        fatherInput.addEventListener('blur', function() {
            if (this.value.trim() !== '' && /^[a-zA-Z\s]+$/.test(this.value)) {
                // Remove extra spaces and capitalize each word
                this.value = this.value.trim().replace(/\s+/g, ' ')
                    .toLowerCase()
                    .replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
            }
        });
        
        motherInput.addEventListener('blur', function() {
            if (this.value.trim() !== '' && /^[a-zA-Z\s]+$/.test(this.value)) {
                // Remove extra spaces and capitalize each word
                this.value = this.value.trim().replace(/\s+/g, ' ')
                    .toLowerCase()
                    .replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
            }
        });
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#donorTableBody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
    </script>  
</body>  
</html>