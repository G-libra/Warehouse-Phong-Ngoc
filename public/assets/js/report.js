// Shared by reports/revenue.php, reports/profit.php, reports/top-products.php.
// The filter form is a plain GET form (server re-renders the chart/table),
// so this just keeps the Excel/PDF export links in sync with whatever
// filters are currently selected, and lets the form submit normally.

export function initReportFilters({ base }) {
  const form = document.getElementById('reportFilterForm');
  const excelLink = document.getElementById('exportExcel');
  const pdfLink = document.getElementById('exportPdf');
  if (!form) return;

  function currentQuery() {
    return new URLSearchParams(new FormData(form)).toString();
  }

  function syncExportLinks() {
    const qs = currentQuery();
    if (excelLink) excelLink.href = `${base}/export/excel?${qs}`;
    if (pdfLink) pdfLink.href = `${base}/export/pdf?${qs}`;
  }

  form.addEventListener('change', syncExportLinks);
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    window.location.href = `${base}?${currentQuery()}`;
  });

  syncExportLinks();
}
