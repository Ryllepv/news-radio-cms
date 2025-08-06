<?php
// This file includes the HTML header section for the application.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Management Application</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/k5-news-radio.css">
    <style>
        .admin-header {
            background: var(--dark-bg, #212529);
            color: #fff;
            padding: 1.5rem 0 1rem 0;
            margin-bottom: 0;
        }
        .admin-header .navbar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .admin-header .brand-name {
            font-family: var(--font-heading, 'Roboto Slab', serif);
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--primary-red, #dc3545);
        }
        .admin-header .brand-tagline {
            font-size: 1rem;
            color: var(--text-light, #6c757d);
        }
        .admin-header .navbar {
            background: transparent !important;
            padding: 0;
        }
        .admin-header .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-right: 1.5rem;
            transition: color 0.2s;
        }
        .admin-header .nav-link.active, .admin-header .nav-link:hover {
            color: var(--primary-red, #dc3545) !important;
        }
        .admin-header .logout-link {
            color: var(--primary-red, #dc3545) !important;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="../assets/K5 LOGO OLONGAPO.png" alt="K5 News Radio" height="48">
                    <div>
                        <span class="brand-name">K5 NEWS RADIO</span><br>
                        <span class="brand-tagline">Admin Dashboard</span>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="adminNavbar">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php?tab=dashboard">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?tab=members">Station Members</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?tab=events">Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?tab=holidays">Holidays</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?tab=media">Featured Media</a></li>
                        <li class="nav-item"><a class="nav-link logout-link" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>