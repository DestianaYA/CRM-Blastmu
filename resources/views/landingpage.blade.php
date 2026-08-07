<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>BLASTMU - WhatsApp Gateway & Broadcast System</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Blast messages on WhatsApp in real-time or scheduled with BlastMU gateway.">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="BlastMU">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS Libraries -->
  <link href="{{ asset('assets/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <script src="https://kit.fontawesome.com/146baf5ed7.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/themefisher-font/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/animate/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/css/style.css') }}">

  <!-- Premium Custom Styling -->
  <style>
    :root {
      --bg-light: #f4f8ff;
      --bg-card: #ffffff;
      --primary-glow: rgba(30, 64, 175, 0.12);
      --accent-blue: #2563eb;
      --accent-blue-dark: #1e40af;
      --accent-blue-light: #3b82f6;
      --text-muted: #4b5563;
      --text-dark: #1e293b;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
      overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      letter-spacing: -0.02em;
    }

    /* Clean White Navbar */
    .navigation {
      background: #ffffff !important;
      border-bottom: 2px solid rgba(37, 99, 235, 0.15);
      box-shadow: 0 2px 12px rgba(37, 99, 235, 0.08);
      padding: 12px 0;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-family: 'Outfit', sans-serif;
      font-size: 24px;
      font-weight: 800;
      color: var(--accent-blue) !important;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .navbar-brand img {
      height: 40px;
      width: auto;
      filter: drop-shadow(0 0 6px rgba(37, 99, 235, 0.3));
    }

    /* Premium Blue Button */
    .btn-login {
      background: linear-gradient(135deg, var(--accent-blue) 0%, var(--accent-blue-dark) 100%);
      color: #fff !important;
      font-weight: 600;
      letter-spacing: 0.5px;
      padding: 10px 28px;
      border-radius: 50px;
      border: none;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.55);
      color: #fff;
    }

    /* Hero Area with Blue Gradient */
    .hero-area-premium {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding-top: 100px;
      background: linear-gradient(160deg, #eff6ff 0%, #dbeafe 50%, #bfdbfe 100%);
      overflow: hidden;
    }

    /* Floating blobs for depth */
    .glow-blob {
      position: absolute;
      width: 400px;
      height: 400px;
      border-radius: 50%;
      background: rgba(37, 99, 235, 0.08);
      filter: blur(100px);
      z-index: 0;
      pointer-events: none;
    }

    .glow-blob-1 { top: 10%; left: -10%; background: rgba(37, 99, 235, 0.1); }
    .glow-blob-2 { bottom: 10%; right: -5%; background: rgba(59, 130, 246, 0.08); }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero-badge {
      background: rgba(37, 99, 235, 0.1);
      border: 1px solid rgba(37, 99, 235, 0.3);
      padding: 6px 16px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 600;
      color: var(--accent-blue);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 25px;
      box-shadow: 0 4px 16px rgba(37, 99, 235, 0.12);
    }

    .hero-title {
      font-size: 64px;
      line-height: 1.15;
      font-weight: 800;
      background: linear-gradient(135deg, var(--accent-blue-dark) 0%, var(--accent-blue) 60%, var(--accent-blue-light) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 25px;
    }

    .hero-desc {
      font-size: 18px;
      color: #374151;
      line-height: 1.7;
      max-width: 700px;
      margin: 0 auto 35px;
    }

    /* Premium Features Cards */
    .features-section {
      padding: 100px 0;
      position: relative;
      z-index: 2;
    }

    .feature-card {
      background: #ffffff;
      border: 1px solid rgba(37, 99, 235, 0.12);
      border-radius: 20px;
      padding: 40px 30px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      box-shadow: 0 4px 20px rgba(37, 99, 235, 0.07);
    }

    .feature-card:hover {
      transform: translateY(-8px);
      border-color: rgba(37, 99, 235, 0.4);
      box-shadow: 0 16px 40px rgba(37, 99, 235, 0.18);
    }

    .feature-icon-wrapper {
      width: 60px;
      height: 60px;
      border-radius: 16px;
      background: rgba(37, 99, 235, 0.1);
      border: 1px solid rgba(37, 99, 235, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--accent-blue);
      margin-bottom: 25px;
      transition: all 0.3s ease;
    }

    .feature-card:hover .feature-icon-wrapper {
      background: var(--accent-blue);
      color: #fff;
      transform: scale(1.1);
      box-shadow: 0 0 20px rgba(37, 99, 235, 0.35);
    }

    .feature-title {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .feature-desc {
      color: var(--text-muted);
      font-size: 15px;
      line-height: 1.6;
      margin: 0;
    }

    /* Footer styling */
    .premium-footer {
      background: #1e40af;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 40px 0;
      text-align: center;
      color: rgba(255, 255, 255, 0.8);
      font-size: 14px;
    }

    .premium-footer a {
      color: #bfdbfe;
      transition: color 0.3s ease;
    }

    .premium-footer a:hover {
      color: #fff;
    }

    /* Mobile navigation custom colors */
    @media (max-width: 991px) {
      .navbar-collapse {
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        margin-top: 15px;
        border: 1px solid rgba(37, 99, 235, 0.15);
        box-shadow: 0 4px 16px rgba(37, 99, 235, 0.12);
      }
      .btn-login {
        margin-top: 15px;
        width: 100%;
        justify-content: center;
      }
    }

    /* Features section background */
    .features-section {
      background: #f8faff;
    }

    /* Section heading */
    .section-heading h2 {
      color: var(--text-dark);
    }

    .section-heading p {
      color: var(--text-muted);
    }
  </style>
</head>
<body id="body">

<!-- Glassmorphism Navigation -->
<header class="navigation fixed-top">
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light p-0">
      <!-- logo -->
      <a class="navbar-brand" href="{{ url('/') }}">
        <img src="{{ asset('assets/img/Logo-mono.png') }}" alt="BlastMU Logo">
        <span>BlastMU</span>
      </a>
      
      <!-- Toggle button -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
        aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Nav Links & CTA -->
      <div class="collapse navbar-collapse" id="navigation">
        @if(session('error'))
          <div class="alert alert-danger mb-0 mr-3 py-2 px-3 align-self-center" style="font-size: 14px;">
            {{ session('error') }}
          </div>
        @endif
        <ul class="navbar-nav ml-auto align-items-center">
          <li class="nav-item">
            <a href="{{ '/login' }}" class="btn-login rounded-pill">
              <i class="fas fa-sign-in-alt"></i> Login
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<!-- Hero Section with Glowing Gradients -->
<section class="hero-area-premium text-center">
  <div class="glow-blob glow-blob-1"></div>
  <div class="glow-blob glow-blob-2"></div>
  
  <div class="container hero-content">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="hero-badge">
          <i class="fab fa-whatsapp"></i> WhatsApp Gateway & Broadcast System
        </div>
        <h1 class="hero-title">Kirim Pesan WhatsApp Massal Secara Real-time</h1>
        <p class="hero-desc">
          BlastMU memudahkan Anda mengelola pengiriman pesan WhatsApp secara realtime maupun terjadwal dengan antarmuka profesional, andal, dan harga yang terjangkau.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a href="{{ '/login' }}" class="btn-login rounded-pill btn-lg px-5 py-3">
            Mulai Sekarang <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Premium Features Grid -->
<section class="features-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="h1 mb-3" style="color: var(--text-dark);">Fitur Unggulan BlastMU</h2>
      <p class="lead" style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">
        Semua alat yang Anda butuhkan untuk memaksimalkan performa broadcast bisnis Anda.
      </p>
    </div>
    
    <div class="row mt-5 justify-content-center">
      <!-- Feature 1 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <i class="fas fa-bolt"></i>
          </div>
          <h3 class="feature-title">Real-time Delivery</h3>
          <p class="feature-desc">Pesan Anda dikirimkan seketika dalam hitungan detik. Gateway cepat meminimalisir delay.</p>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <i class="fas fa-calendar-alt"></i>
          </div>
          <h3 class="feature-title">Broadcast Terjadwal</h3>
          <p class="feature-desc">Atur waktu kirim pesan blast secara otomatis agar sampai tepat pada momen terbaik bisnis Anda.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer Section -->
<footer class="premium-footer">
  <div class="container">
    <p class="mb-0">&copy; {{ date('Y') }} <strong>BlastMU</strong>. All rights reserved. Designed for performance.</p>
  </div>
</footer>

<!-- Essential Scripts -->
<script src="{{ asset('assets/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
