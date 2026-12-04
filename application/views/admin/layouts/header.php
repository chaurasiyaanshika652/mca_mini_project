
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($page_title) ? $page_title : 'Admin Dashboard' ?> | Smart Library</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
            color: #243247;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            background: #142b49;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: .3s;
        }

        .brand {
            height: 75px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            color: white;
            font-size: 19px;
            font-weight: 800;
            border-bottom: 1px solid #ffffff18;
        }

        .brand i { color: #f4b544; margin-right: 12px; }

        .sidebar-label {
            color: #8fa5c1;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 23px 25px 9px;
        }

        .sidebar a {
            color: #b6c5d9;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 20px;
            margin: 3px 12px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar a i { width: 18px; text-align: center; }

        .sidebar a:hover,
        .sidebar a.active {
            color: white;
            background: #245184;
        }

        .sidebar a.active { border-left: 3px solid #f4b544; }

        .main-wrapper {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #edf0f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .content { padding: 30px; }

        .page-title { font-size: 23px; font-weight: 800; }
        .page-subtitle { color: #8995a7; font-size: 13px; }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-icon {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #e9f1fb;
            color: #245184;
            display: grid;
            place-items: center;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #edf0f5;
            height: 100%;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-icon {
            height: 46px;
            width: 46px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .stat-card h3 {
            font-size: 27px;
            font-weight: 800;
            margin: 18px 0 4px;
        }

        .stat-card p {
            color: #8995a7;
            font-size: 12px;
            margin: 0;
        }

        .panel {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .panel-title { font-size: 15px; font-weight: 700; }
        .table { font-size: 12px; }
        .table thead th {
            background: #f7f9fc;
            color: #718096;
            font-size: 11px;
            font-weight: 700;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td { padding: 14px; vertical-align: middle; }

        .status {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-green { background: #e6f7ed; color: #198754; }
        .status-red { background: #fff0f0; color: #dc3545; }
        .status-yellow { background: #fff6df; color: #ad7900; }

        .book-mini {
            width: 35px;
            height: 44px;
            object-fit: cover;
            background: #edf2f8;
            border-radius: 4px;
        }

        .btn-add {
            background: #245184;
            color: white;
            border-radius: 7px;
            font-size: 12px;
            padding: 10px 15px;
        }

        .btn-add:hover { background: #142b49; color: white; }

        @media(max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .content { padding: 18px; }
            .topbar { padding: 0 18px; }
        }
    </style>
</head>
<body>
