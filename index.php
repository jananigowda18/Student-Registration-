
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
<div class="container">
   <h2>Student Registration Form</h2>
   <form action="process.php" method="POST" id="regForm">
   <label>Full Name</label>
        <input type="text" name="name" id="name"
               placeholder="Enter your name" required>
     <label>Email</label>
        <input type="email" name="email" id="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" id="phone"
               placeholder="Enter 10 digit phone number"
               pattern="[0-9]{10}" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        
<label>Course</label>
<select name="course" required>
    <option value="">Select Course</option>
    <option>B.E. in Computer Science and Engineering (CSE)</option>
    <option>B.E. in Information Science and Engineering (ISE)</option>
    <option>B.E. in Artificial Intelligence and Machine Learning (AIML)</option>
    <option>B.E. in Electronics and Communication Engineering (ECE)</option>
    <option>B.E. in Mechanical Engineering</option>
    <option>B.E. in Civil Engineering</option>
</select>
     <button type="submit">Register Now</button>
    </form>
    </div>
</body>
</html>
