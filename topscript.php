  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --theme-color: #3f9cb1ff; /* Bootstrap danger red by default */
    }

    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .hero {
      background: url("https://picsum.photos/1600/500?grayscale&blur=2") center/cover no-repeat;
      color: white;
      padding: 6rem 2rem;
      text-align: center;
    }
    .hero h1 { font-size: 3rem; font-weight: bold; }
    .hero p { font-size: 1.2rem; }

    .card img { height: 220px; object-fit: cover; }

    footer {
      background: #f5f5f5;
      padding: 2rem;
      margin-top: 3rem;
    }

    /* Theme-based styling */
    .navbar-brand span,
    .btn-theme,
    .text-theme {
      color: var(--theme-color) !important;
    }
    .btn-theme {
      background: var(--theme-color);
      border-color: var(--theme-color);
      color: #fff;
    }
    .btn-theme:hover {
      background: #000;
      border-color: #000;
      color: #fff;
    }
    .link-theme { color: var(--theme-color); }
    .link-theme:hover { text-decoration: underline; }

    /* 🎨 Change this line to change whole site color */

    .text-theme { color: var(--theme-color) !important; }
    .bg-theme { background-color: var(--theme-color) !important; }
    .btn-theme {
        background: var(--theme-color);
        color: #fff!important;
        border: none;
    }
    .btn-theme:hover {
        background: #000;
        color: #fff;
    }
    .card-theme {
        background: #f9f9f9;
        border: 1px solid var(--theme-color);
    }
    .footer-theme {
        background: var(--theme-color);
        color: #fff;
    }
    </style>