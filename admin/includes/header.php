<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialManager Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-sidebar {
            background-color: #1e293b;
            min-height: 100vh;
            width: 280px;
        }
        .admin-sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            font-weight: 500;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active-link {
            color: #ffffff;
            background-color: #334155;
            border-radius: 6px;
        }
        .admin-sidebar .nav-link i {
            width: 25px;
            opacity: 0.8;
        }
        .admin-sidebar .nav-link:hover i, .admin-sidebar .nav-link.active-link i {
            opacity: 1;
            color: #38bdf8;
        }
        main {
            background-color: #f8fafc;
            padding: 2rem;
        }
    </style>
</head>
<body>
<?php include_once '../includes/functions.php'; ?>
