<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Xean Therapist</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Inter', 'Segoe UI', sans-serif;
      min-height: 100vh;
    }

    /* Navbar */
    .navbar {
      background: rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .navbar-brand {
      font-weight: bold;
      font-size: 1.5rem;
      color: white !important;
    }
    .nav-link {
      color: rgba(255, 255, 255, 0.85) !important;
      transition: 0.3s;
    }
    .nav-link:hover {
      color: #fff !important;
      text-shadow: 0 0 6px rgba(255, 255, 255, 0.5);
    }

    /* Hero */
    .hero {
      text-align: center;
      padding: 100px 20px;
      color: white;
      background: linear-gradient(135deg, rgba(102,126,234,0.9), rgba(118,75,162,0.9));
      border-radius: 20px;
      margin: 30px auto;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .hero p {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    /* Section Cards */
    .about-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 30px;
      color: white;
      transition: 0.3s;
    }
    .about-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }
    .about-card h2 {
      font-weight: bold;
      margin-bottom: 20px;
    }
    .about-card p {
      color: rgba(255, 255, 255, 0.9);
    }

    /* Footer */
    footer {
      margin-top: 40px;
      padding: 15px;
      text-align: center;
      color: rgba(255, 255, 255, 0.85);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="/">Xean Therapist</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
        <li class="nav-item active"><a class="nav-link" href="/about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="/info">More Info</a></li>
      </ul>
    </div>
  </nav>

  <!-- Hero -->
  <div class="container">
    <div class="hero">
      <h1>About Xean Therapist</h1>
      <p>Connecting Life, Social Environment, Technology, and Problems</p>
    </div>

    <!-- Concept Section -->
    <div class="about-card">
      <h2><i class="fas fa-network-wired"></i> Our Concept</h2>
      <p><strong>Xean Therapist</strong> is built on the idea that technology is not separate from life—it's a part of our everyday struggles, growth, and community.</p>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="about-card">
          <h2><i class="fas fa-leaf"></i> Life</h2>
          <p>Technology touches everything we do—studying, working, and communicating. We make learning about it natural and connected to real-life experiences.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="about-card">
          <h2><i class="fas fa-users"></i> Social Environment</h2>
          <p>Technology should bring people closer, not apart. We build a supportive community where students and enthusiasts share, collaborate, and grow together.</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <div class="about-card">
          <h2><i class="fas fa-microchip"></i> Technology</h2>
          <p>Instead of being overwhelming, technology becomes a tool for empowerment. We break down complex ideas into simple lessons and real projects.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="about-card">
          <h2><i class="fas fa-tools"></i> Problems</h2>
          <p>Errors and struggles are not failures—they are opportunities. We transform mistakes into lessons, proving every problem has a solution with patience and support.</p>
        </div>
      </div>
    </div>

    <!-- Closing -->
    <div class="about-card">
      <h2><i class="fas fa-lightbulb"></i> In Short</h2>
      <p><strong>Xean Therapist</strong> connects life, people, and technology by transforming struggles into shared learning experiences. It's not just about tutorials—it's about resilience, confidence, and community in a digital world.</p>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <small>&copy; 2025 Xean Therapist. All Rights Reserved.</small>
  </footer>

</body>
</html>
