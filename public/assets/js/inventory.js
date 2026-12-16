import api from './api.js';
import { toast, DT_VI, confirmAction } from './app.js';

function formatMoney(v) {
  return new Intl.NumberFormat('vi-VN').format(Number(v || 0)) + ' ₫';
}

// ================= Inventory index: stock table =================
const stockTable = document.getElementById('stockTable');

if (stockTable) {
  const dt = new DataTable(stockTable, {
    language: DT_VI,
    pageLength: 15,
    order: [[2, 'asc']],

    // Không dùng search/length mặc định của DataTables
    layout: {
      topStart: null,
      topEnd: null,
      bottomStart: null,
      bottomEnd: 'paging',
    },

    columns: [
      {
        data: 'image_url',
        orderable: false,
        render: (v) => v
          ? `<img src="${v}" class="w-9 h-9 rounded object-cover border border-line">`
          : `<div class="w-9 h-9 rounded bg-bg border border-line"></div>`
      },
      {
        data: 'sku',
        render: (v) =>
          `<span class="tabular text-[12.5px] text-muted">${v ?? ''}</span>`
      },
      {
        data: 'name',
        render: (v) =>
          `<span class="font-medium">${v ?? ''}</span>`
      },
      {
        data: 'location',
        render: (v) =>
          v || '<span class="text-muted">—</span>'
      },
      {
        data: null,
        render: (r) => {
          const quantity = Number(r.quantity || 0);
          const minStock = Number(r.min_stock || 0);
          const low = quantity < minStock;

          return `
            <span class="tabular ${low ? 'text-bad font-semibold' : ''}">
              ${quantity}
            </span>
            ${low
              ? '<span class="text-[11px] text-bad ml-1">Chú ý số lượng hàng </span>'
              : ''}
          `;
        }
      },
      {
        data: null,
        render: (r) =>
          `<span class="tabular text-muted">
            ${Number(r.min_stock || 0)} – ${Number(r.max_stock || 0)}
          </span>`
      },
    ],
  });

    let inventoryRows = [];

  function normalizeInventorySearch(value) {
    return String(value ?? '')
      .trim()
      .toLowerCase();
  }

  function renderInventoryRows() {
    const search =
      normalizeInventorySearch(
        document.getElementById('stockSearch')?.value
      );

    let rows = inventoryRows;

    if (search) {
      rows = inventoryRows.filter((row) => {
        const name =
          normalizeInventorySearch(row.name);

        const sku =
          normalizeInventorySearch(row.sku);

        return (
          name.includes(search)
          || sku.includes(search)
        );
      });
    }

    dt.clear();
    dt.rows.add(rows);
    dt.draw();
  }

  async function loadInventory() {
    try {
      /*
       * Lấy toàn bộ tồn kho một lần.
       * Thanh tìm kiếm sẽ lọc ngay trên dữ liệu đã tải,
       * không phải request API mỗi lần gõ.
       */
      const result = await api.get(
        '/api/inventory'
      );

      inventoryRows =
        Array.isArray(result)
          ? result
          : [];

      renderInventoryRows();

    } catch (error) {
      console.error(
        '[INVENTORY] Load error:',
        error
      );

      inventoryRows = [];

      dt.clear();
      dt.draw();

      toast(
        'error',
        error.message
        || 'Không thể tải tồn kho.'
      );
    }
  }

  document
    .getElementById('stockSearch')
    ?.addEventListener('input', () => {
      renderInventoryRows();
    });

  loadInventory();
}

// ================= Inventory index: movements history table =================
const movementsTable = document.getElementById('movementsTable');

if (movementsTable) {
  const dt = new DataTable(movementsTable, {
    language: DT_VI,
    pageLength: 15,
    order: [[0, 'desc']],

    layout: {
      topStart: null,
      topEnd: null,
      bottomStart: null,
      bottomEnd: 'paging',
    },

    columns: [
      {
        data: 'created_at',
        render: (v) => {
          if (!v) return '—';

          const date = new Date(v);

          return Number.isNaN(date.getTime())
            ? v
            : date.toLocaleString('vi-VN');
        }
      },
      {
        data: null,
        render: (r) =>
          `${r.product_name || '—'}
           <span class="text-muted">(${r.sku || ''})</span>`
      },
      {
        data: 'type',
        render: (v) => ({
          IN:
            '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-ok/10 text-ok">Nhập</span>',
          OUT:
            '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-bad/10 text-bad">Xuất</span>',
          ADJUST:
            '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-warn/10 text-warn">Kiểm kê</span>',
        }[v] || v || '—')
      },
      {
        data: null,
        render: (r) => {
          const qty = Number(r.quantity || 0);

          if (r.type === 'OUT') {
            return `<span class="tabular text-bad">-${qty}</span>`;
          }

          if (r.type === 'ADJUST') {
            return `<span class="tabular text-warn">${qty}</span>`;
          }

          return `<span class="tabular text-ok">+${qty}</span>`;
        }
      },
      {
        data: 'ref_code',
        render: (v) => v || '—'
      },
      {
        data: 'note',
        render: (v) =>
          v
            ? `<span class="text-[12.5px]">${v}</span>`
            : '—'
      },
      {
        data: 'user_name',
        render: (v) => v || '—'
      },
    ],
  });

  async function loadMovements() {
    const params = new URLSearchParams({
      from: document.getElementById('filterFrom')?.value || '',
      to: document.getElementById('filterTo')?.value || '',
      type: document.getElementById('filterType')?.value || '',
      search: document.getElementById('movementSearch')?.value.trim() || '',
      page: '1',
      per_page: '500',
    });

    try {
      const result = await api.get(
        '/api/stock-movements?' + params.toString()
      );

      const rows = Array.isArray(result?.data)
        ? result.data
        : [];

      dt.clear();
      dt.rows.add(rows);
      dt.draw();

    } catch (error) {
      console.error('[MOVEMENTS] Load error:', error);

      toast(
        'error',
        error.message || 'Không thể tải lịch sử nhập/xuất kho.'
      );

      dt.clear();
      dt.draw();
    }
  }

  document
    .getElementById('btnFilterMovements')
    ?.addEventListener('click', loadMovements);

  let movementSearchTimer;

  document
    .getElementById('movementSearch')
    ?.addEventListener('input', () => {
      clearTimeout(movementSearchTimer);

      movementSearchTimer = setTimeout(() => {
        loadMovements();
      }, 300);
    });

  loadMovements();
}
// ================= Import / Export forms =================

const importStockPage = document.getElementById('importStockPage');

if (importStockPage) {
  const searchInput = document.getElementById('importProductSearch');
  const suggestionsBox = document.getElementById('importProductSuggestions');
  const itemsBody = document.getElementById('importItemsBody');
  const emptyRow = document.getElementById('importEmptyRow');
  const totalEl = document.getElementById('importTotal');
  const submitBtn = document.getElementById('btnSubmitImport');

  const newProductModal = document.getElementById('newImportProductModal');
  const newProductForm = document.getElementById('newImportProductForm');
  const newImportImage = document.getElementById('newImportImage');
  const newImportImagePreview = document.getElementById('newImportImagePreview');
  const newImportImagePreviewWrap = document.getElementById('newImportImagePreviewWrap');
  newImportImage?.addEventListener('change', () => {
    const file = newImportImage.files?.[0];

    if (!file) {
      if (newImportImagePreview) {
        newImportImagePreview.src = '';
      }

      newImportImagePreviewWrap?.classList.add('hidden');
      return;
    }

    if (!file.type.startsWith('image/')) {
      toast('error', 'Vui lòng chọn file ảnh hợp lệ.');

      newImportImage.value = '';
      newImportImagePreviewWrap?.classList.add('hidden');

      return;
    }

    if (newImportImagePreview) {
      newImportImagePreview.src = URL.createObjectURL(file);
    }

    newImportImagePreviewWrap?.classList.remove('hidden');
  });

  const btnNewProduct = document.getElementById('btnNewImportProduct');
  const btnCloseNewProduct = document.getElementById('btnCloseNewImportProduct');
  const btnCancelNewProduct = document.getElementById('btnCancelNewImportProduct');

  let items = [];
  let searchTimer = null;

  // ---------------------------------------------------------
  // Select2
  // ---------------------------------------------------------

  if (
    window.jQuery &&
    typeof window.jQuery.fn.select2 === 'function'
  ) {
    window.jQuery('.js-select2').select2({
      width: '100%',
      placeholder: 'Chọn...',
      allowClear: true,
    });
  }

  // ---------------------------------------------------------
  // Helpers
  // ---------------------------------------------------------

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char]));
  }

  function normalizeText(value) {
    return String(value ?? '').trim().toLowerCase();
  }

  function calculateTotal() {
    return items.reduce((sum, item) => {
      return sum +
        Number(item.quantity || 0) *
        Number(item.unit_cost || 0);
    }, 0);
  }

  function updateTotal() {
    if (totalEl) {
      totalEl.textContent = formatMoney(calculateTotal());
    }

    if (submitBtn) {
      submitBtn.disabled = items.length === 0;
    }
  }

  // ---------------------------------------------------------
  // Render import items
  // ---------------------------------------------------------

  function renderItems() {
    if (!itemsBody) return;

    if (!items.length) {
      itemsBody.innerHTML = `
        <tr id="importEmptyRow">
          <td colspan="5"
              class="px-4 py-10 text-center text-muted">
            Chưa có sản phẩm nào trong phiếu nhập.
          </td>
        </tr>
      `;

      updateTotal();
      return;
    }

    itemsBody.innerHTML = items.map((item, index) => {
      const quantity = Number(item.quantity || 0);
      const unitCost = Number(item.unit_cost || 0);
      const amount = quantity * unitCost;

      return `
        <tr class="border-t border-line">

          <td class="px-4 py-3">
            <div class="font-medium text-ink">
              ${escapeHtml(item.name)}
            </div>

            <div class="text-[11.5px] text-muted mt-0.5">
              ${item.sku
                ? `SKU: ${escapeHtml(item.sku)}`
                : 'Sản phẩm mới'}
              ${item.barcode
                ? ` · Barcode: ${escapeHtml(item.barcode)}`
                : ''}
            </div>
          </td>

          <td class="px-4 py-3">
            <input
              type="number"
              min="1"
              value="${quantity}"
              data-import-qty="${index}"
              class="w-24 h-9 px-2 rounded-md border border-line text-[13px]"
            >
          </td>

          <td class="px-4 py-3">
            <input
              type="number"
              min="0"
              step="500"
              value="${unitCost}"
              data-import-cost="${index}"
              class="w-32 h-9 px-2 rounded-md border border-line text-[13px]"
            >
          </td>

          <td class="px-4 py-3 text-right tabular font-medium">
            ${formatMoney(amount)}
          </td>

          <td class="px-4 py-3 text-right">
            <button
              type="button"
              data-remove-import="${index}"
              class="text-bad hover:underline text-[12.5px]"
            >
              Xóa
            </button>
          </td>

        </tr>
      `;
    }).join('');

    updateTotal();
  }

  // ---------------------------------------------------------
  // Add existing product
  // ---------------------------------------------------------

  function addExistingProduct(product) {
    const id = Number(product.id);

    if (!id) return;

    const existing = items.find(
      item => Number(item.product_id) === id
    );

    if (existing) {
      existing.quantity += 1;

      if (!existing.unit_cost) {
        existing.unit_cost = Number(
          product.cost_price || 0
        );
      }
    } else {
      items.push({
        product_id: id,
        name: product.name || '',
        sku: product.sku || '',
        barcode: product.barcode || '',
        quantity: 1,
        unit_cost: Number(product.cost_price || 0),
      });
    }

    renderItems();

    if (searchInput) {
      searchInput.value = '';
      searchInput.focus();
    }

    hideSuggestions();
  }

  // ---------------------------------------------------------
  // Search existing products
  // ---------------------------------------------------------

  async function searchProducts() {
    const keyword = searchInput?.value.trim() || '';

    if (keyword.length < 1) {
      hideSuggestions();
      return;
    }

    try {
      const result = await api.get(
        '/api/products?' +
        new URLSearchParams({
          search: keyword,
          per_page: '20',
        }).toString()
      );

      const products = Array.isArray(result?.data)
        ? result.data
        : [];

      renderSuggestions(products);

    } catch (error) {
      console.error(
        '[IMPORT] Không tìm được sản phẩm:',
        error
      );

      hideSuggestions();
    }
  }

  function renderSuggestions(products) {
    if (!suggestionsBox) return;

    if (!products.length) {
      suggestionsBox.innerHTML = `
        <div class="px-4 py-3 text-[13px] text-muted">
          Không tìm thấy sản phẩm.
        </div>
      `;

      suggestionsBox.classList.remove('hidden');
      return;
    }

    suggestionsBox.innerHTML = products.map(product => `
      <button
        type="button"
        data-import-product-id="${product.id}"
        class="w-full text-left px-4 py-3 hover:bg-bg border-b border-line last:border-b-0"
      >
        <div class="font-medium text-[13.5px]">
          ${escapeHtml(product.name)}
        </div>

        <div class="text-[11.5px] text-muted mt-0.5">
          SKU: ${escapeHtml(product.sku || '—')}
          · Barcode: ${escapeHtml(product.barcode || '—')}
          · Tồn: ${Number(product.quantity || 0)}
        </div>
      </button>
    `).join('');

    suggestionsBox.classList.remove('hidden');
  }

  function hideSuggestions() {
    suggestionsBox?.classList.add('hidden');
  }

  // ---------------------------------------------------------
  // Click product suggestion
  // ---------------------------------------------------------

  suggestionsBox?.addEventListener('click', async (event) => {
    const button = event.target.closest(
      '[data-import-product-id]'
    );

    if (!button) return;

    const id = Number(
      button.dataset.importProductId
    );

    if (!id) return;

    try {
      const product = await api.get(
        '/api/products/' + id
      );

      addExistingProduct(product);

    } catch (error) {
      toast(
        'error',
        error.message || 'Không thể lấy thông tin sản phẩm.'
      );
    }
  });

  // ---------------------------------------------------------
  // Search input
  // ---------------------------------------------------------

  searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(
      searchProducts,
      250
    );
  });

  searchInput?.addEventListener('keydown', async (event) => {
    if (event.key !== 'Enter') return;

    event.preventDefault();

    const keyword = searchInput.value.trim();

    if (!keyword) return;

    try {
      const result = await api.get(
        '/api/products?' +
        new URLSearchParams({
          search: keyword,
          per_page: '20',
        }).toString()
      );

      const products = Array.isArray(result?.data)
        ? result.data
        : [];

      /*
       * Nếu barcode/SKU chính xác chỉ trả về một sản phẩm,
       * Enter sẽ thêm thẳng vào phiếu.
       */
      const exact = products.find(product =>
        normalizeText(product.barcode) === normalizeText(keyword) ||
        normalizeText(product.sku) === normalizeText(keyword)
      );

      if (exact) {
        addExistingProduct(exact);
        return;
      }

      if (products.length === 1) {
        addExistingProduct(products[0]);
      }

    } catch (error) {
      toast(
        'error',
        error.message || 'Không thể tìm sản phẩm.'
      );
    }
  });

  // ---------------------------------------------------------
  // Remove item
  // ---------------------------------------------------------

  itemsBody?.addEventListener('click', (event) => {
    const button = event.target.closest(
      '[data-remove-import]'
    );

    if (!button) return;

    const index = Number(
      button.dataset.removeImport
    );

    if (!Number.isInteger(index)) return;

    items.splice(index, 1);
    renderItems();
  });

  // ---------------------------------------------------------
  // Quantity / cost change
  // ---------------------------------------------------------

  itemsBody?.addEventListener('input', (event) => {
    const qtyInput = event.target.closest(
      '[data-import-qty]'
    );

    if (qtyInput) {
      const index = Number(
        qtyInput.dataset.importQty
      );

      items[index].quantity = Math.max(
        1,
        Number(qtyInput.value || 1)
      );

      renderItems();
      return;
    }

    const costInput = event.target.closest(
      '[data-import-cost]'
    );

    if (costInput) {
      const index = Number(
        costInput.dataset.importCost
      );

      items[index].unit_cost = Math.max(
        0,
        Number(costInput.value || 0)
      );

      renderItems();
    }
  });

  // New product modal
  

  function openNewProductModal() {
    if (!newProductModal) return;

    newProductModal.classList.remove('hidden');
    newProductModal.classList.add('flex');

    newProductForm
      ?.querySelector('[name="name"]')
      ?.focus();
  }

  function closeNewProductModal() {
    if (!newProductModal) return;

    newProductModal.classList.add('hidden');
    newProductModal.classList.remove('flex');
  }

  btnNewProduct?.addEventListener(
    'click',
    openNewProductModal
  );

  btnCloseNewProduct?.addEventListener(
    'click',
    closeNewProductModal
  );

  btnCancelNewProduct?.addEventListener(
    'click',
    closeNewProductModal
  );

 
  // Create new product -> add to current import receipt
  
  newProductForm?.addEventListener(
    'submit',
    (event) => {
      event.preventDefault();

      const formData = new FormData(
        newProductForm
      );
      

      const name = String(
        formData.get('name') || ''
      ).trim();

      const unit = String(
        formData.get('unit') || 'cái'
      ).trim();

      const sku = String(
        formData.get('sku') || ''
      ).trim();

      const barcode = String(
        formData.get('barcode') || ''
      ).trim();

      const categoryId = String(
        formData.get('category_id') || ''
      );

      const supplierId = String(
        formData.get('supplier_id') || ''
      );

      const costPrice = Number(
        formData.get('cost_price') || 0
      );

      const sellPrice = Number(
        formData.get('sell_price') || 0
      );

      const quantity = Number(
        formData.get('quantity') || 0
      );

      const location = String(
        formData.get('location') || ''
      ).trim();

      const minStock = Number(
        formData.get('min_stock') || 0
      );

      const maxStock = Number(
        formData.get('max_stock') || 0
      );

      const description = String(
        formData.get('description') || ''
      );
      const imageFile = formData.get('image');

      const image =
        imageFile instanceof File && imageFile.size > 0
          ? imageFile
          : null;

      if (!name) {
        toast('error', 'Vui lòng nhập tên sản phẩm.');
        return;
      }

      if (quantity <= 0) {
        toast(
          'error',
          'Số lượng nhập phải lớn hơn 0.'
        );
        return;
      }

      if (costPrice < 0 || sellPrice < 0) {
        toast(
          'error',
          'Giá sản phẩm không hợp lệ.'
        );
        return;
      }

      /*
       * Sản phẩm mới chưa có product_id.
       *
       * Backend /api/inventory/import sẽ tạo
       * products + inventory + stock_movements
       * trong cùng transaction.
       */
      items.push({
        product_id: 0,

        is_new: true,

        name,
        unit,
        sku,
        barcode,

        image,


        category_id: categoryId
          ? Number(categoryId)
          : null,

        supplier_id: supplierId
          ? Number(supplierId)
          : null,

        cost_price: costPrice,
        sell_price: sellPrice,

        quantity,

        unit_cost: costPrice,

        location,

        min_stock: minStock,
        max_stock: maxStock,

        description,
      });

      renderItems();

      newProductForm.reset();

      const unitInput =
        newProductForm.querySelector(
          '[name="unit"]'
        );
      if (newImportImagePreview) {
          newImportImagePreview.src = '';
        }

          newImportImagePreviewWrap?.classList.add('hidden');

      if (unitInput) {
          unitInput.value = 'cái';
        }

      const quantityInput =
        newProductForm.querySelector(
          '[name="quantity"]'
        );

      if (quantityInput) {
        quantityInput.value = '1';
      }

      closeNewProductModal();

      toast(
        'success',
        'Đã thêm sản phẩm mới vào phiếu nhập.'
      );
    }
  );

  // ---------------------------------------------------------
  // Submit import receipt
  // ---------------------------------------------------------

  submitBtn?.addEventListener(
    'click',
    async () => {
      if (!items.length) {
        toast(
          'error',
          'Vui lòng thêm ít nhất một sản phẩm.'
        );
        return;
      }

      const invalid = items.find(item =>
        Number(item.quantity || 0) <= 0
      );

      if (invalid) {
        toast(
          'error',
          `Số lượng của "${invalid.name}" không hợp lệ.`
        );
        return;
      }

      const supplierId =
        document.getElementById(
          'supplierSelect'
        )?.value || '';

      const note =
        document.getElementById(
          'importNote'
        )?.value.trim() || '';

      const formData = new FormData();

      formData.append(
        'supplier_id',
        supplierId ? String(Number(supplierId)) : ''
      );

      formData.append('note', note);

      const payloadItems = items.map((item, index) => {
        if (
          item.is_new &&
          item.image instanceof File &&
          item.image.size > 0
        ) {
          formData.append(
            `image_${index}`,
            item.image
          );
        }

        return {
          product_id: Number(item.product_id || 0),

          is_new: !!item.is_new,

          name: item.name || '',
          sku: item.sku || '',
          barcode: item.barcode || '',
          unit: item.unit || 'cái',

          category_id:
            item.category_id || null,

          supplier_id:
            item.supplier_id ||
            (supplierId
              ? Number(supplierId)
              : null),

          cost_price:
            Number(item.cost_price || 0),

          sell_price:
            Number(item.sell_price || 0),

          quantity:
            Number(item.quantity || 0),

          unit_cost:
            Number(item.unit_cost || 0),

          location:
            item.location || '',

          min_stock:
            Number(item.min_stock || 0),

          max_stock:
            Number(item.max_stock || 0),

          description:
            item.description || '',

          image_key:
            item.is_new &&
            item.image instanceof File &&
            item.image.size > 0
              ? `image_${index}`
              : null,
        };
      });

      formData.append(
        'items',
        JSON.stringify(payloadItems)
      );

      const originalText =
        submitBtn.textContent;

      submitBtn.disabled = true;
      submitBtn.textContent =
        'Đang nhập kho...';

      try {
        const result = await api.upload(
          '/api/inventory/import',
          formData
        );

        toast(
          'success',
          result.message ||
          `Nhập kho thành công (${result.ref_code || ''})`
        );

        setTimeout(() => {
          window.location.href =
            '/inventory';
        }, 700);

      } catch (error) {
        submitBtn.disabled = false;
        submitBtn.textContent =
          originalText;

        Swal.fire({
          icon: 'error',
          title: 'Không thể nhập kho',
          text: error.message ||
            'Đã xảy ra lỗi khi nhập kho.',
        });
      }
    }
  );

  // ---------------------------------------------------------
  // Click outside suggestions
  // ---------------------------------------------------------

  document.addEventListener('click', (event) => {
    if (
      !importStockPage.contains(event.target)
    ) {
      return;
    }

    if (
      searchInput &&
      !searchInput.contains(event.target) &&
      suggestionsBox &&
      !suggestionsBox.contains(event.target)
    ) {
      hideSuggestions();
    }
  });

  renderItems();
}
// ================= Export stock form =================

const exportStockPage = document.getElementById('exportStockPage');

if (exportStockPage) {
  const searchInput = document.getElementById('exportProductSearch');
  const suggestionsBox = document.getElementById('exportProductSuggestions');
  const itemsBody = document.getElementById('exportItemsBody');
  const submitBtn = document.getElementById('btnSubmitExport');

  const reasonInput = document.getElementById('exportReason');
  const noteInput = document.getElementById('exportNote');

  let items = [];
  let searchTimer = null;

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[char]));
  }

  function hideSuggestions() {
    suggestionsBox?.classList.add('hidden');
  }

  function renderItems() {
    if (!itemsBody) return;

    if (!items.length) {
      itemsBody.innerHTML = `
        <tr>
          <td
            colspan="3"
            class="px-4 py-10 text-center text-muted"
          >
            Chưa có sản phẩm nào được thêm
          </td>
        </tr>
      `;

      if (submitBtn) {
        submitBtn.disabled = true;
      }

      return;
    }

    itemsBody.innerHTML = items.map((item, index) => {
      const available = Number(item.available || 0);
      const quantity = Number(item.quantity || 1);

      return `
        <tr class="border-t border-line">

          <td class="px-4 py-3">
            <div class="font-medium text-ink">
              ${escapeHtml(item.name)}
            </div>

            <div class="text-[11.5px] text-muted mt-0.5">
              SKU: ${escapeHtml(item.sku || '—')}
              · Barcode: ${escapeHtml(item.barcode || '—')}
            </div>
          </td>

          <td class="px-4 py-3">
            <span class="tabular">
              ${available}
            </span>
          </td>

          <td class="px-4 py-3">
            <div class="flex items-center gap-2">
              <input
                type="number"
                min="1"
                max="${available}"
                value="${quantity}"
                data-export-qty="${index}"
                class="w-24 h-9 px-2 rounded-md border border-line text-[13px]"
              >

              <button
                type="button"
                data-remove-export="${index}"
                class="text-bad hover:underline text-[12.5px]"
              >
                Xóa
              </button>
            </div>
          </td>

        </tr>
      `;
    }).join('');

    submitBtn.disabled = false;
  }

  function addProduct(product) {
    const id = Number(product.id);

    if (!id) return;

    const available = Number(product.quantity || 0);

    if (available <= 0) {
      toast(
        'error',
        `"${product.name}" hiện không còn hàng trong kho.`
      );
      return;
    }

    const existing = items.find(
      item => Number(item.product_id) === id
    );

    if (existing) {
      if (existing.quantity < existing.available) {
        existing.quantity += 1;
      } else {
        toast(
          'error',
          `"${product.name}" chỉ còn ${existing.available}.`
        );
      }
    } else {
      items.push({
        product_id: id,
        name: product.name || '',
        sku: product.sku || '',
        barcode: product.barcode || '',
        available,
        quantity: 1,
      });
    }

    renderItems();

    if (searchInput) {
      searchInput.value = '';
      searchInput.focus();
    }

    hideSuggestions();
  }

  async function searchProducts() {
    const keyword = searchInput?.value.trim() || '';

    if (keyword.length < 1) {
      hideSuggestions();
      return;
    }

    try {
      const result = await api.get(
        '/api/pos/products?search=' +
        encodeURIComponent(keyword)
      );

      const products = Array.isArray(result)
        ? result
        : [];

      if (!suggestionsBox) return;

      if (!products.length) {
        suggestionsBox.innerHTML = `
          <div class="px-4 py-3 text-[13px] text-muted">
            Không tìm thấy sản phẩm.
          </div>
        `;

        suggestionsBox.classList.remove('hidden');
        return;
      }

      suggestionsBox.innerHTML = products
        .filter(product => Number(product.quantity || 0) > 0)
        .slice(0, 8)
        .map(product => `
          <button
            type="button"
            data-export-product-id="${product.id}"
            class="w-full text-left px-4 py-3
                   hover:bg-bg border-b border-line
                   last:border-b-0"
          >
            <div class="font-medium text-[13.5px]">
              ${escapeHtml(product.name)}
            </div>

            <div class="text-[11.5px] text-muted mt-0.5">
              SKU: ${escapeHtml(product.sku || '—')}
              · Barcode: ${escapeHtml(product.barcode || '—')}
              · Tồn: ${Number(product.quantity || 0)}
            </div>
          </button>
        `)
        .join('');

      if (!suggestionsBox.innerHTML) {
        suggestionsBox.innerHTML = `
          <div class="px-4 py-3 text-[13px] text-muted">
            Không có sản phẩm còn tồn kho.
          </div>
        `;
      }

      suggestionsBox.classList.remove('hidden');

    } catch (error) {
      console.error(
        '[EXPORT] Không tìm được sản phẩm:',
        error
      );

      suggestionsBox?.classList.add('hidden');

      toast(
        'error',
        error.message || 'Không thể tìm sản phẩm.'
      );
    }
  }

  // Click suggestion
  suggestionsBox?.addEventListener('click', async (event) => {
    const button = event.target.closest(
      '[data-export-product-id]'
    );

    if (!button) return;

    const id = Number(
      button.dataset.exportProductId
    );

    if (!id) return;

    try {
      const product = await api.get(
        '/api/products/' + id
      );

      addProduct(product);

    } catch (error) {
      toast(
        'error',
        error.message || 'Không thể lấy thông tin sản phẩm.'
      );
    }
  });

  // Search realtime
  searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(
      searchProducts,
      250
    );
  });

  // Barcode / SKU / Enter
  searchInput?.addEventListener('keydown', async (event) => {
    if (event.key !== 'Enter') return;

    event.preventDefault();

    const keyword = searchInput.value.trim();

    if (!keyword) return;

    try {
      const result = await api.get(
        '/api/pos/products?search=' +
        encodeURIComponent(keyword)
      );

      const products = Array.isArray(result)
        ? result
        : [];

      const exact = products.find(product =>
        String(product.barcode || '').trim() === keyword ||
        String(product.sku || '').trim() === keyword
      );

      if (exact) {
        addProduct(exact);
        return;
      }

      if (products.length === 1) {
        addProduct(products[0]);
      }

    } catch (error) {
      toast(
        'error',
        error.message || 'Không thể tìm sản phẩm.'
      );
    }
  });

  // Remove product
  itemsBody?.addEventListener('click', (event) => {
    const button = event.target.closest(
      '[data-remove-export]'
    );

    if (!button) return;

    const index = Number(
      button.dataset.removeExport
    );

    if (!Number.isInteger(index)) return;

    items.splice(index, 1);

    renderItems();
  });

  // Quantity
  itemsBody?.addEventListener('input', (event) => {
    const input = event.target.closest(
      '[data-export-qty]'
    );

    if (!input) return;

    const index = Number(
      input.dataset.exportQty
    );

    if (!items[index]) return;

    const available = Number(
      items[index].available || 0
    );

    let quantity = Number(
      input.value || 1
    );

    quantity = Math.max(
      1,
      Math.min(quantity, available)
    );

    items[index].quantity = quantity;

    if (Number(input.value) !== quantity) {
      input.value = quantity;
    }
  });

  // Submit export
  submitBtn?.addEventListener('click', async () => {
    if (!items.length) {
      toast(
        'error',
        'Vui lòng thêm ít nhất một sản phẩm.'
      );
      return;
    }

    const invalid = items.find(item =>
      item.quantity <= 0 ||
      item.quantity > item.available
    );

    if (invalid) {
      toast(
        'error',
        `"${invalid.name}" không đủ tồn kho.`
      );
      return;
    }

    const reason =
      reasonInput?.value || 'other';

    const note =
      noteInput?.value.trim() || '';

    const ok = await confirmAction(
      'Xác nhận xuất kho?',
      `${items.length} sản phẩm sẽ được xuất khỏi kho.`,
      'Xác nhận'
    );

    if (!ok) return;

    const originalText =
      submitBtn.textContent;

    submitBtn.disabled = true;
    submitBtn.textContent =
      'Đang xuất kho...';

    try {
      const result = await api.post(
        '/api/inventory/export',
        {
          reason,
          note,
          items: items.map(item => ({
            product_id: Number(item.product_id),
            quantity: Number(item.quantity),
          })),
        }
      );

      toast(
        'success',
        result.message ||
        `Xuất kho thành công (${result.ref_code || ''})`
      );

      setTimeout(() => {
        window.location.href =
          '/inventory';
      }, 700);

    } catch (error) {
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;

      Swal.fire({
        icon: 'error',
        title: 'Không thể xuất kho',
        text: error.message ||
          'Đã xảy ra lỗi khi xuất kho.',
      });
    }
  });

  // Click outside
  document.addEventListener('click', (event) => {
    if (!exportStockPage.contains(event.target)) {
      return;
    }

    if (
      searchInput &&
      !searchInput.contains(event.target) &&
      suggestionsBox &&
      !suggestionsBox.contains(event.target)
    ) {
      hideSuggestions();
    }
  });

  renderItems();
}

// ================= Adjust (kiểm kê) =================

const adjustPage =
  document.getElementById('adjustPage');

if (adjustPage) {
  const searchInput =
    document.getElementById('adjustSearch');

  const noteInput =
    document.getElementById('adjustNote');

  const tableBody =
    document.getElementById('adjustTableBody');

  const changedCountEl =
    document.getElementById('adjustChangedCount');

  const submitButton =
    document.getElementById('btnSubmitAdjust');

  let items = [];

  /*
   * ==========================================================
   * Load dữ liệu sản phẩm từ HTML
   * ==========================================================
   */
  try {
    const rawItems =
      adjustPage.dataset.items || '[]';

    const parsed =
      JSON.parse(rawItems);

    items = Array.isArray(parsed)
      ? parsed.map((item) => ({
          product_id:
            Number(item.product_id || 0),

          name:
            String(item.name || ''),

          sku:
            String(item.sku || ''),

          system_quantity:
            Number(item.quantity || 0),

          counted_quantity:
            Number(item.quantity || 0),
        }))
      : [];

  } catch (error) {
    console.error(
      '[ADJUST] Cannot parse inventory data:',
      error
    );

    items = [];

    toast(
      'error',
      'Không thể tải dữ liệu kiểm kê.'
    );
  }

  /*
   * ==========================================================
   * Helpers
   * ==========================================================
   */

  function escapeHtml(value) {
    return String(value ?? '')
      .replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
      }[char]));
  }

  function normalizeText(value) {
    return String(value ?? '')
      .trim()
      .toLowerCase();
  }

  function getDelta(item) {
    return (
      Number(item.counted_quantity)
      - Number(item.system_quantity)
    );
  }

  function getChangedItems() {
    return items.filter(
      (item) =>
        getDelta(item) !== 0
    );
  }

  /*
   * ==========================================================
   * Render
   * ==========================================================
   */

  function renderRows() {
    if (!tableBody) {
      return;
    }

    const query =
      normalizeText(
        searchInput?.value
      );

    const filteredItems =
      query
        ? items.filter((item) => {
            const name =
              normalizeText(item.name);

            const sku =
              normalizeText(item.sku);

            return (
              name.includes(query)
              || sku.includes(query)
            );
          })
        : items;

    if (!filteredItems.length) {
      tableBody.innerHTML = `
        <tr>
          <td
            colspan="4"
            class="px-3 py-10 text-center text-muted"
          >
            Không tìm thấy sản phẩm phù hợp.
          </td>
        </tr>
      `;

      updateSummary();
      return;
    }

    tableBody.innerHTML =
      filteredItems.map((item) => {
        const delta =
          getDelta(item);

        let deltaClass =
          'text-muted';

        if (delta > 0) {
          deltaClass = 'text-ok';
        } else if (delta < 0) {
          deltaClass = 'text-bad';
        }

        const deltaText =
          delta > 0
            ? `+${delta}`
            : String(delta);

        return `
          <tr class="border-b border-[#EDEFEE]">
            <td class="px-3 py-2">
              <div class="font-medium text-ink">
                ${escapeHtml(item.name)}
              </div>

              <div class="text-[12px] text-muted">
                ${escapeHtml(item.sku)}
              </div>
            </td>

            <td
              class="px-3 py-2 text-right tabular text-muted"
            >
              ${Number(item.system_quantity)}
            </td>

            <td class="px-3 py-2 text-right">
              <input
                type="number"
                min="0"
                step="1"
                value="${Number(item.counted_quantity)}"
                data-adjust-product-id="${Number(item.product_id)}"
                class="w-24 h-9 px-2 rounded border border-line text-[13.5px] text-right tabular"
              >
            </td>

            <td
              class="px-3 py-2 text-right tabular font-semibold ${deltaClass}"
              data-adjust-delta="${Number(item.product_id)}"
            >
              ${deltaText}
            </td>
          </tr>
        `;
      }).join('');

    updateSummary();
  }

  /*
   * ==========================================================
   * Summary
   * ==========================================================
   */

  function updateSummary() {
    const changed =
      getChangedItems();

    if (changedCountEl) {
      changedCountEl.textContent =
        String(changed.length);
    }

    if (submitButton) {
      submitButton.disabled =
        changed.length === 0;
    }
  }

  /*
   * ==========================================================
   * Thay đổi số lượng thực tế
   * ==========================================================
   */

  tableBody?.addEventListener(
    'input',
    (event) => {
      const input =
        event.target.closest(
          '[data-adjust-product-id]'
        );

      if (!input) {
        return;
      }

      const productId =
        Number(
          input.dataset.adjustProductId
        );

      let counted =
        Number(input.value);

      /*
       * Không cho số âm.
       */
      if (!Number.isFinite(counted) || counted < 0) {
        counted = 0;
        input.value = '0';
      }

      /*
       * Kiểm kê chỉ nhận số nguyên.
       */
      counted =
        Math.floor(counted);

      input.value =
        String(counted);

      const item =
        items.find(
          (row) =>
            Number(row.product_id)
            === productId
        );

      if (!item) {
        return;
      }

      item.counted_quantity =
        counted;

      const delta =
        getDelta(item);

      const deltaEl =
        tableBody.querySelector(
          `[data-adjust-delta="${productId}"]`
        );

      if (deltaEl) {
        deltaEl.textContent =
          delta > 0
            ? `+${delta}`
            : String(delta);

        deltaEl.classList.remove(
          'text-ok',
          'text-bad',
          'text-muted'
        );

        deltaEl.classList.add(
          delta > 0
            ? 'text-ok'
            : delta < 0
              ? 'text-bad'
              : 'text-muted'
        );
      }

      updateSummary();
    }
  );

  /*
   * ==========================================================
   * Tìm kiếm sản phẩm
   * ==========================================================
   */

  searchInput?.addEventListener(
    'input',
    () => {
      renderRows();
    }
  );

  /*
   * ==========================================================
   * Xác nhận kiểm kê
   * ==========================================================
   */

  submitButton?.addEventListener(
    'click',
    async () => {
      const changed =
        getChangedItems();

      if (!changed.length) {
        return;
      }

      const confirmed =
        await confirmAction(
          'Xác nhận kiểm kê?',
          `${changed.length} sản phẩm có chênh lệch sẽ được ghi nhận vào hệ thống.`,
          'Xác nhận'
        );

      if (!confirmed) {
        return;
      }

      /*
       * Chặn double click.
       */
      submitButton.disabled = true;

      const originalText =
        submitButton.textContent;

      submitButton.textContent =
        'Đang lưu...';

      try {
        const result =
          await api.post(
            '/api/inventory/adjust',
            {
              note:
                noteInput?.value.trim()
                || '',

              items:
                changed.map((item) => ({
                  product_id:
                    Number(item.product_id),

                  counted_quantity:
                    Number(item.counted_quantity),
                })),
            }
          );

        console.log(
          '[ADJUST] Success:',
          result
        );

        toast(
          'success',
          `Đã ghi nhận kiểm kê (${result.ref_code})`
        );

        /*
         * Chuyển về trang Kho hàng
         * sau khi backend commit thành công.
         */
        setTimeout(() => {
          window.location.href =
            '/inventory';
        }, 700);

      } catch (error) {
        console.error(
          '[ADJUST] Save error:',
          error
        );

        submitButton.disabled =
          false;

        submitButton.textContent =
          originalText;

        Swal.fire({
          icon: 'error',
          title: 'Không thể lưu kiểm kê',
          text:
            error?.message
            || 'Đã xảy ra lỗi khi ghi nhận kiểm kê.'
        });
      }
    }
  );

  /*
   * Render lần đầu.
   */
  renderRows();
}

