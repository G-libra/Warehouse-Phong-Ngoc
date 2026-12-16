import api from './api.js';

// ---------------------------------------------------------------------
// Shared across every page that uses layouts/app.php.
// Page-specific logic imports `toast` / `confirmDelete` / `confirmAction`
// from here instead of re-implementing SweetAlert2 boilerplate.
// ---------------------------------------------------------------------

export function toast(icon, title) {
  Swal.fire({
    icon,
    title,
    timer: 2400,
    showConfirmButton: false,
    toast: true,
    position: 'top-end',
  });
}

export async function confirmDelete(
  message = 'Bạn có chắc muốn xóa? Hành động này không thể hoàn tác.'
) {
  const result = await Swal.fire({
    icon: 'warning',
    title: 'Xác nhận xóa',
    text: message,
    showCancelButton: true,
    confirmButtonText: 'Xóa',
    cancelButtonText: 'Hủy',
    confirmButtonColor: '#C23B22',
  });

  return result.isConfirmed;
}

export async function confirmAction(
  title,
  message,
  confirmText = 'Xác nhận'
) {
  const result = await Swal.fire({
    icon: 'question',
    title,
    text: message,
    showCancelButton: true,
    confirmButtonText: confirmText,
    cancelButtonText: 'Hủy',
    confirmButtonColor: '#1F4B43',
  });

  return result.isConfirmed;
}

export const DT_VI = {
  search: 'Tìm kiếm:',
  lengthMenu: 'Hiện _MENU_ dòng',
  info: 'Đang xem _START_–_END_ / _TOTAL_ dòng',
  infoEmpty: 'Không có dữ liệu',
  infoFiltered: '(lọc từ _MAX_ dòng)',
  zeroRecords: 'Không tìm thấy kết quả phù hợp',
  paginate: {
    first: '«',
    last: '»',
    next: '›',
    previous: '‹',
  },
};

// ---------------------------------------------------------------------
// Generic delete button
// Example:
// <button
//   data-delete-url="/api/products/5"
//   data-delete-label="sản phẩm này"
// >
//   Xóa
// </button>
// ---------------------------------------------------------------------

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('[data-delete-url]');

  if (!btn) {
    return;
  }

  e.preventDefault();

  // Prevent double-click / duplicate DELETE requests.
  if (btn.dataset.deleting === '1') {
    return;
  }

  const label = btn.dataset.deleteLabel || 'mục này';

  const ok = await confirmDelete(
    `Bạn có chắc muốn xóa ${label}? Hành động này không thể hoàn tác.`
  );

  if (!ok) {
    return;
  }

  // Lock the button before sending the request.
  btn.dataset.deleting = '1';
  btn.disabled = true;
  btn.classList.add('opacity-50', 'pointer-events-none');

  try {
    const result = await api.del(btn.dataset.deleteUrl);

    console.log('[DELETE] success:', result);

    toast('success', 'Đã xóa thành công');

    const row = btn.closest('tr');

    if (
      row &&
      window.jQuery &&
      window.jQuery.fn &&
      window.jQuery.fn.dataTable &&
      jQuery.fn.dataTable.isDataTable(row.closest('table'))
    ) {
      jQuery(row.closest('table'))
        .DataTable()
        .row(row)
        .remove()
        .draw();
    } else {
      setTimeout(() => {
        window.location.reload();
      }, 700);
    }
  } catch (err) {
    console.error('[DELETE] error:', err);
    console.error('[DELETE] status:', err.status);
    console.error('[DELETE] data:', err.data);

    // Unlock button if deletion failed.
    btn.dataset.deleting = '0';
    btn.disabled = false;
    btn.classList.remove('opacity-50', 'pointer-events-none');

    Swal.fire({
      icon: 'error',
      title: 'Không thể xóa',
      text: err.message || 'Có lỗi xảy ra.',
    });
  }
});

window.toast = toast;
window.confirmDelete = confirmDelete;
window.confirmAction = confirmAction;