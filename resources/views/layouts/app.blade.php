<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="جمع الدورات التعليمية من يوتيوب باستخدام الذكاء الاصطناعي">

    <title>@yield('title', 'جمع الدورات التعليمية من يوتيوب')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #c0392b;
            --primary-dark: #a93226;
            --primary-light: rgba(192, 57, 43, 0.08);
            --header-bg: #2c3e50;
            --header-dark: #1a252f;
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --bg-body: #f0f2f5;
            --bg-card: #ffffff;
            --border-color: #e8eaed;
        }

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: var(--bg-body);
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* Header */
        .site-header {
            background: linear-gradient(135deg, var(--header-bg), var(--header-dark));
            padding: 40px 0;
            text-align: center;
        }

        .site-header h1 {
            color: #fff;
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .site-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            margin: 0;
        }

        /* Form Card */
        .form-card {
            background: var(--bg-card);
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            padding: 30px;
            margin-top: -30px;
            position: relative;
            z-index: 2;
        }

        .form-card textarea {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 0.95rem;
            resize: vertical;
            color: var(--text-dark);
            direction: rtl;
        }

        .form-card textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.1);
        }

        .form-card label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .btn-fetch {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 40px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s ease;
            width: 100%;
        }

        .btn-fetch:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
        }

        .btn-stop {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px 40px;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-stop:hover {
            border-color: var(--text-muted);
            background: #f8f9fa;
        }

        /* Section Title */
        .section-heading {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--text-dark);
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Category Filter Tabs */
        .category-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        .filter-tab {
            padding: 6px 18px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-dark);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .filter-tab:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .filter-tab.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        /* Playlist Cards */
        .playlist-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.25s ease;
            height: 100%;
        }

        .playlist-card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        .card-thumbnail {
            position: relative;
            aspect-ratio: 16 / 9;
            background: #e8eaed;
            overflow: hidden;
        }

        .card-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-thumbnail .placeholder-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            color: #bdc3c7;
        }

        .card-body-custom {
            padding: 16px;
        }

        .card-title-text {
            font-weight: 700;
            font-size: 0.9rem;
            line-height: 1.6;
            color: var(--text-dark);
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.8em;
        }

        .card-channel {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 12px;
        }

        .card-footer-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 10px;
            border-top: 1px solid var(--border-color);
        }

        .card-views {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .card-category-badge {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 4px;
            padding: 2px 10px;
            background: var(--primary-light);
        }

        /* Pagination */
        .pagination {
            gap: 8px;
            flex-wrap: wrap;
        }
        .pagination .page-item:not(.active) .page-link {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 !important;
            font-weight: 700;
            font-size: 0.95rem;
            min-width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(192, 57, 43, 0.3);
            z-index: 1;
        }
        .pagination .page-item.disabled .page-link {
            background: rgba(255,255,255,0.6);
            color: #bdc3c7;
            border-color: var(--border-color);
            box-shadow: none;
        }
        .pagination .page-link:hover:not(.disabled) {
            background: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* Alert */
        .alert-processing {
            background: #fff;
            border: 1px solid var(--primary);
            border-radius: 8px;
            color: var(--primary);
        }

        .empty-state-box {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border-color);
            padding: 60px 20px;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state-box i {
            font-size: 3rem;
            margin-bottom: 12px;
            display: block;
            opacity: 0.4;
        }

        .processing-animation {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid var(--primary);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            vertical-align: middle;
        }

        @@keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    @stack('styles')
</head>
<body>
    @yield('content')

    <footer class="py-4 mt-4 border-top text-center">
        <small class="text-muted">جمع الدورات التعليمية من يوتيوب &mdash; مدعوم بالذكاء الاصطناعي</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
