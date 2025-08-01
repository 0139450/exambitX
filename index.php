<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ExambitX - Entry</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron&family=Poppins:wght@300;600&display=swap" rel="stylesheet"/>

  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: linear-gradient(to right, #1e3c72, #2a5298);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      color: white;
    }

    .entry-box {
      background: rgba(0, 0, 0, 0.6);
      padding: 40px 60px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 0 30px rgba(255, 255, 255, 0.1);
    }

    .entry-box h1 {
      font-family: 'Orbitron', sans-serif;
      font-size: 3rem;
      margin-bottom: 20px;
      color: #ffcc00;
    }

    .entry-box p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .btn-glow {
      padding: 12px 30px;
      font-size: 18px;
      border-radius: 10px;
      margin: 10px;
      border: none;
      color: white;
      background: #ff8800;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px #ff8800;
    }

    .btn-glow:hover {
      background: #ffaa33;
      box-shadow: 0 0 30px #ffaa33;
      transform: scale(1.05);
    }

    @media screen and (max-width: 576px) {
      .entry-box {
        padding: 20px;
      }

      .entry-box h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <div class="entry-box">
    <h1>ExambitX</h1>
    <p>Welcome! Your journey to success begins here 🚀</p>
    <a href="student_login.php" class="btn btn-glow">Student Login</a>
    <a href="admin_login.php" class="btn btn-glow">Admin Login</a>
  </div>
</body>
</html>
