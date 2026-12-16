<?php

declare(strict_types=1);

/**
 * @var array $company
 * @var array $policy
 */
?>

<div class="space-y-6">

  <!-- ================= HEADER ================= -->

  <section class="bg-brand rounded-2xl overflow-hidden">

    <div class="px-6 py-8 md:px-10 md:py-10">

      <div class="text-white/60 text-[12px] font-semibold uppercase tracking-[0.18em] mb-3">
        Thông tin & chính sách
      </div>

      <h1 class="font-display font-extrabold text-[28px] md:text-[34px] text-white">
        <?= e($policy['title']) ?>
      </h1>

      <p class="mt-3 text-white/75 text-[14px] leading-7 max-w-3xl">
        Quy định rõ các phương thức thanh toán mà khách hàng có thể sử dụng khi mua hàng tại
        <?= e($company['name']) ?>, đảm bảo thuận tiện, minh bạch và an toàn cho cả hai bên.
      </p>

    </div>

  </section>


  <!-- ================= PURPOSE ================= -->

  <section class="bg-surface rounded-xl border border-line p-6">

    <div class="flex gap-3 items-start">

      <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
        ✓
      </div>

      <div>

        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
          Mục đích
        </div>

        <p class="text-[14px] text-ink leading-7">
          <?= e($policy['purpose']) ?>
        </p>

      </div>

    </div>

  </section>


  <!-- ================= POLICY CONTENT ================= -->

  <section class="space-y-5">

    <?php foreach ($policy['sections'] as $section): ?>

      <article class="bg-surface rounded-xl border border-line p-6">

        <h2 class="font-display font-bold text-[19px] md:text-[21px] text-ink">
          <?= e($section['title']) ?>
        </h2>

        <?php if (!empty($section['intro'])): ?>

          <p class="text-[13.5px] text-muted leading-7 mt-3">
            <?= e($section['intro']) ?>
          </p>

        <?php endif; ?>


        <?php if (!empty($section['items'])): ?>

          <div class="mt-5 space-y-4">

            <?php foreach ($section['items'] as $item): ?>

              <div class="flex gap-3 items-start">

                <div class="w-7 h-7 rounded-full bg-accent/10 text-accent flex items-center justify-center text-[12px] font-semibold shrink-0 mt-0.5">
                  •
                </div>

                <div class="min-w-0">

                  <?php if (!empty($item['title'])): ?>

                    <div class="text-[14px] font-semibold text-ink leading-6">
                      <?= e($item['title']) ?>
                    </div>

                  <?php endif; ?>

                  <p class="text-[13.5px] text-muted leading-7 <?= !empty($item['title']) ? 'mt-1' : '' ?>">
                    <?= e($item['content']) ?>
                  </p>

                </div>

              </div>

            <?php endforeach; ?>

          </div>

        <?php endif; ?>

      </article>

    <?php endforeach; ?>

  </section>


  <!-- ================= BACK ================= -->

  <section class="bg-surface rounded-xl border border-line p-5">

    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">

      <div>

        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
          Hỗ trợ khách hàng
        </div>

        <p class="text-[13.5px] text-muted leading-6">
          Bạn có thể quay lại trang Liên hệ để xem các chính sách khác của công ty.
        </p>

      </div>

      <a
        href="/contact"
        class="h-10 px-5 rounded-md bg-brand text-white text-[13.5px] font-semibold inline-flex items-center justify-center shrink-0"
      >
        ← Quay lại chính sách
      </a>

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
          href="/contact"
          class="text-white/75 hover:text-white text-[12.5px]"
        >
          Liên hệ
        </a>

      </div>

    </div>

  </footer>

</div>