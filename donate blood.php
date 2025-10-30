<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate Blood Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      padding: 60px;
    }

    .form-container {
      background: #fff;
      padding: 25px;
      max-width: 400px;
      margin: auto;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #d32f2f;
    }

    .form-group {
      display: flex;
      align-items: center;
      margin-top: 15px;
    }

    .form-group label {
      width: 120px;
      font-weight: bold;
    }

    .form-group input,
    .form-group select {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .gender-options {
      display: flex;
      gap: 10px;
      margin-left: 10px;
    }

    .error {
      color: red;
      font-size: 0.9em;
      margin-top: 5px;
      margin-left: 120px;
    }

.navbar {
  position: absolute;
  top: 20px;
  left: 20px;
  display: flex;
  gap: 10px;
  background-color: transparent;
  font-size: 16px;
}

.navbar a {
  text-decoration: none;
  color: #d32f2f;
  font-weight: bold;
  padding: 8px 12px;
  border: 2px solid #d32f2f;
  border-radius: 4px;
  transition: background-color 0.3s, color 0.3s;
}

.navbar a:hover {
  background-color: #d32f2f;
  color: white;
}



    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background-color: #d32f2f;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #b71c1c;
    }
  </style>
</head>
<body>
<nav class="navbar">
  <a href="#" onclick="history.back(); return false;">Back</a>
  <a href="deshboard.php">Home</a>
</nav>


  <div class="form-container">
    <h2>Donate Blood Form</h2>
    <form id="donateForm" action="process_donation.php" method="POST">

      <!-- Name -->
      <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter Your Full Name" required>
      </div>

      <!-- Blood Group -->
      <div class="form-group">
        <label for="b_g">Blood Group:</label>
        <select id="b_g" name="b_g" required>
          <option value="O+">O+</option>
          <option value="O-">O-</option>
          <option value="A+">A+</option>
          <option value="A-">A-</option>
          <option value="B+">B+</option>
          <option value="B-">B-</option>
          <option value="AB+">AB+</option>
          <option value="AB-">AB-</option>
        </select>
      </div>

      <!-- Phone -->
      <div class="form-group">
        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" placeholder="Enter Your Number" required>
      </div>

      <!-- Email -->
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter Your Full Email" required>
      </div>

      <!-- Date of Birth -->
      <div class="form-group">
        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>
      </div>
      <div id="dobError" class="error"></div>

      <!-- Last Donation Date (NEW) -->
      <div class="form-group">
        <label for="lastDonation">Last Donation (Approximate):</label>
        <input type="date" id="lastDonation" name="lastDonation">
      </div>
      <div id="donationError" class="error"></div>

      <!-- donation_date -->
       <div class="form-group">
        <label for="donation_date">Donation Date:</label>
        <input type="date" id="donation_date" name="donation_date">
      </div>
      <div id="donationError" class="error"></div>

      <!-- Weight -->
      <div class="form-group">
        <label for="weight">Weight (Kg):</label>
        <input type="number" id="weight" name="weight" placeholder="Enter Your Weight" required>
      </div>
      <div id="weightError" class="error"></div>
      

      <!-- Gender -->
      <div class="form-group">
        <label>Gender:</label>
        <div class="gender-options">
          <input type="radio" name="gender" value="Male" required> Male
          <input type="radio" name="gender" value="Female"> Female
          <input type="radio" name="gender" value="Other"> Other
        </div>
      </div>

      <button type="submit">Submit</button>
    </form>
  </div>

  <script>
    document.getElementById('donateForm').addEventListener('submit', function(e) {
      const dob            = document.getElementById('dob').value;
      const weight         = parseFloat(document.getElementById('weight').value);
      const genderEl       = document.querySelector('input[name="gender"]:checked');
      const lastDonation   = document.getElementById('lastDonation').value;

      const dobError       = document.getElementById('dobError');
      const weightError    = document.getElementById('weightError');
      const donationError  = document.getElementById('donationError');

      dobError.textContent      = '';
      weightError.textContent   = '';
      donationError.textContent = '';

      let valid = true;

      // Age validation
      const birthDate = new Date(dob);
      const today     = new Date();
      let age = today.getFullYear() - birthDate.getFullYear();
      const m = today.getMonth() - birthDate.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
      if (age < 18) {
        dobError.textContent = "You must be at least 18 years old to donate.";
        valid = false;
      }

      // Weight validation
      const gender = genderEl?.value;
      if (gender === "Male" && weight < 50) {
        weightError.textContent = "Minimum weight for males is 50 Kg.";
        valid = false;
      } else if (gender === "Female" && weight < 45) {
        weightError.textContent = "Minimum weight for females is 45 Kg.";
        valid = false;
      }

      // Last donation date validation
      if (lastDonation) {
        const donatedOn = new Date(lastDonation);
        const monthsSince = 
          (today.getFullYear() - donatedOn.getFullYear()) * 12 +
          (today.getMonth() - donatedOn.getMonth());

        if (donatedOn > today) {
          donationError.textContent = "Last donation date cannot be in the future.";
          valid = false;
        } else if (gender === "Male" && monthsSince < 3) {
          donationError.textContent = "Males must wait at least 3 months between donations.";
          valid = false;
        } else if ((gender === "Female" || gender === "Other") && monthsSince < 4) {
          donationError.textContent = "Females/others must wait at least 4 months between donations.";
          valid = false;
        }
      }

      if (!valid) e.preventDefault();
    });
  </script>

</body>
</html>