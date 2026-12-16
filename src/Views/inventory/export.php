<?php /** @var array $products */ ?>

<div id="exportStockPage" class="max-w-4xl">

  <a
    href="/inventory"
    class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1"
  >
    ← Quay lại kho hàng
  </a>

  <div class="bg-surface rounded-lg border border-line p-6">

    <div class="grid md:grid-cols-2 gap-4 mb-5">

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Lý do xuất kho
        </label>

        <select
          id="exportReason"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none"
        >
          <option value="transfer">Chuyển kho</option>
          <option value="damage">Hủy hàng / hư hỏng</option>
          <option value="other">Khác</option>
        </select>
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">
          Ghi chú
        </label>

        <input
          id="exportNote"
          type="text"
          class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent"
        >
      </div>

    </div>

    <label class="block text-[13px] font-medium mb-1.5">
      Quét mã vạch hoặc tìm sản phẩm
    </label>

    <div class="relative mb-5">

      <input
        id="exportProductSearch"
        type="text"
        autocomplete="off"
        placeholder="Quét mã vạch hoặc nhập tên / SKU..."
        autofocus
        class="w-full h-11 px-3.5 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"
      >

      <div
        id="exportProductSuggestions"
        class="hidden absolute z-20 mt-1 w-full bg-white border border-line rounded-md shadow-lg max-h-64 overflow-y-auto"
      ></div>

    </div>

    <table class="w-full text-[13.5px] mb-5">

      <thead>
        <tr class="bg-[#F0F2F1] text-muted text-left">
          <th class="px-3 py-2 font-semibold">
            Sản phẩm
          </th>

          <th class="px-3 py-2 font-semibold w-24">
            Tồn kho
          </th>

          <th class="px-3 py-2 font-semibold w-28">
            SL xuất
          </th>

          <th class="px-3 py-2 w-10"></th>
        </tr>
      </thead>

      <tbody id="exportItemsBody">
        <tr>
          <td
            colspan="4"
            class="px-3 py-8 text-center text-muted"
          >
            Chưa có sản phẩm nào được thêm
          </td>
        </tr>
      </tbody>

    </table>

    <div class="flex justify-end border-t border-line pt-4">

      <button
        type="button"
        id="btnSubmitExport"
        disabled
        class="h-11 px-6 rounded-md bg-bad hover:opacity-90 disabled:opacity-40 text-white text-[14px] font-semibold"
      >
        Xác nhận xuất kho
      </button>

    </div>

  </div>

</div>

<script type="module" src="/assets/js/inventory.js"></script>
