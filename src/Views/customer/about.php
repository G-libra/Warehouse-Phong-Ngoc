<?php
/** @var array $company */
?>

<div class="space-y-6">

  <!-- ================= HERO ================= -->

  <section class="bg-brand rounded-2xl overflow-hidden">
    <div class="grid lg:grid-cols-2 gap-8 items-center px-6 py-10 md:px-10 md:py-12">

      <div>
        <div class="text-white/60 text-[12px] font-semibold uppercase tracking-[0.18em] mb-3">
          Giới thiệu
        </div>

        <h1 class="font-display font-extrabold text-[28px] md:text-[36px] leading-tight text-white">
          <?= e($company['name']) ?>
        </h1>

        <p class="mt-4 text-white/75 text-[14px] md:text-[15px] leading-7 max-w-xl">
          <?= e($company['description']) ?>
        </p>
      </div>


      <div class="flex justify-center lg:justify-end">
        <div class="w-52 h-52 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center overflow-hidden">

          <?php if (!empty($company['logo'])): ?>

            <img
              src="<?= e($company['logo']) ?>"
              alt="<?= e($company['name']) ?>"
              class="w-full h-full object-contain p-6"
            >

          <?php else: ?>

            <div class="text-white font-display font-extrabold text-5xl">
              PN
            </div>

          <?php endif; ?>

        </div>
      </div>

    </div>
  </section>


  <!-- ================= TỔNG QUAN ================= -->

  <section class="bg-surface rounded-xl border border-line overflow-hidden">

    <div class="px-6 py-5 border-b border-line">
      <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
        Về chúng tôi
      </div>

      <h2 class="font-display font-bold text-[20px] text-ink">
        Đồng hành cùng khách hàng
      </h2>
    </div>


    <div class="p-6">

      <p class="text-[14px] text-muted leading-7">
        <?= e($company['description']) ?>
      </p>

      <?php if (!empty($company['address'])): ?>
        <div class="mt-5 flex gap-3">
          <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
            📍
          </div>

          <div>
            <div class="text-[12px] text-muted">
              Địa chỉ
            </div>

            <div class="text-[14px] font-medium text-ink mt-0.5">
              <?= e($company['address']) ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($company['phone'])): ?>
        <div class="mt-4 flex gap-3">
          <div class="w-9 h-9 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
            ☎
          </div>

          <div>
            <div class="text-[12px] text-muted">
              Điện thoại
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
              class="text-[14px] font-medium text-ink hover:text-accent mt-0.5 inline-block"
            >
              <?= e($company['email']) ?>
            </a>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </section>


  <!-- ================= DỊCH VỤ / QUYỀN LỢI ================= -->

  <section>

    <div class="mb-4">
      <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent mb-1">
        Dịch vụ khách hàng
      </div>

      <h2 class="font-display font-bold text-[20px] text-ink">
        Những gì khách hàng nhận được
      </h2>
    </div>


    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center text-xl mb-4">
          🛒
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Đặt hàng trực tuyến
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Khách hàng có thể xem sản phẩm, chọn số lượng và đặt hàng trực tiếp trên hệ thống.
        </p>
      </div>


      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-xl mb-4">
          📦
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Theo dõi đơn hàng
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Theo dõi lịch sử mua hàng và thông tin từng đơn hàng ngay trong tài khoản cá nhân.
        </p>
      </div>


      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-ok/10 text-ok flex items-center justify-center text-xl mb-4">
          💳
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Thanh toán thuận tiện
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Hỗ trợ quy trình thanh toán trực tuyến theo phương thức được hệ thống cung cấp.
        </p>
      </div>


      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-warn/10 text-warn flex items-center justify-center text-xl mb-4">
          🔎
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Thông tin sản phẩm rõ ràng
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Khách hàng có thể xem sản phẩm, giá bán và tình trạng tồn kho trước khi đặt hàng.
        </p>
      </div>


      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center text-xl mb-4">
          🤝
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Hỗ trợ khách hàng
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Liên hệ công ty để được hỗ trợ về sản phẩm, đơn hàng và các dịch vụ liên quan.
        </p>
      </div>


      <div class="bg-surface rounded-xl border border-line p-5">
        <div class="w-10 h-10 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-xl mb-4">
          🔐
        </div>

        <h3 class="font-semibold text-[15px] text-ink">
          Quản lý tài khoản
        </h3>

        <p class="text-[13px] text-muted leading-6 mt-2">
          Chủ động cập nhật thông tin cá nhân và thay đổi mật khẩu ngay trong tài khoản.
        </p>
      </div>

    </div>
  </section>


  <!-- ================= GIỜ LÀM VIỆC ================= -->

  <?php if (!empty($company['working_hours'])): ?>

    <section class="bg-surface rounded-xl border border-line p-6">

      <div class="flex gap-4 items-start">

        <div class="w-10 h-10 rounded-lg bg-brand/10 text-brand flex items-center justify-center text-xl shrink-0">
          🕒
        </div>

        <div>
          <h2 class="font-semibold text-[15px] text-ink">
            Thời gian làm việc
          </h2>

          <p class="text-[13.5px] text-muted leading-6 mt-1">
            <?= nl2br(e($company['working_hours'])) ?>
          </p>
        </div>

      </div>

    </section>

  <?php endif; ?>


  <!-- ================= CTA ================= -->

  <section class="bg-surface rounded-xl border border-line p-6 md:p-8">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

      <div>
        <div class="font-display font-bold text-[19px] text-ink">
          Bạn cần hỗ trợ?
        </div>

        <p class="text-[13px] text-muted mt-1.5">
          Xem thông tin liên hệ hoặc quay lại cửa hàng để tiếp tục mua sắm.
        </p>
      </div>

      <div class="flex flex-wrap gap-2">

        <a
          href="/contact"
          class="h-10 px-5 rounded-md bg-brand text-white text-[13.5px] font-semibold flex items-center"
        >
          Liên hệ
        </a>

        <a
          href="/"
          class="h-10 px-5 rounded-md border border-line text-[13.5px] font-semibold flex items-center"
        >
          Mua hàng
        </a>

      </div>

    </div>

  </section>

</div>