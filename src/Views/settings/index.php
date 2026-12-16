<?php /** @var array $settings */ ?>

<div class="max-w-2xl">
  <form id="settingsForm" class="bg-surface rounded-lg border border-line p-6 space-y-5">

    <!-- ================= THÔNG TIN CỬA HÀNG ================= -->

    <h3 class="font-semibold text-[15px] text-ink">
      Thông tin cửa hàng
    </h3>

    <div class="flex items-center gap-4">
      <img
        id="logoPreview"
        src="<?= e($settings['shop_logo'] ?? '') ?>"
        class="w-16 h-16 rounded-md border border-line object-cover <?= empty($settings['shop_logo']) ? 'hidden' : '' ?>"
      >

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Logo cửa hàng
        </label>

        <input
          type="file"
          name="logo"
          id="logoInput"
          accept="image/jpeg,image/png,image/webp"
          class="text-[13.5px]"
        >
      </div>
    </div>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Tên cửa hàng
      </label>

      <input
        name="shop_name"
        value="<?= e($settings['shop_name'] ?? '') ?>"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >
    </div>


    <div class="grid md:grid-cols-2 gap-4">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Điện thoại
        </label>

        <input
          name="shop_phone"
          value="<?= e($settings['shop_phone'] ?? '') ?>"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Email
        </label>

        <input
          name="shop_email"
          value="<?= e($settings['shop_email'] ?? '') ?>"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>

    </div>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Địa chỉ
      </label>

      <input
        name="shop_address"
        value="<?= e($settings['shop_address'] ?? '') ?>"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >
    </div>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Mã số thuế
      </label>

      <input
        name="shop_tax_code"
        value="<?= e($settings['shop_tax_code'] ?? '') ?>"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >
    </div>


    <!-- ================= WEBSITE KHÁCH HÀNG ================= -->

    <div class="pt-4 border-t border-line">

      <h3 class="font-semibold text-[15px] text-ink">
        Thông tin trong các pages của acc khách hàng
      </h3>

      <p class="text-[12.5px] text-muted mt-1 mb-4">
        Các thông tin dưới đây sẽ hiển thị ở trang Giới thiệu và Liên hệ
        dành cho khách hàng.
      </p>


      <div class="space-y-4">

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Mô tả / giới thiệu công ty
          </label>

          <textarea
            name="company_description"
            rows="5"
            placeholder="Giới thiệu ngắn về công ty, lĩnh vực hoạt động và dịch vụ dành cho khách hàng..."
            class="w-full px-3 py-2 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          ><?= e($settings['company_description'] ?? '') ?></textarea>
        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Địa chỉ hiển thị trên website
          </label>

          <input
            name="company_address"
            value="<?= e($settings['company_address'] ?? '') ?>"
            placeholder="Ví dụ: 168 Lý Thường Kiệt, Quận 10, TP.HCM"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >
        </div>


        <div class="grid md:grid-cols-2 gap-4">

          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Hotline
            </label>

            <input
              name="company_phone"
              type="tel"
              maxlength="30"
              value="<?= e($settings['company_phone'] ?? '') ?>"
              placeholder="Số điện thoại hotline"
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >
          </div>


          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Email liên hệ
            </label>

            <input
              name="company_email"
              type="email"
              maxlength="120"
              value="<?= e($settings['company_email'] ?? '') ?>"
              placeholder="email@congty.vn"
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >
          </div>

        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Liên kết Zalo
          </label>

          <input
            name="company_zalo"
            type="url"
            value="<?= e($settings['company_zalo'] ?? '') ?>"
            placeholder="https://zalo.me/..."
            class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          >

          <p class="text-[11.5px] text-muted mt-1">
            Ví dụ: https://zalo.me/0123456789
          </p>
        </div>


        <div class="grid md:grid-cols-2 gap-4">

          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Link Google Maps
            </label>

            <input
              name="company_map_url"
              type="url"
              value="<?= e($settings['company_map_url'] ?? '') ?>"
              placeholder="https://maps.google.com/..."
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >

            <p class="text-[11.5px] text-muted mt-1">
              Dùng cho nút “Mở vị trí trên bản đồ”.
            </p>
          </div>


          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Link nhúng Google Maps
            </label>

            <input
              name="company_map_embed"
              type="url"
              value="<?= e($settings['company_map_embed'] ?? '') ?>"
              placeholder="https://www.google.com/maps/embed?..."
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >

            <p class="text-[11.5px] text-muted mt-1">
              Dùng để hiển thị bản đồ trực tiếp trên trang Liên hệ.
            </p>
          </div>

        </div>


        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Thời gian làm việc
          </label>

          <textarea
            name="company_working_hours"
            rows="3"
            placeholder="Ví dụ: Thứ 2 - Thứ 7: 08:00 - 17:30&#10;Chủ nhật: Nghỉ"
            class="w-full px-3 py-2 rounded-md border border-line text-[14px] outline-none focus:border-accent"
          ><?= e($settings['company_working_hours'] ?? '') ?></textarea>
        </div>


        <div class="grid md:grid-cols-2 gap-4">

          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Facebook
            </label>

            <input
              name="company_facebook"
              type="url"
              value="<?= e($settings['company_facebook'] ?? '') ?>"
              placeholder="https://facebook.com/..."
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >
          </div>


          <div>
            <label class="block text-[13px] font-medium mb-1.5">
              Instagram
            </label>

            <input
              name="company_instagram"
              type="url"
              value="<?= e($settings['company_instagram'] ?? '') ?>"
              placeholder="https://instagram.com/..."
              class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
            >
          </div>

        </div>

      </div>

    </div>


    <!-- ================= NGÂN HÀNG ================= -->

    <h3 class="font-semibold text-[15px] text-ink pt-3 border-t border-line">
      Tài khoản nhận chuyển khoản
    </h3>


    <div class="grid md:grid-cols-2 gap-4">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Tên ngân hàng
        </label>

        <input
          name="bank_name"
          value="<?= e($settings['bank_name'] ?? '') ?>"
          placeholder="VD: Ngân hàng TMCP Quân Đội"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>


      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Mã BIN ngân hàng
        </label>

        <input
          name="bank_bin"
          value="<?= e($settings['bank_bin'] ?? '') ?>"
          placeholder="VD: 970422"
          maxlength="6"
          inputmode="numeric"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >

        <p class="text-[11.5px] text-muted mt-1">
          Dùng mã BIN VietQR của ngân hàng.
        </p>
      </div>

    </div>


    <div class="grid md:grid-cols-2 gap-4">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Số tài khoản
        </label>

        <input
          name="bank_account_number"
          value="<?= e($settings['bank_account_number'] ?? '') ?>"
          placeholder="Nhập số tài khoản nhận tiền"
          maxlength="19"
          inputmode="numeric"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>


      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Tên chủ tài khoản
        </label>

        <input
          name="bank_account_name"
          value="<?= e($settings['bank_account_name'] ?? '') ?>"
          placeholder="VD: CONG TY TNHH PHONG NGOC"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] uppercase outline-none focus:border-accent"
        >
      </div>

    </div>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Tiền tố nội dung chuyển khoản
      </label>

      <input
        name="bank_transfer_note_prefix"
        value="<?= e($settings['bank_transfer_note_prefix'] ?? 'THANHTOAN') ?>"
        placeholder="VD: THANHTOAN"
        maxlength="20"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      >

      <p class="text-[11.5px] text-muted mt-1">
        Hệ thống sẽ tự nối mã tham chiếu giao dịch vào phía sau.
      </p>
    </div>


    <!-- ================= HÓA ĐƠN ================= -->

    <h3 class="font-semibold text-[15px] text-ink pt-3 border-t border-line">
      Cấu hình hóa đơn
    </h3>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Nội dung chân hóa đơn
      </label>

      <textarea
        name="invoice_footer"
        rows="2"
        class="w-full px-3 py-2 rounded-md border border-line text-[14px] outline-none focus:border-accent"
      ><?= e($settings['invoice_footer'] ?? '') ?></textarea>
    </div>


    <div>
      <label class="block text-[13px] font-medium mb-1.5">
        Khổ giấy in
      </label>

      <select
        name="invoice_paper_size"
        class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none"
      >
        <option
          value="K80"
          <?= ($settings['invoice_paper_size'] ?? '') === 'K80' ? 'selected' : '' ?>
        >
          Máy in nhiệt K80
        </option>

        <option
          value="A5"
          <?= ($settings['invoice_paper_size'] ?? '') === 'A5' ? 'selected' : '' ?>
        >
          Giấy A5
        </option>
      </select>
    </div>


    <!-- ================= SAVE ================= -->

    <div class="flex justify-end pt-2 border-t border-line">

      <button
        type="submit"
        class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold"
      >
        Lưu cài đặt
      </button>

    </div>

  </form>
</div>


<script type="module">
  import api from '/assets/js/api.js';
  import { toast } from '/assets/js/app.js';

  document
    .getElementById('logoInput')
    ?.addEventListener('change', (e) => {
      const file = e.target.files[0];

      if (!file) {
        return;
      }

      const preview =
        document.getElementById('logoPreview');

      if (!preview) {
        return;
      }

      preview.src =
        URL.createObjectURL(file);

      preview.classList.remove('hidden');
    });


  document
    .getElementById('settingsForm')
    ?.addEventListener(
      'submit',
      async (e) => {
        e.preventDefault();

        const formData =
          new FormData(e.target);

        try {
          await api.upload(
            '/api/settings',
            formData
          );

          toast(
            'success',
            'Đã lưu cài đặt'
          );

        } catch (err) {
          toast(
            'error',
            err.message
              || 'Không thể lưu cài đặt'
          );
        }
      }
    );
</script>