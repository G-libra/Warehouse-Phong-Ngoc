<?php
/** @var array $product */

$productId = (int) ($product['id'] ?? 0);
$productName = (string) ($product['name'] ?? 'Sản phẩm');
$productImage = (string) ($product['image_url'] ?? '');
$productCategory = (string) ($product['category_name'] ?? '');
$productSku = (string) ($product['sku'] ?? '');
$productBarcode = (string) ($product['barcode'] ?? '');
$productUnit = (string) ($product['unit'] ?? 'cái');
$productDescription = (string) ($product['description'] ?? '');
$productQuantity = (int) ($product['quantity'] ?? 0);
$productPrice = (float) ($product['sell_price'] ?? 0);
?>

<div class="space-y-5">

  <!-- ================= BREADCRUMB ================= -->

  <div class="flex flex-wrap items-center gap-2 text-[12.5px] text-muted">

    <a
      href="/"
      class="hover:text-accent"
    >
      Trang chủ
    </a>

    <span>→</span>

    <a
      href="/products"
      class="hover:text-accent"
    >
      Sản phẩm
    </a>

    <span>→</span>

    <span class="text-ink font-medium">
      <?= e($productName) ?>
    </span>

  </div>


  <!-- ================= PRODUCT DETAIL ================= -->

  <section class="bg-surface rounded-xl border border-line overflow-hidden">

    <div class="grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-0">

      <!-- PRODUCT IMAGE -->

      <div class="bg-bg min-h-[360px] lg:min-h-[520px] flex items-center justify-center p-6 md:p-10">

        <?php if ($productImage !== ''): ?>

          <img
            src="<?= e($productImage) ?>"
            alt="<?= e($productName) ?>"
            class="w-full max-w-xl max-h-[480px] object-contain rounded-xl"
          >

        <?php else: ?>

          <div
            class="w-full max-w-xl aspect-square rounded-xl bg-white border border-line flex items-center justify-center text-7xl"
          >
            📦
          </div>

        <?php endif; ?>

      </div>


      <!-- PRODUCT INFORMATION -->

      <div class="p-6 md:p-8 lg:p-10">

        <?php if ($productCategory !== ''): ?>

          <div class="text-[12px] text-muted font-semibold uppercase tracking-wide mb-2">
            <?= e($productCategory) ?>
          </div>

        <?php endif; ?>


        <h1 class="font-display font-extrabold text-[27px] md:text-[32px] leading-tight text-ink">
          <?= e($productName) ?>
        </h1>


        <div class="mt-4 text-[28px] md:text-[32px] font-bold text-accent">
          <?= number_format($productPrice, 0, ',', '.') ?> ₫
        </div>


        <div class="mt-5 flex flex-wrap gap-2">

          <?php if ($productQuantity > 0): ?>

            <span
              class="inline-flex items-center px-3 py-1.5 rounded-full bg-ok/10 text-ok text-[12px] font-semibold"
            >
              Còn hàng
            </span>

          <?php else: ?>

            <span
              class="inline-flex items-center px-3 py-1.5 rounded-full bg-bad/10 text-bad text-[12px] font-semibold"
            >
              Tạm hết hàng
            </span>

          <?php endif; ?>


          <?php if ($productUnit !== ''): ?>

            <span
              class="inline-flex items-center px-3 py-1.5 rounded-full bg-bg text-muted text-[12px] font-semibold"
            >
              Đơn vị: <?= e($productUnit) ?>
            </span>

          <?php endif; ?>

        </div>


        <!-- BASIC INFORMATION -->

        <div class="mt-6 rounded-lg border border-line bg-bg p-4">

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[13px]">

            <?php if ($productSku !== ''): ?>

              <div>
                <div class="text-muted">
                  SKU
                </div>

                <div class="font-semibold text-ink mt-0.5">
                  <?= e($productSku) ?>
                </div>
              </div>

            <?php endif; ?>


            <?php if ($productBarcode !== ''): ?>

              <div>
                <div class="text-muted">
                  Mã vạch
                </div>

                <div class="font-semibold text-ink mt-0.5">
                  <?= e($productBarcode) ?>
                </div>
              </div>

            <?php endif; ?>


            <div>
              <div class="text-muted">
                Tồn kho
              </div>

              <div class="font-semibold text-ink mt-0.5">
                <?= $productQuantity ?>
                <?= e($productUnit) ?>
              </div>
            </div>

          </div>

        </div>


        <!-- DESCRIPTION -->

        <?php if ($productDescription !== ''): ?>

          <div class="mt-6">

            <h2 class="font-semibold text-[15px] text-ink">
              Mô tả sản phẩm
            </h2>

            <div class="mt-2 text-[13.5px] leading-6 text-muted whitespace-pre-line">
              <?= e($productDescription) ?>
            </div>

          </div>

        <?php endif; ?>


        <!-- ACTIONS -->

        <div class="mt-7 flex flex-col sm:flex-row gap-3">

          <a
            href="/products"
            class="h-11 px-5 rounded-md border border-line hover:bg-bg text-[13.5px] font-semibold text-ink inline-flex items-center justify-center"
          >
            ← Tiếp tục mua hàng
          </a>


          <button
            type="button"
            id="btnProductAddCart"
            <?= $productQuantity <= 0 ? 'disabled' : '' ?>
            class="h-11 px-6 rounded-md bg-accent hover:bg-accent-hover disabled:bg-bg disabled:text-muted disabled:cursor-not-allowed text-white text-[13.5px] font-bold"
          >
            <?= $productQuantity > 0 ? 'Thêm vào giỏ hàng' : 'Hết hàng' ?>
          </button>


          <a
            href="/cart"
            class="h-11 px-5 rounded-md bg-brand hover:bg-brand-dark text-white text-[13.5px] font-semibold inline-flex items-center justify-center"
          >
            🛒 Giỏ hàng
          </a>

        </div>


        <!-- ORDER NOTICE -->

        <div class="mt-5 rounded-lg bg-brand/5 border border-brand/10 p-4 text-[12.5px] text-muted leading-5">
          Bạn có thể xem sản phẩm và thêm vào giỏ hàng mà chưa cần tài khoản.
          Khi tiến hành đặt hàng, hệ thống sẽ yêu cầu đăng nhập hoặc đăng ký
          tài khoản khách hàng.
        </div>

      </div>

    </div>

  </section>

</div>


<script type="module">
const product = {
  id: <?= $productId ?>,
  name: <?= json_encode($productName, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  price: <?= json_encode($productPrice) ?>,
  unit: <?= json_encode($productUnit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
  image_url: <?= json_encode($productImage, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
};


function getCart() {
  try {
    const cart =
      JSON.parse(
        localStorage.getItem('customer_cart') || '[]'
      );

    return Array.isArray(cart)
      ? cart
      : [];

  } catch {
    return [];
  }
}


function saveCart(cart) {
  localStorage.setItem(
    'customer_cart',
    JSON.stringify(cart)
  );
}


document
  .getElementById('btnProductAddCart')
  ?.addEventListener(
    'click',
    async () => {

      const cart = getCart();

      const existing =
        cart.find(
          item =>
            Number(item.id)
            === product.id
        );


      if (existing) {
        existing.quantity =
          Number(existing.quantity || 0) + 1;

      } else {

        cart.push({
          ...product,
          quantity: 1,
        });

      }


      saveCart(cart);


      await Swal.fire({
        icon: 'success',
        title: 'Đã thêm vào giỏ hàng',
        text: `Đã thêm "${product.name}" vào giỏ hàng.`,
        showCancelButton: true,
        confirmButtonText: 'Xem giỏ hàng',
        cancelButtonText: 'Tiếp tục mua',
        confirmButtonColor: '#1F4B43',
      }).then(
        (result) => {

          if (result.isConfirmed) {
            window.location.href = '/cart';
          }

        }
      );

    }
  );
</script>