<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>More Info - Xean Therapist</title>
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
      padding: 80px 20px 60px;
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

    /* Cards */
    .info-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      padding: 30px;
      margin-bottom: 30px;
      color: white;
      transition: 0.3s;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
    }
    .info-card h3 {
      font-weight: bold;
      margin-bottom: 20px;
      color: white;
    }
    .info-card p, .info-card li {
      color: rgba(255, 255, 255, 0.9);
      line-height: 1.6;
    }

    /* Form Styles */
    .form-card {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      padding: 40px;
      margin-bottom: 30px;
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .form-control {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      border-radius: 10px;
    }
    .form-control:focus {
      background: rgba(255, 255, 255, 0.15);
      border-color: rgba(255, 255, 255, 0.5);
      color: white;
      box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }
    
    /* Make select dropdown and textarea text black */
    select.form-control {
      color: black !important;
    }
    select.form-control option {
      color: black !important;
      background: white !important;
    }
    textarea.form-control {
      color: black !important;
    }
    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }
    label {
      color: white;
      font-weight: 500;
      margin-bottom: 8px;
    }
    .btn-primary {
      background: linear-gradient(45deg, #667eea, #764ba2);
      border: none;
      border-radius: 10px;
      padding: 12px 30px;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    /* Alert Styles */
    .alert {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: white;
      border-radius: 10px;
    }
    .alert-success {
      background: rgba(40, 167, 69, 0.2);
      border-color: rgba(40, 167, 69, 0.3);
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
        <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
        <li class="nav-item active"><a class="nav-link" href="/moreinfo">More Info</a></li>
      </ul>
    </div>
  </nav>

  <!-- Hero -->
  <div class="container">
    <div class="hero">
      <h1><i class="fas fa-info-circle"></i> More Information</h1>
      <p>Additional resources, tools, and ways to connect with Xean Therapist</p>
    </div>

    <div class="row">
      <!-- Resources Section -->
      <div class="col-md-6">
        <div class="info-card">
          <h3><i class="fas fa-book"></i> Learning Resources</h3>
          <ul>
            <li>Free Programming Tutorials</li>
            <li>Technology Career Guides</li>
            <li>Problem-Solving Techniques</li>
            <li>Community Discussion Forums</li>
            <li>Project Templates & Examples</li>
          </ul>
        </div>
      </div>

      <!-- Tools Section -->
      <div class="col-md-6">
        <div class="info-card">
          <h3><i class="fas fa-tools"></i> Recommended Tools</h3>
          <ul>
            <li>Visual Studio Code</li>
            <li>Git & GitHub</li>
            <li>Bootstrap Framework</li>
            <li>Laravel PHP Framework</li>
            <li>Chrome Developer Tools</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="form-card">
      <h3><i class="fas fa-envelope"></i> Get More Information</h3>
      <p>Have questions or need specific guidance? Send us a message and we'll get back to you!</p>
      
      <form action="/moreinfo" method="POST" id="infoForm">
        @csrf
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">Your Name</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="email">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
          </div>
        </div>
        
        <div class="form-group">
          <label for="topic">What information are you looking for?</label>
          <select class="form-control" id="topic" name="topic" required>
            <option value="">Select a topic</option>
            <option value="programming">Programming Help</option>
            <option value="career">Career Guidance</option>
            <option value="tools">Tool Recommendations</option>
            <option value="projects">Project Ideas</option>
            <option value="community">Community & Networking</option>
            <option value="other">Other</option>
          </select>
        </div>
        
        <div class="form-group">
          <label for="message">Your Message</label>
          <textarea class="form-control" id="message" name="message" rows="4" placeholder="Tell us more about what you need help with..." required></textarea>
        </div>
        
        <div class="form-group">
          <label for="experience">Your Experience Level</label>
          <select class="form-control" id="experience" name="experience">
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="advanced">Advanced</option>
            <option value="professional">Professional</option>
          </select>
        </div>
        
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="fas fa-paper-plane"></i> Send Request
        </button>
      </form>
    </div>

    <!-- FAQ Section -->
    <div class="info-card">
      <h3><i class="fas fa-question-circle"></i> Frequently Asked Questions</h3>
      <div class="row">
        <div class="col-md-6">
          <h5>How do I get started with programming?</h5>
          <p>Start with basic HTML/CSS, then move to JavaScript. We provide step-by-step tutorials for beginners.</p>
          
          <h5>Is this platform free?</h5>
          <p>Yes! All our basic resources and community access are completely free.</p>
        </div>
        <div class="col-md-6">
          <h5>How can I join the community?</h5>
          <p>Fill out the form above and select "Community & Networking" - we'll send you an invite link.</p>
          
          <h5>Do you offer mentorship?</h5>
          <p>We connect students with experienced developers through our community program.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <small>&copy; 2025 Xean Therapist. All Rights Reserved.</small>
  </footer>

  @if(session('success'))
  <script>
    // Show success message from server
    document.addEventListener('DOMContentLoaded', function() {
      const alert = document.createElement('div');
      alert.className = 'alert alert-success mt-3';
      alert.innerHTML = '<i class="fas fa-check-circle"></i> {{ session("success") }}';
      
      const form = document.getElementById('infoForm');
      form.parentNode.insertBefore(alert, form.nextSibling);
      
      // Remove alert after 5 seconds
      setTimeout(() => {
        alert.remove();
      }, 5000);
    });
  </script>
  @endif

</body>
</html>
