<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediTrack Pro | Advanced Healthcare Analytics Platform</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-blue: #2563eb;
      --primary-dark: #1e40af;
      --primary-light: #dbeafe;
      --secondary-teal: #0d9488;
      --accent-purple: #7c3aed;
      --text-dark: #1e293b;
      --text-light: #64748b;
      --white: #ffffff;
      --bg-light: #f8fafc;
      --border-light: #e2e8f0;
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
      color: var(--text-dark);
      min-height: 100vh;
      overflow-x: hidden;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Header Styles */
    header {
      padding: 40px 0 20px;
      text-align: center;
      animation: fadeIn 1s ease;
    }

    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      margin-bottom: 15px;
    }

    .logo-icon {
      font-size: 2.8rem;
      color: var(--primary-blue);
    }

    .logo-text h1 {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--text-dark);
      text-align: left;
    }

    .logo-text p {
      font-size: 1rem;
      color: var(--text-light);
      text-align: left;
      margin-top: 5px;
    }

    header p {
      font-size: 1.2rem;
      color: var(--text-light);
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }

    /* Login Section */
    .login-section {
      margin: 60px 0;
    }

    .login-cards {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }

    .login-card {
      background: var(--white);
      border-radius: 16px;
      padding: 40px 30px;
      width: 320px;
      text-align: center;
      box-shadow: var(--shadow-lg);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 1px solid var(--border-light);
    }

    .login-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .card-icon {
      font-size: 3.5rem;
      margin-bottom: 20px;
      display: block;
    }

    .patient-card .card-icon {
      color: var(--primary-blue);
    }

    .doctor-card .card-icon {
      color: var(--secondary-teal);
    }

    .login-card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .login-card p {
      color: var(--text-light);
      margin-bottom: 25px;
      line-height: 1.5;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 14px 28px;
      font-size: 1rem;
      font-weight: 500;
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      width: 100%;
    }

    .btn-patient {
      background: var(--primary-blue);
      color: var(--white);
    }

    .btn-patient:hover {
      background: var(--primary-dark);
    }

    .btn-doctor {
      background: var(--secondary-teal);
      color: var(--white);
    }

    .btn-doctor:hover {
      background: #0f766e;
    }

    /* Features Section */
    .features-section {
      margin: 80px 0 60px;
    }

    .section-title {
      text-align: center;
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 50px;
      color: var(--text-dark);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .feature-card {
      background: var(--white);
      border-radius: 12px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--shadow);
      transition: transform 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-5px);
    }

    .feature-icon {
      font-size: 2.5rem;
      color: var(--primary-blue);
      margin-bottom: 20px;
    }

    .feature-card h4 {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .feature-card p {
      color: var(--text-light);
      line-height: 1.6;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 30px 0;
      margin-top: 60px;
      color: var(--text-light);
      border-top: 1px solid var(--border-light);
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .logo {
        flex-direction: column;
        text-align: center;
      }
      
      .logo-text h1, .logo-text p {
        text-align: center;
      }
      
      .login-cards {
        flex-direction: column;
        align-items: center;
      }
      
      .login-card {
        width: 100%;
        max-width: 400px;
      }
      
      .features-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="logo">
        <div class="logo-icon">
          <i class="fas fa-heartbeat"></i>
        </div>
        <div class="logo-text">
          <h1>MediTrack Pro</h1>
          <p>Advanced Healthcare Analytics Platform</p>
        </div>
      </div>
      <p>Intelligent health monitoring and data analytics for improved patient outcomes</p>
    </header>

    <section class="login-section">
      <div class="login-cards">
        <div class="login-card patient-card" style="animation: fadeInUp 0.8s ease;">
          <i class="fas fa-user-injured card-icon"></i>
          <h3>Patient Portal</h3>
          <p>Access your health records, submit readings, and track your wellness journey</p>
          <a href="patient/login.php" class="btn btn-patient">
            <i class="fas fa-sign-in-alt"></i>
            Patient Login
          </a>
        </div>

        <div class="login-card doctor-card" style="animation: fadeInUp 1s ease;">
          <i class="fas fa-user-md card-icon"></i>
          <h3>Medical Professional</h3>
          <p>Review patient data, monitor health trends, and provide remote care</p>
          <a href="doctor/login.php" class="btn btn-doctor">
            <i class="fas fa-sign-in-alt"></i>
            Doctor Login
          </a>
        </div>
      </div>
    </section>

    <section class="features-section">
      <h2 class="section-title">Our Platform Features</h2>
      <div class="features-grid">
        <div class="feature-card" style="animation: fadeInUp 1.2s ease;">
          <i class="fas fa-chart-line feature-icon"></i>
          <h4>Real-time Analytics</h4>
          <p>Advanced data visualization and trend analysis for proactive health management</p>
        </div>

        <div class="feature-card" style="animation: fadeInUp 1.4s ease;">
          <i class="fas fa-robot feature-icon"></i>
          <h4>AI-Powered Insights</h4>
          <p>Intelligent algorithms provide personalized health recommendations and alerts</p>
        </div>

        <div class="feature-card" style="animation: fadeInUp 1.6s ease;">
          <i class="fas fa-shield-alt feature-icon"></i>
          <h4>Secure & Compliant</h4>
          <p>HIPAA-compliant platform ensuring the highest standards of data security</p>
        </div>

        <div class="feature-card" style="animation: fadeInUp 1.8s ease;">
          <i class="fas fa-mobile-alt feature-icon"></i>
          <h4>IoT Integration</h4>
          <p>Seamless connectivity with medical devices and wearables for continuous monitoring</p>
        </div>
      </div>
    </section>

    <footer>
      <p>&copy; 2025 MediTrack Pro Healthcare Analytics. All rights reserved.</p>
      <p>HIPAA Compliant • ISO 27001 Certified</p>
    </footer>
  </div>

  <script>
    // Add scroll animations
    document.addEventListener('DOMContentLoaded', function() {
      const featureCards = document.querySelectorAll('.feature-card');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      featureCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
      });
    });
  </script>
</body>
</html>