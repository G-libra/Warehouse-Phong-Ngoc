<?php
/** @var array|null $currentUser */
/** @var string $csrfToken */
/** @var string $content */
$pageTitle = $pageTitle ?? 'Bán hàng';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> · Công Ty TNHH Phong Ngọc</title>
<meta name="csrf-token" content="<?= e($csrfToken) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { sans: ['Inter','sans-serif'], display: ['Manrope','sans-serif'] },
        colors: {
          brand: { DEFAULT: '#1F4B43', dark: '#163832', light: '#2C6358' },
          accent: { DEFAULT: '#C2571B', hover: '#A8480F', light: '#F3E2D3' },
          ink: '#171A21', muted: '#5B6169',
          surface: '#FFFFFF', bg: '#F5F6F8', line: '#E1E4E8',
          ok: '#2F7D5B', warn: '#B8860B', bad: '#C23B22',
        },
      },
    },
  };
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/[email protected]/dist/css/select2.min.css">
<link rel="stylesheet" href="/assets/css/style.css">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/[email protected]/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/[email protected]/dist/sweetalert2.all.min.js"></script>

<script>
  window.APP = {
    csrfToken: <?= json_encode($csrfToken) ?>,
    user: <?= json_encode($currentUser) ?>,
    moneySymbol: '₫',
  };
</script>
</head>
<body class="bg-bg text-ink font-sans antialiased h-screen overflow-hidden">

<div class="h-12 bg-brand flex items-center justify-between px-4 shrink-0">
  <a href="/" class="flex items-center gap-2 text-white/90 hover:text-white text-[13px] font-medium">
    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none"><path d="M12 4l-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    Về trang chủ
  </a>
  <div class="text-white text-[13px] font-display font-bold">Bán hàng (POS)</div>
  <div class="text-white/80 text-[12px]"><?= e($currentUser['full_name'] ?? '') ?></div>
</div>

<div class="h-[calc(100vh-3rem)] overflow-hidden">
  <?= $content ?>
</div>

<script type="module">
  import('/assets/js/pos.js')
    .then(() => {
      console.log(
        '[POS] pos.js loaded:',
        typeof window.posApp
      );

      const alpine =
        document.createElement('script');

      alpine.src =
        'https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js';

      alpine.onload = () => {
        console.log(
          '[POS] Alpine loaded'
        );
      };

      alpine.onerror = () => {
        console.error(
          '[POS] Cannot load Alpine.js'
        );
      };

      document.head.appendChild(
        alpine
      );
    })
    .catch((error) => {
      console.error(
        '[POS] Cannot load pos.js:',
        error
      );
    });
</script>
</body>
</html>
