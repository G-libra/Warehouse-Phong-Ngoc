<div id="importStockPage" class="max-w-5xl">

  <a href="/inventory"
     class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">
    ← Quay lại kho hàng
  </a>

  <div class="bg-surface rounded-lg border border-line p-6">

    <div class="flex items-center justify-between mb-5">
      <div>
        <h2 class="font-display font-bold text-[20px] text-ink">
          Nhập kho
        </h2>
        <p class="text-[13px] text-muted mt-1">
          Nhập sản phẩm đã có hoặc tạo sản phẩm mới ngay trong phiếu nhập.
        </p>
      </div>
    </div>

    <!-- Nhà cung cấp -->
    <div class="grid md:grid-cols-2 gap-4 mb-5">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Nhà cung cấp
        </label>

        <select
          id="supplierSelect"
          class="js-select2 w-full"
          data-placeholder="Chọn nhà cung cấp"
        >
          <option value=""></option>

          <?php foreach ($suppliers as $s): ?>
            <option value="<?= $s['id'] ?>">
              <?= e($s['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Ghi chú / Số hóa đơn
        </label>

        <input
          id="importNote"
          type="text"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px]
                 outline-none focus:border-accent"
          placeholder="VD: Hóa đơn NCC 00125"
        >
      </div>

    </div>

    <!-- Tìm sản phẩm -->
    <div class="mb-5">

      <label class="block text-[13px] font-medium mb-1.5">
        Sản phẩm
      </label>

      <div class="relative">

        <input
          id="importProductSearch"
          type="text"
          autocomplete="off"
          placeholder="Quét barcode hoặc nhập tên / SKU..."
          class="w-full h-11 px-3.5 rounded-md border border-line
                 text-[14px] outline-none focus:border-accent
                 focus:ring-2 focus:ring-accent/20"
        >

        <div
          id="importProductSuggestions"
          class="hidden absolute z-30 mt-1 w-full bg-surface
                 border border-line rounded-md shadow-lg
                 max-h-72 overflow-y-auto"
        ></div>

      </div>

      <div class="flex items-center gap-2 mt-2">
        <span class="text-[12px] text-muted">
          Không tìm thấy sản phẩm?
        </span>

        <button
          type="button"
          id="btnNewImportProduct"
          class="text-[12.5px] font-semibold text-accent hover:underline"
        >
          + Tạo sản phẩm mới
        </button>
      </div>

    </div>

    <!-- Danh sách sản phẩm nhập -->
    <div class="border border-line rounded-lg overflow-hidden">

      <table class="w-full text-[13.5px]">

        <thead>
          <tr class="bg-bg text-muted text-left">
            <th class="px-4 py-3 font-semibold">
              Sản phẩm
            </th>

            <th class="px-4 py-3 font-semibold w-32">
              Số lượng
            </th>

            <th class="px-4 py-3 font-semibold w-40">
              Giá nhập
            </th>

            <th class="px-4 py-3 font-semibold w-40 text-right">
              Thành tiền
            </th>

            <th class="px-4 py-3 w-12"></th>
          </tr>
        </thead>

        <tbody id="importItemsBody">

          <tr id="importEmptyRow">
            <td
              colspan="5"
              class="px-4 py-10 text-center text-muted"
            >
              Chưa có sản phẩm nào trong phiếu nhập.
            </td>
          </tr>

        </tbody>

      </table>

    </div>

    <!-- Tổng -->
    <div class="flex items-center justify-between border-t border-line mt-5 pt-5">

      <div>
        <div class="text-[13px] text-muted">
          Tổng giá trị nhập
        </div>

        <div
          id="importTotal"
          class="font-display font-bold text-[20px] text-ink tabular"
        >
          0 ₫
        </div>
      </div>

      <button
        type="button"
        id="btnSubmitImport"
        disabled
        class="h-11 px-6 rounded-md bg-ok text-white
               text-[14px] font-semibold
               disabled:opacity-40 disabled:cursor-not-allowed"
      >
        Xác nhận nhập kho
      </button>

    </div>

  </div>

</div>

<!-- Modal tạo sản phẩm mới -->
<div
  id="newImportProductModal"
  class="hidden fixed inset-0 z-50 bg-black/40 items-center justify-center p-4"
>

  <div class="bg-surface rounded-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">

    <div class="px-6 py-4 border-b border-line flex items-center justify-between">
      <div>
        <h3 class="font-display font-bold text-[18px]">
          Tạo sản phẩm mới
        </h3>

        <p class="text-[12.5px] text-muted mt-1">
          Sản phẩm sẽ được tạo và nhập kho trong cùng một phiếu.
        </p>
      </div>

      <button
        type="button"
        id="btnCloseNewImportProduct"
        class="text-muted hover:text-ink text-xl"
      >
        ×
      </button>
    </div>

    <form id="newImportProductForm" class="p-6 space-y-5">

      <div class="grid md:grid-cols-2 gap-5">

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Tên sản phẩm *
          </label>

          <input
            name="name"
            required
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Đơn vị tính *
          </label>

          <input
            name="unit"
            value="cái"
            required
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            SKU
          </label>

          <input
            name="sku"
            id="newImportSku"
            placeholder="Tự động nếu bỏ trống"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Mã vạch
          </label>

          <input
            name="barcode"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Danh mục
          </label>

          <select
            name="category_id"
            class="js-select2 w-full"
          >
            <option value=""></option>

            <?php foreach ($categories ?? [] as $c): ?>
              <option value="<?= $c['id'] ?>">
                <?= e($c['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Giá vốn *
          </label>

          <input
            name="cost_price"
            type="number"
            min="0"
            step="500"
            required
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Giá bán *
          </label>

          <input
            name="sell_price"
            type="number"
            min="0"
            step="500"
            required
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Số lượng nhập *
          </label>

          <input
            name="quantity"
            type="number"
            min="1"
            required
            value="1"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Vị trí kho
          </label>

          <input
            name="location"
            placeholder="VD: Kho chính - A1-06"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Định mức tối thiểu
          </label>

          <input
            name="min_stock"
            type="number"
            min="0"
            value="0"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

        <div>
          <label class="block text-[13px] font-medium mb-1.5">
            Định mức tối đa
          </label>

          <input
            name="max_stock"
            type="number"
            min="0"
            value="0"
            class="w-full h-10 px-3 rounded-md border border-line text-[14px]"
          >
        </div>

      </div>

      <div>
                <label class="block text-[13px] font-medium mb-1.5">
                  Ảnh sản phẩm
                </label>

                <div class="flex items-start gap-4">
                  <div
                    id="newImportImagePreviewWrap"
                    class="hidden w-24 h-24 rounded-lg border border-line overflow-hidden bg-bg shrink-0"
                  >
                    <img
                      id="newImportImagePreview"
                      src=""
                      alt="Ảnh sản phẩm"
                      class="w-full h-full object-cover"
                    >
                  </div>

                  <div class="flex-1">
                    <input
                      type="file"
                      name="image"
                      id="newImportImage"
                      accept="image/jpeg,image/png,image/webp"
                      class="block w-full text-[13px]"
                    >

                    <p class="text-[11.5px] text-muted mt-1.5">
                      JPG, PNG hoặc WEBP. Tối đa theo cấu hình tải ảnh của hệ thống!
                    </p>
                  </div>
                </div>
              </div>

              <div>
                <label class="block text-[13px] font-medium mb-1.5">
                  Mô tả
                </label>

                <textarea
                  name="description"
                  rows="3"
                  class="w-full px-3 py-2 rounded-md border border-line text-[14px]"
                ></textarea>
              </div>

      <div class="flex justify-end gap-3 border-t border-line pt-4">

        <button
          type="button"
          id="btnCancelNewImportProduct"
          class="h-10 px-4 rounded-md border border-line text-[13.5px]"
        >
          Hủy
        </button>

        <button
          type="submit"
          class="h-10 px-5 rounded-md bg-accent text-white
                 text-[13.5px] font-semibold"
        >
          Thêm vào phiếu nhập
        </button>

      </div>

    </form>

  </div>

</div>

<script type="module" src="/assets/js/inventory.js"></script>