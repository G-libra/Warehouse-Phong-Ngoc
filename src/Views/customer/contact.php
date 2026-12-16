<?php
/** @var array $company */
/** @var array $policies */
?>

<div class="space-y-6">

  <!-- ================= HEADER ================= -->

  <section class="bg-brand rounded-2xl overflow-hidden">
    <div class="px-6 py-8 md:px-10 md:py-10">

      <div class="text-white/60 text-[12px] font-semibold uppercase tracking-[0.18em] mb-3">
        Liên hệ
      </div>

      <h1 class="font-display font-extrabold text-[28px] md:text-[34px] text-white">
        Liên hệ với <?= e($company['name']) ?>
      </h1>

      <p class="mt-3 text-white/75 text-[14px] leading-7 max-w-2xl">
        Cần hỗ trợ về sản phẩm, đơn hàng hoặc dịch vụ?
        Hãy liên hệ với chúng tôi qua các kênh dưới đây.
      </p>

    </div>
  </section>


  <!-- ================= CONTACT INFO ================= -->

  <section class="grid md:grid-cols-2 lg:grid-cols-4 gap-4">

    <?php if (!empty($company['phone'])): ?>
      <a
        href="tel:<?= e($company['phone']) ?>"
        class="bg-surface rounded-xl border border-line p-5 hover:border-accent hover:shadow-sm transition-all"
      >
        <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center text-xl mb-4">
          ☎
        </div>

        <div class="text-[11px] text-muted uppercase tracking-wide">
          Hotline
        </div>

        <div class="font-semibold text-[15px] text-ink mt-1">
          <?= e($company['phone']) ?>
        </div>

        <div class="text-[12px] text-muted mt-1">
          Bấm để gọi
        </div>
      </a>
    <?php endif; ?>


    <?php if (!empty($company['zalo'])): ?>
      <a
        href="<?= e($company['zalo']) ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="bg-surface rounded-xl border border-line p-5 hover:border-accent hover:shadow-sm transition-all"
      >
        <div class="w-10 h-10 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-[14px] font-bold mb-4">
          Z
        </div>

        <div class="text-[11px] text-muted uppercase tracking-wide">
          Zalo
        </div>

        <div class="font-semibold text-[15px] text-ink mt-1">
          Liên hệ Zalo
        </div>

        <div class="text-[12px] text-muted mt-1">
          Mở cửa sổ trò chuyện
        </div>
      </a>
    <?php endif; ?>


    <?php if (!empty($company['email'])): ?>
      <a
        href="mailto:<?= e($company['email']) ?>"
        class="bg-surface rounded-xl border border-line p-5 hover:border-accent hover:shadow-sm transition-all"
      >
        <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center text-xl mb-4">
          ✉
        </div>

        <div class="text-[11px] text-muted uppercase tracking-wide">
          Email
        </div>

        <div class="font-semibold text-[15px] text-ink mt-1 break-all">
          <?= e($company['email']) ?>
        </div>

        <div class="text-[12px] text-muted mt-1">
          Gửi email cho chúng tôi
        </div>
      </a>
    <?php endif; ?>


    <?php if (!empty($company['working_hours'])): ?>
      <div class="bg-surface rounded-xl border border-line p-5">

        <div class="w-10 h-10 rounded-lg bg-warn/10 text-warn flex items-center justify-center text-xl mb-4">
          🕒
        </div>

        <div class="text-[11px] text-muted uppercase tracking-wide">
          Giờ làm việc
        </div>

        <div class="font-semibold text-[14px] text-ink mt-1 leading-6">
          <?= nl2br(e($company['working_hours'])) ?>
        </div>

      </div>
    <?php endif; ?>

  </section>


<!-- ================= ADDRESS + MAP ================= -->

<?php
$companyAddress = trim((string) ($company['address'] ?? ''));

/*
 * Ưu tiên URL bản đồ được Admin cấu hình.
 * Nếu chưa cấu hình, tự tạo liên kết Google Maps
 * từ địa chỉ công ty.
 */
$mapUrl = trim((string) ($company['map_url'] ?? ''));

if ($mapUrl === '' && $companyAddress !== '') {
    $mapUrl =
        'https://www.google.com/maps/search/?api=1&query='
        . rawurlencode($companyAddress);
}

/*
 * Ưu tiên iframe mà Admin cấu hình.
 * Nếu chưa có, tự tạo iframe Google Maps từ địa chỉ.
 */
$mapEmbed = trim((string) ($company['map_embed'] ?? ''));

if ($mapEmbed === '' && $companyAddress !== '') {
    $mapEmbed =
        'https://www.google.com/maps?q='
        . rawurlencode($companyAddress)
        . '&output=embed';
}
?>

<section class="grid lg:grid-cols-5 gap-6">

  <!-- ================= COMPANY CONTACT ================= -->

  <div class="lg:col-span-2 bg-surface rounded-xl border border-line p-6 self-start">

    <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
      Địa chỉ
    </div>

    <h2 class="font-display font-bold text-[20px] text-ink">
      Ghé thăm công ty
    </h2>


    <?php if ($companyAddress !== ''): ?>

      <div class="mt-5 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
          📍
        </div>

        <div class="min-w-0">

          <div class="text-[12px] text-muted">
            Địa chỉ
          </div>

          <div class="text-[14px] font-medium text-ink mt-0.5 leading-6">
            <?= e($companyAddress) ?>
          </div>

        </div>

      </div>

    <?php endif; ?>


    <?php if (!empty($company['phone'])): ?>

      <div class="mt-4 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-brand/10 text-brand flex items-center justify-center shrink-0">
          ☎
        </div>

        <div>

          <div class="text-[12px] text-muted">
            Hotline
          </div>

          <a
            href="tel:<?= e($company['phone']) ?>"
            class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block"
          >
            <?= e($company['phone']) ?>
          </a>

        </div>

      </div>

    <?php endif; ?>


    <?php if (!empty($company['email'])): ?>

      <div class="mt-4 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
          ✉
        </div>

        <div>

          <div class="text-[12px] text-muted">
            Email
          </div>

          <a
            href="mailto:<?= e($company['email']) ?>"
            class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block break-all"
          >
            <?= e($company['email']) ?>
          </a>

        </div>

      </div>

    <?php endif; ?>


    <?php if (!empty($company['zalo'])): ?>

      <div class="mt-4 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-[13px] font-bold shrink-0">
          Z
        </div>

        <div>

          <div class="text-[12px] text-muted">
            Zalo
          </div>

          <a
            href="<?= e($company['zalo']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block"
          >
            Mở Zalo
          </a>

        </div>

      </div>

    <?php endif; ?>


    <?php if (!empty($company['facebook'])): ?>

      <div class="mt-4 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-sm shrink-0">
          f
        </div>

        <div>

          <div class="text-[12px] text-muted">
            Facebook
          </div>

          <a
            href="<?= e($company['facebook']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block"
          >
            Trang Facebook
          </a>

        </div>

      </div>

    <?php endif; ?>


    <?php if (!empty($company['instagram'])): ?>

      <div class="mt-4 flex gap-3">

        <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center text-sm shrink-0">
          ◎
        </div>

        <div>

          <div class="text-[12px] text-muted">
            Instagram
          </div>

          <a
            href="<?= e($company['instagram']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block"
          >
            Trang Instagram
          </a>

        </div>

      </div>

    <?php endif; ?>


    <!-- ================= MAP BUTTON ================= -->

    <?php if ($mapUrl !== ''): ?>

      <div class="mt-6 pt-5 border-t border-line">

        <a
          href="<?= e($mapUrl) ?>"
          target="_blank"
          rel="noopener noreferrer"
          class="h-10 px-4 rounded-md bg-brand text-white text-[13.5px] font-semibold inline-flex items-center"
        >
          Mở Google Maps
        </a>

      </div>

    <?php endif; ?>

  </div>


  <!-- ================= MAP ================= -->

  <div class="lg:col-span-3 bg-surface rounded-xl border border-line overflow-hidden min-h-[420px]">

    <?php if ($mapEmbed !== ''): ?>

      <iframe
        src="<?= e($mapEmbed) ?>"
        class="w-full h-full min-h-[420px] border-0"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        title="Bản đồ vị trí <?= e($company['name']) ?>"
      ></iframe>

    <?php else: ?>

      <div class="h-full min-h-[420px] flex items-center justify-center p-8 bg-bg">

        <div class="text-center max-w-sm">

          <div class="text-5xl mb-4">
            📍
          </div>

          <h3 class="font-semibold text-[16px] text-ink">
            Bản đồ vị trí
          </h3>

          <p class="text-[13px] text-muted leading-6 mt-2">
            Địa chỉ công ty chưa được cấu hình.
          </p>

        </div>

      </div>

    <?php endif; ?>

  </div>

</section>

  <!-- ================= CONTACT CTA ================= -->

  <section class="bg-surface rounded-xl border border-line p-6">

    <div class="grid md:grid-cols-2 gap-6 items-center">

      <div>

        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
          Hỗ trợ khách hàng
        </div>

        <h2 class="font-display font-bold text-[20px] text-ink">
          Chúng tôi sẵn sàng hỗ trợ bạn
        </h2>

        <p class="text-[13.5px] text-muted leading-6 mt-2">
          Hãy liên hệ khi bạn cần tư vấn về sản phẩm, đơn hàng,
          thanh toán hoặc các dịch vụ của công ty.
        </p>

      </div>


      <div class="flex flex-wrap md:justify-end gap-2">

        <?php if (!empty($company['phone'])): ?>

          <a
            href="tel:<?= e($company['phone']) ?>"
            class="h-10 px-5 rounded-md bg-accent text-white text-[13.5px] font-semibold inline-flex items-center"
          >
            Gọi hotline
          </a>

        <?php endif; ?>


        <?php if (!empty($company['zalo'])): ?>

          <a
            href="<?= e($company['zalo']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="h-10 px-5 rounded-md bg-brand text-white text-[13.5px] font-semibold inline-flex items-center"
          >
            Chat Zalo
          </a>

        <?php endif; ?>


        <a
          href="/"
          class="h-10 px-5 rounded-md border border-line text-[13.5px] font-semibold inline-flex items-center"
        >
          Xem sản phẩm
        </a>

      </div>

    </div>

  </section>


    <!-- ================= POLICIES ================= -->

    <section>

      <div class="mb-4">

        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
          Thông tin & chính sách
        </div>

        <h2 class="font-display font-bold text-[20px] text-ink">
          Chính sách dành cho khách hàng
        </h2>

      </div>


      <div class="grid md:grid-cols-2 gap-4">

        <?php foreach ($policies as $index => $policy): ?>

          <?php if ($index <= 4): ?>

            <a
              href="/policies/<?= $index + 1 ?>"
              class="block bg-surface rounded-xl border border-line p-5 hover:border-accent hover:shadow-sm transition-all"
            >

              <div class="flex gap-3 items-start">

                <div class="w-8 h-8 rounded-full bg-accent/10 text-accent flex items-center justify-center font-semibold text-[13px] shrink-0">
                  <?= $index + 1 ?>
                </div>

                <div>

                  <h3 class="font-semibold text-[14px] text-ink">
                    <?= e($policy['title']) ?>
                  </h3>

                  <p class="text-[13px] text-muted leading-6 mt-1.5">
                    <?= e($policy['description']) ?>
                  </p>

                  <div class="text-[12px] text-accent font-semibold mt-3">
                    Xem chính sách →
                  </div>

                </div>

              </div>

            </a>

          <?php else: ?>

            <article class="bg-surface rounded-xl border border-line p-5">

              <div class="flex gap-3 items-start">

                <div class="w-8 h-8 rounded-full bg-accent/10 text-accent flex items-center justify-center font-semibold text-[13px] shrink-0">
                  <?= $index + 1 ?>
                </div>

                <div>

                  <h3 class="font-semibold text-[14px] text-ink">
                    <?= e($policy['title']) ?>
                  </h3>

                  <p class="text-[13px] text-muted leading-6 mt-1.5">
                    <?= e($policy['description']) ?>
                  </p>

                </div>

              </div>

            </article>

          <?php endif; ?>

        <?php endforeach; ?>

      </div>

    </section>

    </div>

  </section>


  <!-- ================= FOOTER INFO ================= -->

  <footer class="bg-brand rounded-xl p-6">

    <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

      <div>

        <div class="font-display font-bold text-white text-[16px]">
          <?= e($company['name']) ?>
        </div>

        <?php if (!empty($company['address'])): ?>
          <div class="text-white/60 text-[12.5px] mt-1">
            <?= e($company['address']) ?>
          </div>
        <?php endif; ?>

      </div>


      <div class="flex flex-wrap gap-3">

        <?php if (!empty($company['phone'])): ?>
          <a
            href="tel:<?= e($company['phone']) ?>"
            class="text-white/75 hover:text-white text-[12.5px]"
          >
            Hotline
          </a>
        <?php endif; ?>

        <?php if (!empty($company['email'])): ?>
          <a
            href="mailto:<?= e($company['email']) ?>"
            class="text-white/75 hover:text-white text-[12.5px]"
          >
            Email
          </a>
        <?php endif; ?>

        <a
          href="/about"
          class="text-white/75 hover:text-white text-[12.5px]"
        >
          Giới thiệu
        </a>

      </div>

    </div>

  </footer>

</div>