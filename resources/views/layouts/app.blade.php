<!doctype html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Finva - AI-Powered Financial Tracking')</title>
    <meta name="description" content="AI-Powered Financial Tracking for Your Business with live expense dashboard connected to Google Sheets." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
      @layer base {
        body {
          font-family: 'Plus Jakarta Sans', 'Poppins', 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
          color: #111827;
          background-color: #FFFFFF;
        }
      }
    </style>
  </head>
  <body class="bg-white text-gray-900 antialiased font-sans">
    @yield('content')

    <script src="https://unpkg.com/lucide@0.546.0/dist/umd/lucide.min.js"></script>
    <script>
      if (window.lucide) {
        window.lucide.createIcons();
      }
    </script>
    @stack('scripts')
  </body>
</html>