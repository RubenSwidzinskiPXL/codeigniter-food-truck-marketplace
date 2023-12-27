<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodTruckWorld</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            height: 80px;
        } 

        .navbar-brand img {
            max-height: 90px;
            width: auto;
        }
        
        .navbar-nav .nav-link {
            font-size: 22px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #AF3647;">
  <div class="container">
    <a class="navbar-brand" href="/"><img src="/logo.png" alt="Logo" class="img-fluid"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbb" aria-controls="navbb" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbb">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="/">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('foodtrucks'); ?>">FoodTrucks</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown07" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Account</a>
          <div class="dropdown-menu" aria-labelledby="dropdown07">
            <?php if (session()->get('logged_in')) : ?>
                <a class="dropdown-item" href="<?php echo base_url('dashboard'); ?>">Dashboard</a>
                <a class="dropdown-item" href="<?php echo base_url('logout'); ?>">Logout</a>
            <?php else : ?>
                <a class="dropdown-item" href="<?php echo base_url('login'); ?>">Login</a>
                <a class="dropdown-item" href="<?php echo base_url('register'); ?>">Register</a>
            <?php endif; ?>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">