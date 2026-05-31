<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PINArt</title>
      <!-- Favicon olarak basit bir SVG ikon ekleyelim -->

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,
    <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'>
        <rect width='100' height='100' rx='25' fill='%23fa314a'/>
        <path d='M30 30h25a15 15 0 0 1 0 30H30m0-30v40m22-10l13 20M52 60L42 35' 
              stroke='white' 
              stroke-width='10' 
              stroke-linecap='round' 
              stroke-linejoin='round' 
              fill='none'/>
    </svg>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Sayfanın en alta kadar esnemesini ve footer hizasını garantileyen kurallar */
        html {
            position: relative;
            min-height: 100%;
        }
        body { 
            background-color: #f8f9fa; 
            margin-bottom: 100px; /* Footer yüksekliği kadar taban boşluğu */
        }
        
        /* Kartların Tatlı Hover Efekti */
        .art-card {
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s ease;
        }
        .art-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
  <div class="container">
  <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="index.php" style="line-height: 1; padding-top: 0; padding-bottom: 0;">
  
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" style="width: 28px; height: 28px; display: block;">
      <rect width="100" height="100" rx="25" fill="#fa314a"/>
      <path d="M30 30h25a15 15 0 0 1 0 30H30m0-30v40m22-10l13 20M52 60L42 35" 
            stroke="white" 
            stroke-width="10" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            fill="none"/>
  </svg>
  
  <span style="display: inline-block; transform: translateY(1px); font-weight: 700; letter-spacing: 0.5px;">
    PIN<span style="color: #fa314a;">Art</span>
  </span>
</a>  
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Explore</a>
        </li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item">
              <a class="nav-link" href="profile.php?tab=my-gallery">My Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="profile.php?tab=liked-arts">Liked Arts</a>
            </li>
        <?php endif; ?>
      </ul>
      
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if (isset($_SESSION['user_id'])): ?>
            
            <li class="nav-item">
                <a class="btn btn-sm btn-outline-light me-3" href="upload.php">+ Share Art</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-sm btn-danger" href="logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="login.php">Login</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-sm btn-light ms-2" href="register.php">Register</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container">