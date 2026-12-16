<?php
/** @var array $product */
/** @var array $categories */
/** @var array $suppliers */
$barcodeValue = $product['barcode'] ?: $product['sku'];
?>
<div class="max-w-3xl">
  <a href="/products" class="text-[13px] text-muted hover:text-ink mb-4 inline-flex items-center gap-1">← Quay lại danh sách</a>

  <form id="productForm" data-product-id="<?= $product['id'] ?>" class="bg-surface rounded-lg border border-line p-6 space-y-5">
    <div class="grid md:grid-cols-2 gap-5">
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Tên sản phẩm *</label>
        <input name="name" required value="<?= e($product['name']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Đơn vị tính *</label>
        <input name="unit" required value="<?= e($product['unit']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">Mã SKU</label>
        <input name="sku" value="<?= e($product['sku']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Mã vạch (Barcode)</label>
        <input name="barcode" id="barcodeInput" value="<?= e($product['barcode']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">Danh mục</label>
        <select name="category_id" class="js-select2 w-full" data-placeholder="Chọn danh mục">
          <option value=""></option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Nhà cung cấp</label>
        <select name="supplier_id" class="js-select2 w-full" data-placeholder="Chọn nhà cung cấp">
          <option value=""></option>
          <?php foreach ($suppliers as $s): ?>
            <option value="<?= $s['id'] ?>" <?= $s['id'] == $product['supplier_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">Giá vốn (₫) *</label>
        <input name="cost_price" type="number" min="0" step="500" required value="<?= (int) $product['cost_price'] ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Giá bán (₫) *</label>
        <input name="sell_price" type="number" min="0" step="500" required value="<?= (int) $product['sell_price'] ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">Tồn kho hiện tại</label>
        <input disabled value="<?= (int) $product['quantity'] ?> <?= e($product['unit']) ?>" class="w-full h-10 px-3 rounded-md border border-line bg-bg text-muted text-[14px]">
        <p class="text-[11.5px] text-muted mt-1">Sửa tồn kho qua màn hình <a href="/inventory/adjust" class="text-accent hover:underline">Kiểm kê</a>.</p>
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Vị trí kho</label>
        <input name="location" value="<?= e($product['location']) ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>

      <div>
        <label class="block text-[13px] font-medium mb-1.5">Định mức tối thiểu</label>
        <input name="min_stock" type="number" min="0" value="<?= (int) $product['min_stock'] ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Định mức tối đa</label>
        <input name="max_stock" type="number" min="0" value="<?= (int) $product['max_stock'] ?>" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
      </div>
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Trạng thái</label>
        <select name="status" class="w-full h-10 px-3 rounded-md border border-line text-[14px] outline-none">
          <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Đang bán</option>
          <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Ngừng bán</option>
        </select>
      </div>
    </div>

    <div>
      <label class="block text-[13px] font-medium mb-1.5">Mô tả</label>
      <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-md border border-line text-[14px] outline-none focus:border-accent focus:ring-2 focus:ring-accent/20"><?= e($product['description']) ?></textarea>
    </div>

    <div class="grid md:grid-cols-2 gap-5">
      <div>
        <label class="block text-[13px] font-medium mb-1.5">Ảnh sản phẩm</label>
        <div class="flex items-center gap-4">
          <img id="imagePreview" src="<?= e($product['image_url'] ?: '') ?>" class="w-20 h-20 rounded-md border border-line object-cover <?= $product['image_url'] ? '' : 'hidden' ?>">
          <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp" class="text-[13.5px]">
        </div>
      </div>
      <div class="no-print">
        <label class="block text-[13px] font-medium mb-1.5">Nhãn mã vạch</label>
        <div class="flex items-center gap-3 border border-line rounded-md p-3">
          <img id="barcodePreview" src="/products/barcode/<?= e(rawurlencode($barcodeValue)) ?>" class="h-14" alt="barcode">
          <button type="button" onclick="window.print()" class="text-[12.5px] font-medium text-accent hover:underline">In nhãn</button>
        </div>
      </div>
    </div>

    <div class="flex justify-end gap-3 pt-2 border-t border-line">
      <a href="/products" class="h-10 px-4 flex items-center rounded-md border border-line text-[13.5px]">Hủy</a>
      <button type="submit" class="h-10 px-5 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold">Lưu thay đổi</button>
    </div>
  </form>
</div>

<script type="module" src="/assets/js/product.js"></script>
