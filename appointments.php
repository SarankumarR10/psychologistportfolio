<!-- appointment.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Appointment</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: white;
      color: #333;
    }
    .form-container {
      background: #f9fafb;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 450px;
      text-align: center;
    }
    h3 {
      color: #334e68;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    input, button {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    button {
      background-color: #2f855a;
      color: white;
      border: none;
      cursor: pointer;
    }
    button:hover {
      background-color: #276749;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h3>📅 Book an Appointment</h3>
<form method="POST" action="save_appointment.php">
  <input type="text" name="name" placeholder="Your Name" required>
  <input type="tel" name="contact" placeholder="Contact Number" pattern="[0-9]{10}" required>
  <input type="email" name="email" placeholder="Gmail Address" 
         pattern="[a-zA-Z0-9._%+-]+@gmail\.com" 
         title="Please enter a valid Gmail address" required>

  <input type="datetime-local" name="datetime" required>
  <button type="submit">Book</button>
</form>

  </div>
</body>
</html>
