<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodTruckWorld</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
         .navbar {
        display: flex;
        align-items: center; 
        justify-content: space-between; 
        height: auto;
        padding: 15px; 
        }

        .navbar-brand img {
            max-height: 70px;
            width: auto;
        }
        
        .navbar-nav .nav-link {
            font-size: 22px;
            font-weight: bold;
        }

        .cart-icon,
        .bell-icon {
            font-size: 2rem;
            color: white;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #AF3647;">
        <div class="container">
            <a class="navbar-brand" href="/"><img src="/logo.png" alt="Logo" class="img-fluid"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbb"
                aria-controls="navbb" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown07" role="button"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Account</a>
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
            <?php $isFoodTruck = session()->get('role') === 'food_truck_owner'; 
            if (!$isFoodTruck) : ?>
                <div class="cart-icon ml-auto">
                    <svg width="30" height="30" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                        <path
                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"></path>
                    </svg>
                </div>
                <div class="bell-icon ml-auto">
                    <svg width="30" height="30" fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                        <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6"></path>
                    </svg>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Shopping Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'cart_modal_view.php'; ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="notificationsModal" tabindex="-1" aria-labelledby="notificationsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationsModalLabel">Notification Center</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php include 'notifications_modal_view.php'; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.cart-icon').addEventListener('click', function() {
            var cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
            cartModal.show();
        });

        document.querySelector('.bell-icon').addEventListener('click', function() {
            var notificationsModal = new bootstrap.Modal(document.getElementById('notificationsModal'));
            notificationsModal.show();
        });
    </script>


<div class="container">