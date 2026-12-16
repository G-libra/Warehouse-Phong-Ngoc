<?php
/** @var array $items */

$adjustItemsJson = json_encode(
    $items,
    JSON_UNESCAPED_UNICODE
    | JSON_UNESCAPED_SLASHES
    | JSON_HEX_TAG
    | JSON_HEX_AMP
    | JSON_HEX_APOS
    | JSON_HEX_QUOT
);
?>

<div
  id="adjustPage"
  data-items="<?= e($adjustItemsJson ?: '[]') ?>"
  class="max-w-5xl"
>
  <a
    href="/inventory"
    class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1"
  >
    ← Quay lại kho hàng
  </a>

  <div class="bg-surface rounded-lg border border-line p-6">

    <div class="flex items-center justify-between mb-5">
      <div>
        <h3 class="font-semibold text-[15px] text-ink">
          Kiểm kê kho
        </h3>

        <p class="text-[13px] text-muted">
          Nhập số lượng thực tế đếm được, hệ thống tự tính chênh lệch so với sổ sách.
        </p>
      </div>

      <input
        id="adjustSearch"
        type="text"
        placeholder="Tìm sản phẩm..."
        autocomplete="off"
        class="h-10 px-3 rounded-md border border-line text-[13.5px] outline-none focus:border-accent w-64"
      >
    </div>

    <label
      for="adjustNote"
      class="block text-[13px] font-medium mb-1.5"
    >
      Ghi chú kiểm kê
    </label>

    <input
      id="adjustNote"
      type="text"
      placeholder="Kiểm kê số lượng hàng hoá giữa thực tế và hệ thống!!!"
      class="w-full h-10 px-3 mb-5 rounded-md border border-line text-[14px] outline-none focus:border-accent"
    >

    <div class="overflow-x-auto">
      <table class="w-full text-[13.5px] mb-5">
        <thead>
          <tr class="bg-[#F0F2F1] text-muted text-left">
            <th class="px-3 py-2 font-semibold">
              Sản phẩm
            </th>

            <th class="px-3 py-2 font-semibold w-32 text-right">
              Sổ sách
            </th>

            <th class="px-3 py-2 font-semibold w-36 text-right">
              Thực tế
            </th>

            <th class="px-3 py-2 font-semibold w-32 text-right">
              Chênh lệch
            </th>
          </tr>
        </thead>

        <tbody id="adjustTableBody"></tbody>
      </table>
    </div>

    <div
      class="flex items-center justify-between border-t border-line pt-4"
    >
      <div class="text-[13.5px] text-muted">
        <span id="adjustChangedCount">0</span>
        sản phẩm có chênh lệch sẽ được ghi nhận
      </div>

      <button
        id="btnSubmitAdjust"
        type="button"
        disabled
        class="h-11 px-6 rounded-md bg-warn hover:opacity-90 disabled:opacity-40 text-white text-[14px] font-semibold"
      >
        Xác nhận kiểm kê
      </button>
    </div>

  </div>
</div>

<script
  type="module"
  src="/assets/js/inventory.js"
></script>