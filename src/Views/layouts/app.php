
<?php
/** @var array|null $currentUser */
/** @var string $csrfToken */
/** @var array $flash */
/** @var string $content */
$pageTitle = $pageTitle ?? 'Công Ty TNHH Phong Ngọc';
$activeMenu = $activeMenu ?? '';
$isGuest =
    empty($currentUser)
    || !is_array($currentUser);
$role =
    $isGuest
        ? 'guest'
        : ($currentUser['role'] ?? 'viewer');
$roleLabel = [
    'admin' => 'Quản trị viên',
    'manager' => 'Quản lý kho',
    'cashier' => 'Nhân viên bán hàng',
    'customer' => 'Khách hàng',
    'viewer' => 'Chỉ xem',
    'guest' => 'Khách',
][$role] ?? $role;

$canDashboard = in_array(
    $role,
    ['admin', 'manager', 'cashier'],
    true
);
$canCustomerHome = in_array(
    $role,
    ['customer', 'guest'],
    true
);
$canPos = in_array(
    $role,
    ['admin', 'manager', 'cashier'],
    true
);
$canProducts = in_array(
    $role,
    [
        'admin',
        'manager',
        'cashier',
        'customer',
        'viewer',
        'guest',
    ],
    true
);
$canInventory = in_array(
    $role,
    ['admin', 'manager'],
    true
);
$canOrders = in_array(
    $role,
    ['admin', 'manager', 'cashier', 'customer'],
    true
);
$canCart = in_array(
    $role,
    ['customer', 'guest'],
    true
);
$canCatalog = in_array(
    $role,
    ['admin', 'manager'],
    true
);
$canCustomers = in_array(
    $role,
    ['admin', 'manager', 'cashier'],
    true
);
$canAbout = in_array(
    $role,
    ['customer', 'guest'],
    true
);
$canContact = in_array(
    $role,
    ['customer', 'guest'],
    true
);
$canSystem =
    $role === 'admin';

$canSalesGroup =
    $canPos
    || $canOrders
    || $canCustomers;

$canWarehouseGroup =
    $canInventory
    || $canCatalog;

$canReports = in_array(
    $role,
    ['admin', 'manager'],
    true
);

function nav_active(
    string $key,
    string $active
): string {
    return $key === $active
        ? 'bg-white/10 text-white border-l-2 border-accent'
        : 'text-white/70 hover:bg-white/5 hover:text-white border-l-2 border-transparent';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
  <?= e($pageTitle) ?> · Công Ty TNHH Phong Ngọc
</title>

<meta
  name="csrf-token"
  content="<?= e($csrfToken) ?>"
>

<link
  rel="preconnect"
  href="https://fonts.googleapis.com"
>

<link
  href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
  rel="stylesheet"
>

<script src="https://cdn.tailwindcss.com"></script>

<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          sans: ['Inter', 'sans-serif'],
          display: ['Manrope', 'sans-serif']
        },
        colors: {
          brand: {
            DEFAULT: '#1F4B43',
            dark: '#163832',
            light: '#2C6358'
          },
          accent: {
            DEFAULT: '#C2571B',
            hover: '#A8480F',
            light: '#F3E2D3'
          },
          ink: '#171A21',
          muted: '#5B6169',
          surface: '#FFFFFF',
          bg: '#F5F6F8',
          line: '#E1E4E8',
          ok: '#2F7D5B',
          warn: '#B8860B',
          bad: '#C23B22',
        },
      },
    },
  };
</script>

<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/datatables.net-dt@2.3.5/css/dataTables.dataTables.min.css"
>

<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
>

<link
  rel="stylesheet"
  href="/assets/css/style.css"
>

<script
  defer
  src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/datatables.net@2.3.5/js/dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<script>
  window.APP = {
    csrfToken:
      <?= json_encode($csrfToken) ?>,

    user:
      <?= json_encode($currentUser) ?>,

    moneySymbol:
      '₫',
  };
</script>
</head>

<body
  class="bg-bg text-ink font-sans antialiased"
  x-data="{
    sidebarOpen: false,
    inventoryFlyoutOpen: false,
    inventoryFlyoutTop: 0,
    inventoryFlyoutLeft: 0
  }"
  @click.window="if (!$event.target.closest('[data-inventory-flyout-trigger], [data-inventory-flyout-panel]')) inventoryFlyoutOpen = false"
>
<div class="flex h-screen overflow-hidden">

  <!-- ===================== SIDEBAR ===================== -->

  <aside
    class="fixed inset-y-0 left-0 z-40 w-72 bg-brand transform transition-transform duration-200 md:translate-x-0 md:static md:flex md:flex-col"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
  >

    <?php
      $shopLogo =
        \App\Models\Setting::get(
          'shop_logo',
          ''
        );

      $shopName =
        \App\Models\Setting::get(
          'shop_name',
          'Kho Phong Ngọc'
        );
    ?>

    <!-- Logo -->

    <a
      href="/"
      id="sidebarLogo"
      class="h-16 flex items-center gap-2 px-5 border-b border-white/10 hover:bg-white/5 transition-colors"
    >
      <?php if (!empty($shopLogo)): ?>

        <img
          src="<?= e($shopLogo) ?>"
          alt="<?= e($shopName) ?>"
          class="w-8 h-8 rounded-md object-cover"
        >

      <?php else: ?>

        <div
          class="w-8 h-8 rounded-md bg-accent flex items-center justify-center text-white font-display font-bold text-sm"
        >
          PN
        </div>

      <?php endif; ?>

      <span
        class="text-white font-display font-bold text-[15px] leading-tight"
      >
        <?= e($shopName) ?>
      </span>
    </a>

    <!-- ===================== NAVIGATION ===================== -->

    <nav
      id="sidebarNav"
      class="flex-1 overflow-y-auto py-4 text-[13.5px]"
      style="visibility: hidden;"
    >

      <!-- TRANG CHỦ -->

      <?php if ($canCustomerHome || $canDashboard): ?>

        <div class="px-3 mb-3">
          <a
            href="/"
            class="flex items-center gap-3 rounded-xl px-3 py-3 transition-colors <?= nav_active('dashboard', $activeMenu) ?>"
          >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="m3 10 9-7 9 7M5 9v11h14V9M9 20v-7h6v7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>

            <span class="min-w-0">
              <span class="block font-semibold">Trang chủ</span>
              <span class="mt-0.5 block text-[11px] text-white/45">Tổng quan website</span>
            </span>
          </a>
        </div>

      <?php endif; ?>

      <!-- ===================== CỬA HÀNG ===================== -->

      <div class="px-5 pt-3 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-white/40">
        Cửa hàng
      </div>

      <?php if ($canProducts): ?>

        <div class="px-3">
          <a
            href="/products"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors <?= nav_active('products', $activeMenu) ?>"
          >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="m12 3 9 4.5-9 4.5-9-4.5L12 3Zm-9 4.5V17l9 4 9-4V7.5M12 12v9" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </span>

            <span class="font-medium">Sản phẩm</span>
          </a>
        </div>

      <?php endif; ?>

      <?php if ($canCart): ?>

        <div class="px-3 mt-1">
          <a
            href="/cart"
            id="sidebarCartLink"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors <?= nav_active('cart', $activeMenu) ?>"
          >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 1.9-1.4L22 9H6M10 21h.01M18 21h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>

            <span class="flex-1 font-medium">Giỏ hàng</span>

            <span
              id="sidebarCartCount"
              class="hidden min-w-[20px] h-5 px-1.5 rounded-full bg-accent text-white text-[11px] font-bold items-center justify-center"
            >0</span>
          </a>
        </div>

      <?php endif; ?>

      <?php if ($canAbout): ?>

        <div class="px-3 mt-1">
          <a
            href="/about"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors <?= nav_active('about', $activeMenu) ?>"
          >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                <path d="M12 11v5m0-8h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </span>

            <span class="font-medium">Giới thiệu</span>
          </a>
        </div>

      <?php endif; ?>

      <?php if ($canContact): ?>

        <div class="px-3 mt-1">
          <a
            href="/contact"
            class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors <?= nav_active('contact', $activeMenu) ?>"
          >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 5h16v12H9l-5 4V5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                <path d="M8 9h8M8 13h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
              </svg>
            </span>

            <span class="font-medium">Liên hệ</span>
          </a>
        </div>

      <?php endif; ?>

      <!-- ===================== BÁN HÀNG VÀ ĐƠN HÀNG ===================== -->

      <?php if ($canSalesGroup): ?>

        <div class="px-5 pt-6 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-white/40">
          Nghiệp vụ
        </div>

        <div
          class="px-3"
          x-data="{ openMenu: <?= in_array($activeMenu, ['pos', 'orders', 'customers'], true) ? 'true' : 'false' ?> }"
        >
          <button
            type="button"
            @click="openMenu = !openMenu"
            :aria-expanded="openMenu.toString()"
            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition-colors"
            :class="openMenu ? 'bg-white/10 text-white' : 'text-white/75 hover:bg-white/5 hover:text-white'"
          >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16l-1.5 13h-13L4 7Zm4 0V5a4 4 0 0 1 8 0v2" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </span>

            <span class="min-w-0 flex-1">
              <span class="block font-semibold">Bán hàng &amp; đơn hàng</span>
              <span class="mt-0.5 block text-[11px] text-white/45">Giao dịch và khách mua</span>
            </span>

            <svg class="h-4 w-4 shrink-0 transition-transform" :class="openMenu ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div
            x-show="openMenu"
            x-transition
            x-cloak
            class="ml-5 mt-1 space-y-1 border-l border-white/15 pl-3"
          >
            <?php if ($canPos): ?>
              <a href="/pos" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('pos', $activeMenu) ?>">
                <span class="text-base">▣</span>
                <span>Quầy bán hàng (POS)</span>
              </a>
            <?php endif; ?>

            <?php if ($canCustomers): ?>
              <a href="/customers" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('customers', $activeMenu) ?>">
                <span class="text-base">♙</span>
                <span>Khách hàng</span>
              </a>
            <?php endif; ?>

            <?php if ($canOrders): ?>
              <a href="/orders" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('orders', $activeMenu) ?>">
                <span class="text-base">▤</span>
                <span>Đơn hàng</span>
              </a>
            <?php endif; ?>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================== KHO VÀ DANH MỤC ===================== -->

      <?php if ($canWarehouseGroup): ?>

        <div
          class="px-3 mt-2"
          x-data="{ openMenu: <?= in_array($activeMenu, ['inventory', 'categories', 'suppliers'], true) ? 'true' : 'false' ?> }"
        >
          <button
            type="button"
            @click="openMenu = !openMenu"
            :aria-expanded="openMenu.toString()"
            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition-colors"
            :class="openMenu ? 'bg-white/10 text-white' : 'text-white/75 hover:bg-white/5 hover:text-white'"
          >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9ZM3 7.5l9 5 9-5M12 12.5V21" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </span>

            <span class="min-w-0 flex-1">
              <span class="block font-semibold">Kho &amp; danh mục</span>
              <span class="mt-0.5 block text-[11px] text-white/45">Hàng hóa và nhà cung cấp</span>
            </span>

            <svg class="h-4 w-4 shrink-0 transition-transform" :class="openMenu ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div
            x-show="openMenu"
            x-transition
            x-cloak
            class="ml-5 mt-1 space-y-1 border-l border-white/15 pl-3"
          >
            <?php if ($canInventory): ?>
              <a href="/inventory" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('inventory', $activeMenu) ?>">
                <span class="text-base">▤</span>
                <span class="flex-1">Kho hàng</span>

                <?php if (\App\Models\Inventory::lowStockCount() > 0): ?>
                  <span class="ml-auto rounded-full bg-bad px-1.5 py-0.5 text-[10px] text-white"><?= \App\Models\Inventory::lowStockCount() ?></span>
                <?php endif; ?>
              </a>

              <!-- FLYOUT: THAO TÁC KHO -->

              <div
                class="relative"
                x-data="{ mobileInventoryActions: false }"
              >
                <button
                  type="button"
                  data-inventory-flyout-trigger
                  @mouseenter="if (window.matchMedia('(min-width: 768px)').matches) { const r = $el.getBoundingClientRect(); inventoryFlyoutTop = Math.max(12, Math.min(r.top, window.innerHeight - 170)); inventoryFlyoutLeft = r.right + 8; inventoryFlyoutOpen = true; }"
                  @click="if (window.matchMedia('(min-width: 768px)').matches) { const r = $el.getBoundingClientRect(); inventoryFlyoutTop = Math.max(12, Math.min(r.top, window.innerHeight - 170)); inventoryFlyoutLeft = r.right + 8; inventoryFlyoutOpen = true; } else { mobileInventoryActions = !mobileInventoryActions; }"
                  :aria-expanded="(window.matchMedia('(min-width: 768px)').matches ? inventoryFlyoutOpen : mobileInventoryActions).toString()"
                  class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-white/75 hover:bg-white/10 hover:text-white"
                >
                  <span class="text-base">⋯</span>
                  <span class="flex-1">Thao tác kho</span>

                  <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>

                <!-- Menu thao tác trên thiết bị nhỏ -->

                <div
                  x-show="mobileInventoryActions"
                  x-transition
                  x-cloak
                  class="md:hidden ml-6 mt-1 space-y-1 rounded-xl border border-white/10 bg-[#173A34] p-2"
                >
                  <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-white/40">
                    Tác vụ kho hàng
                  </div>

                  <a href="/inventory/import" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
                    Nhập kho
                  </a>

                  <a href="/inventory/export" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
                    Xuất kho
                  </a>

                  <a href="/inventory/adjust" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
                    Điều chỉnh tồn kho
                  </a>
                </div>
              </div>
            <?php endif; ?>

            <?php if ($canCatalog): ?>

              <a href="/categories" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('categories', $activeMenu) ?>">
                <span class="text-base">▦</span>
                <span>Danh mục</span>
              </a>

              <a href="/suppliers" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('suppliers', $activeMenu) ?>">
                <span class="text-base">♧</span>
                <span>Nhà cung cấp</span>
              </a>

            <?php endif; ?>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================== BÁO CÁO ===================== -->

      <?php if ($canReports): ?>

        <div
          class="px-3 mt-2"
          x-data="{ openMenu: <?= $activeMenu === 'reports' ? 'true' : 'false' ?> }"
        >
          <button
            type="button"
            @click="openMenu = !openMenu"
            :aria-expanded="openMenu.toString()"
            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition-colors"
            :class="openMenu ? 'bg-white/10 text-white' : 'text-white/75 hover:bg-white/5 hover:text-white'"
          >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 20V12m5 8V5m5 15v-9m5 9V3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </span>

            <span class="min-w-0 flex-1">
              <span class="block font-semibold">Báo cáo</span>
              <span class="mt-0.5 block text-[11px] text-white/45">Doanh thu và hiệu quả</span>
            </span>

            <svg class="h-4 w-4 shrink-0 transition-transform" :class="openMenu ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div
            x-show="openMenu"
            x-transition
            x-cloak
            class="ml-5 mt-1 space-y-1 border-l border-white/15 pl-3"
          >
            <a href="/reports/revenue" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('reports', $activeMenu) ?>">
              <span class="text-base">↗</span>
              <span>Báo cáo doanh thu</span>
            </a>

            <a href="/reports/profit" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('reports', $activeMenu) ?>">
              <span class="text-base">◈</span>
              <span>Báo cáo lợi nhuận</span>
            </a>

            <a href="/reports/top-products" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('reports', $activeMenu) ?>">
              <span class="text-base">★</span>
              <span>Sản phẩm bán chạy</span>
            </a>
          </div>
        </div>

      <?php endif; ?>

      <!-- ===================== HỆ THỐNG ===================== -->

      <?php if ($canSystem): ?>

        <div
          class="px-3 mt-2 mb-4"
          x-data="{ openMenu: <?= in_array($activeMenu, ['users', 'settings'], true) ? 'true' : 'false' ?> }"
        >
          <button
            type="button"
            @click="openMenu = !openMenu"
            :aria-expanded="openMenu.toString()"
            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-left transition-colors"
            :class="openMenu ? 'bg-white/10 text-white' : 'text-white/75 hover:bg-white/5 hover:text-white'"
          >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                <path d="M5 21v-2a7 7 0 0 1 14 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
              </svg>
            </span>

            <span class="min-w-0 flex-1">
              <span class="block font-semibold">Hệ thống</span>
              <span class="mt-0.5 block text-[11px] text-white/45">Người dùng và cấu hình</span>
            </span>

            <svg class="h-4 w-4 shrink-0 transition-transform" :class="openMenu ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="m7 10 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div
            x-show="openMenu"
            x-transition
            x-cloak
            class="ml-5 mt-1 space-y-1 border-l border-white/15 pl-3"
          >
            <a href="/users" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('users', $activeMenu) ?>">
              <span class="text-base">♙</span>
              <span>Người dùng</span>
            </a>

            <a href="/settings" class="flex items-center gap-3 rounded-lg px-3 py-2.5 <?= nav_active('settings', $activeMenu) ?>">
              <span class="text-base">⚙</span>
              <span>Cài đặt</span>
            </a>
          </div>
        </div>

      <?php endif; ?>
    </nav>

    <!-- ===================== ĐĂNG XUẤT ===================== -->

    <?php if (!$isGuest): ?>

      <div class="p-4 border-t border-white/10">
        <form
          action="/logout"
          method="POST"
        >
          <input
            type="hidden"
            name="_csrf"
            value="<?= e($csrfToken) ?>"
          >

          <button
            type="submit"
            class="w-full flex items-center gap-2 text-white/70 hover:text-white text-[13px] px-1 py-1.5"
          >
            <svg
              class="w-4 h-4"
              viewBox="0 0 20 20"
              fill="none"
            >
              <path
                d="M8 4H4v12h4M13 14l4-4-4-4M17 10H7"
                stroke="currentColor"
                stroke-width="1.6"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
            Đăng xuất
          </button>
        </form>
      </div>

    <?php endif; ?>
  </aside>

  <!-- ===================== FLYOUT KHO TRÊN DESKTOP ===================== -->

  <?php if ($canInventory): ?>

    <div
      data-inventory-flyout-panel
      x-show="inventoryFlyoutOpen && window.matchMedia('(min-width: 768px)').matches"
      x-transition
      x-cloak
      :style="{ top: inventoryFlyoutTop + 'px', left: inventoryFlyoutLeft + 'px' }"
      class="fixed z-[70] w-56 rounded-xl border border-white/10 bg-[#173A34] p-2 text-[13px] shadow-2xl"
    >
      <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-white/40">
        Tác vụ kho hàng
      </div>

      <a href="/inventory/import" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
        Nhập kho
      </a>

      <a href="/inventory/export" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
        Xuất kho
      </a>

      <a href="/inventory/adjust" class="block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">
        Điều chỉnh tồn kho
      </a>
    </div>

  <?php endif; ?>

  <!-- ===================== MOBILE SIDEBAR OVERLAY ===================== -->

  <div
    class="fixed inset-0 bg-black/40 z-30 md:hidden"
    x-show="sidebarOpen"
    @click="sidebarOpen = false"
    x-cloak
  ></div>

  <!-- ===================== MAIN ===================== -->

  <div class="flex-1 flex flex-col overflow-hidden">

    <header
      class="h-16 bg-surface border-b border-line flex items-center justify-between px-4 md:px-6 shrink-0"
    >
      <div class="flex items-center gap-3">
        <button
          type="button"
          class="md:hidden text-muted"
          @click="sidebarOpen = true"
        >
          <svg
            class="w-6 h-6"
            viewBox="0 0 24 24"
            fill="none"
          >
            <path
              d="M4 6h16M4 12h16M4 18h16"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
            />
          </svg>
        </button>

        <h1
          class="font-display font-bold text-[18px] text-ink"
        >
          <?= e($pageTitle) ?>
        </h1>
      </div>

      <?php if ($isGuest): ?>

        <div class="flex items-center gap-2">
          <a
            href="/login"
            class="h-9 px-4 rounded-md border border-line text-[13px] font-semibold text-ink hover:bg-bg inline-flex items-center justify-center"
          >
            Đăng nhập
          </a>

          <a
            href="/register"
            class="h-9 px-4 rounded-md bg-accent hover:bg-accent-hover text-white text-[13px] font-semibold inline-flex items-center justify-center"
          >
            Đăng ký
          </a>
        </div>

      <?php else: ?>

        <a
          href="/account"
          class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-bg transition-colors"
          title="Quản lý tài khoản"
        >
          <div class="text-right hidden sm:block">
            <div
              class="text-[13px] font-semibold text-ink leading-tight"
            >
              <?= e($currentUser['full_name'] ?? '') ?>
            </div>

            <div
              class="text-[11px] text-muted leading-tight"
            >
              <?= e($roleLabel) ?>
            </div>
          </div>

          <div
            class="w-9 h-9 rounded-full bg-accent-light text-accent font-display font-bold flex items-center justify-center text-[13px] shrink-0"
          >
            <?= e(
              mb_strtoupper(
                mb_substr(
                  $currentUser['full_name'] ?? '?',
                  0,
                  1
                )
              )
            ) ?>
          </div>
        </a>

      <?php endif; ?>
    </header>

    <main
      class="flex-1 overflow-y-auto p-4 md:p-6"
    >
      <?= $content ?>
    </main>
  </div>
</div>

<script
  src="https://cdn.jsdelivr.net/npm/sweetalert2@11"
></script>

<script
  src="/assets/js/api.js"
  type="module"
></script>

<script
  src="/assets/js/app.js"
  type="module"
></script>

<!-- ===================== NÚT ZALO ===================== -->

  <?php
    $zaloContactUrl = trim(
        (string) \App\Models\Setting::get(
            'company_zalo',
            ''
        )
    );
    ?>
    <?php if ($zaloContactUrl !== ''): ?>
    <a
        href="<?= e($zaloContactUrl) ?>"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Liên hệ với chúng tôi qua Zalo"
        title="Giữ và kéo để di chuyển; bấm để mở Zalo"
        data-draggable-zalo
        class="fixed bottom-6 right-6 z-[80] flex h-16 w-16 touch-none select-none cursor-grab flex-col items-center justify-center rounded-full bg-[#0068FF] text-white shadow-xl transition-colors duration-200 hover:bg-[#005AE0] active:cursor-grabbing"
        style="touch-action: none; user-select: none;"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            class="h-7 w-7"
            aria-hidden="true"
        >
            <path
                d="M21 11.5a8.4 8.4 0 0 1-.9 3.8
                  8.5 8.5 0 0 1-7.6 4.7
                  8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7
                  A8.4 8.4 0 0 1 4 11.5
                  8.5 8.5 0 0 1 8.7 3.9
                  a8.4 8.4 0 0 1 3.8-.9h.5
                  a8.5 8.5 0 0 1 8 8z"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
            <path
                d="M8 12h8M8 9h5"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
            />
        </svg>
        <span class="text-[10px] font-bold leading-tight">
            Zalo
        </span>
    </a>
  <?php endif; ?>



<!-- ===================== DRAGGABLE ZALO BUTTON ===================== -->

<script>
(() => {
  const button = document.querySelector('[data-draggable-zalo]');
  if (!button || button.dataset.dragReady === '1') return;

  button.dataset.dragReady = '1';

  const STORAGE_KEY = 'warehouse_zalo_button_position';

  let pointerDown = false;
  let dragging = false;
  let pointerId = null;

  let startX = 0;
  let startY = 0;
  let originLeft = 0;
  let originTop = 0;
  let latestX = 0;
  let latestY = 0;
  let frame = 0;
  let suppressNextClick = false;

  const clamp = (value, min, max) =>
    Math.max(min, Math.min(value, max));

  function savePosition(left, top) {
    try {
      localStorage.setItem(
        STORAGE_KEY,
        JSON.stringify({ left, top })
      );
    } catch (_) {}
  }

  function applyPosition(left, top, save = false) {
    const rect = button.getBoundingClientRect();
    const width = rect.width;
    const height = rect.height;

    left = clamp(left, 0, Math.max(0, window.innerWidth - width));
    top = clamp(top, 0, Math.max(0, window.innerHeight - height));

    button.style.position = 'fixed';
    button.classList.remove('bottom-6', 'right-6');
    button.style.left = `${left}px`;
    button.style.top = `${top}px`;
    button.style.right = 'auto';
    button.style.bottom = 'auto';
    button.style.transform = 'none';

    if (save) savePosition(left, top);
  }

  function restorePosition() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (!saved) return;

      const position = JSON.parse(saved);

      if (
        Number.isFinite(position.left) &&
        Number.isFinite(position.top)
      ) {
        applyPosition(position.left, position.top);
      }
    } catch (_) {}
  }

  function onPointerDown(event) {
    if (event.pointerType === 'mouse' && event.button !== 0) {
      return;
    }

    pointerDown = true;
    dragging = false;
    pointerId = event.pointerId;

    startX = event.clientX;
    startY = event.clientY;
    latestX = 0;
    latestY = 0;

    const rect = button.getBoundingClientRect();
    originLeft = rect.left;
    originTop = rect.top;
  }

  function onPointerMove(event) {
    if (!pointerDown || event.pointerId !== pointerId) return;

    latestX = event.clientX - startX;
    latestY = event.clientY - startY;

    if (!dragging && Math.hypot(latestX, latestY) < 3) {
      return;
    }

    if (!dragging) {
      dragging = true;

      button.style.position = 'fixed';
      button.classList.remove('bottom-6', 'right-6');
      button.style.left = `${originLeft}px`;
      button.style.top = `${originTop}px`;
      button.style.right = 'auto';
      button.style.bottom = 'auto';
      button.style.willChange = 'transform';
      button.style.cursor = 'grabbing';
    }

    // Chỉ cập nhật transform một lần mỗi khung hình.
    if (!frame) {
      frame = requestAnimationFrame(() => {
        frame = 0;

        button.style.transform =
          `translate3d(${latestX}px, ${latestY}px, 0)`;
      });
    }

    event.preventDefault();
  }

  function onPointerUp(event) {
    if (!pointerDown || event.pointerId !== pointerId) return;

    if (event.type !== 'pointercancel') {
      latestX = event.clientX - startX;
      latestY = event.clientY - startY;
    }

    if (frame) {
      cancelAnimationFrame(frame);
      frame = 0;
    }

    if (dragging) {
      // Chốt tọa độ cuối cùng, không phụ thuộc frame đang chờ.
      const rect = button.getBoundingClientRect();

      const left = clamp(
        originLeft + latestX,
        0,
        Math.max(0, window.innerWidth - rect.width)
      );

      const top = clamp(
        originTop + latestY,
        0,
        Math.max(0, window.innerHeight - rect.height)
      );

      button.style.transform = 'none';
      button.style.left = `${left}px`;
      button.style.top = `${top}px`;
      button.style.right = 'auto';
      button.style.bottom = 'auto';
      button.style.willChange = 'auto';
      button.style.cursor = 'grab';

      savePosition(left, top);

      // Chặn việc kéo xong vô tình mở liên kết.
      suppressNextClick = true;
      window.setTimeout(() => {
        suppressNextClick = false;
      }, 300);
    }

    pointerDown = false;
    dragging = false;
    pointerId = null;
  }

  button.addEventListener('pointerdown', onPointerDown);
  button.addEventListener('dragstart', event => {
    event.preventDefault();
  });

  // Theo dõi bên ngoài nút để thao tác kéo không bị ngắt.
  window.addEventListener('pointermove', onPointerMove, {
    passive: false
  });
  window.addEventListener('pointerup', onPointerUp);
  window.addEventListener('pointercancel', onPointerUp);

  button.addEventListener('click', event => {
    if (suppressNextClick) {
      event.preventDefault();
      event.stopPropagation();
      suppressNextClick = false;
    }
  }, true);

  window.addEventListener('resize', () => {
    if (pointerDown) return;

    if (button.style.left && button.style.top) {
      const rect = button.getBoundingClientRect();
      applyPosition(rect.left, rect.top, true);
    }
  });

  restorePosition();
})();
</script>

<!-- ===================== SIDEBAR SCROLL ===================== -->

<script>
(() => {
  const STORAGE_KEY =
    'warehouse_sidebar_scroll_top';

  const initSidebarScroll = () => {
    const sidebar =
      document.getElementById(
        'sidebarNav'
      );

    if (!sidebar) {
      return;
    }

    const saved =
      sessionStorage.getItem(
        STORAGE_KEY
      );

    if (saved !== null) {
      const scrollTop =
        Number(saved);

      if (
        Number.isFinite(scrollTop)
        && scrollTop >= 0
      ) {
        sidebar.scrollTop =
          scrollTop;
      }
    }

    sidebar.style.visibility =
      'visible';
  };

  const saveSidebarScroll = () => {
    const sidebar =
      document.getElementById(
        'sidebarNav'
      );

    if (!sidebar) {
      return;
    }

    sessionStorage.setItem(
      STORAGE_KEY,
      String(
        sidebar.scrollTop
      )
    );
  };

  document.addEventListener(
    'scroll',
    (event) => {
      if (
        event.target?.id
        !== 'sidebarNav'
      ) {
        return;
      }

      sessionStorage.setItem(
        STORAGE_KEY,
        String(
          event.target.scrollTop
        )
      );
    },
    true
  );

  document.addEventListener(
    'click',
    (event) => {
      const link =
        event.target.closest(
          '#sidebarNav a[href]'
        );

      if (!link) {
        return;
      }

      if (
        link.id === 'sidebarLogo'
        || link.getAttribute('href') === '/'
      ) {
        sessionStorage.setItem(
          STORAGE_KEY,
          '0'
        );

        return;
      }

      saveSidebarScroll();
    }
  );

  if (
    document.readyState
    === 'loading'
  ) {
    document.addEventListener(
      'DOMContentLoaded',
      initSidebarScroll,
      {
        once: true
      }
    );
  } else {
    initSidebarScroll();
  }
})();
</script>

<!-- ===================== CUSTOMER CART BADGE ===================== -->

<?php if ($canCart): ?>

<script>
(() => {
  const cartCount =
    document.getElementById(
      'sidebarCartCount'
    );

  if (!cartCount) {
    return;
  }

  const getCartQuantity = () => {
    try {
      const cart =
        JSON.parse(
          localStorage.getItem(
            'customer_cart'
          ) || '[]'
        );

      if (!Array.isArray(cart)) {
        return 0;
      }

      return cart.reduce(
        (sum, item) => {
          return sum
            + Number(
              item?.quantity || 0
            );
        },
        0
      );
    } catch {
      return 0;
    }
  };

  const renderCartCount = () => {
    const quantity =
      getCartQuantity();

    if (quantity > 0) {
      cartCount.textContent =
        quantity > 99
          ? '99+'
          : String(quantity);

      cartCount.classList.remove(
        'hidden'
      );

      cartCount.classList.add(
        'inline-flex'
      );
    } else {
      cartCount.classList.add(
        'hidden'
      );

      cartCount.classList.remove(
        'inline-flex'
      );
    }
  };

  renderCartCount();

  window.addEventListener(
    'storage',
    (event) => {
      if (
        event.key
        === 'customer_cart'
      ) {
        renderCartCount();
      }
    }
  );

  setInterval(
    renderCartCount,
    1000
  );
})();
</script>

<?php endif; ?>

<!-- ===================== FLASH ===================== -->

<script>
  <?php foreach (($flash['success'] ?? []) as $msg): ?>
    window.addEventListener(
      'DOMContentLoaded',
      () => Swal.fire({
        icon: 'success',
        title:
          <?= json_encode($msg) ?>,
        timer: 2200,
        showConfirmButton: false
      })
    );
  <?php endforeach; ?>

  <?php foreach (($flash['error'] ?? []) as $msg): ?>
    window.addEventListener(
      'DOMContentLoaded',
      () => Swal.fire({
        icon: 'error',
        title:
          <?= json_encode($msg) ?>
      })
    );
  <?php endforeach; ?>
</script>

<?php if (!empty($pageScripts)): ?>

  <?php foreach ($pageScripts as $script): ?>

    <script
      src="<?= e($script) ?>"
      type="module"
    ></script>

  <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
