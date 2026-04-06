<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', '607 Parkir')</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            luxuryPink: '#ff5fa2',
            softPink: '#ffd6e8',
            roseGold: '#f3b6c8',
            darkInk: '#1f1b24'
          },
          boxShadow: {
            glow: '0 10px 30px rgba(255,95,162,0.35)'
          }
        }
      }
    }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <style>
  /* base font for paragraphs and general text */
  body { font-family: 'Inter', sans-serif; }
  /* headings use a more modern, bold family */
  h1, h2, h3, h4, h5, h6 {
    font-family: 'Poppins', sans-serif;
  }
  /* helper class for brand-style text (gradient, spacing) */
  .font-brand {
    font-family: 'Poppins', sans-serif;
    letter-spacing: .03em;
  }

  .fade-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 0.8s ease-out forwards;
  }

  .delay-1 { animation-delay: .2s; }
  .delay-2 { animation-delay: .4s; }
  .delay-3 { animation-delay: .6s; }

  @keyframes fadeUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .hover-lift {
    transition: transform .3s ease, box-shadow .3s ease;
  }

  .hover-lift:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 20px 40px rgba(255,95,162,.35);
  }
</style>

</head>

<body class="bg-gradient-to-br from-softPink via-white to-roseGold min-h-screen text-darkInk">

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  <footer class="mt-12 py-8 bg-white/70 backdrop-blur">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
      <p class="text-sm text-gray-600">© 2026 Parkeren Area</p>
    </div>
  </footer>

</body>
</html>
