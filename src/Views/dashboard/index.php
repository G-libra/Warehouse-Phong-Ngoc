<?php
/** @var array $kpi */
/** @var array $revenueSeries */
/** @var array $topProducts */
/** @var array $recentOrders */
/** @var array $lowStockItems */
?>

<!-- ================= KPI ROW ================= -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-surface rounded-lg border border-line p-5">
    <div class="text-[13px] text-muted mb-1">Doanh thu hôm nay</div>
    <div class="font-display font-extrabold text-[26px] text-ink tabular">
      <?= money($kpi['revenue_today']) ?>
    </div>
  </div>

  <div class="bg-surface rounded-lg border border-line p-5">
    <div class="text-[13px] text-muted mb-1">Đơn hàng hôm nay</div>
    <div class="font-display font-extrabold text-[26px] text-ink tabular">
      <?= (int) $kpi['orders_today'] ?>
    </div>
  </div>

  <div class="bg-surface rounded-lg border border-line p-5">
    <div class="text-[13px] text-muted mb-1">Tổng sản phẩm</div>
    <div class="font-display font-extrabold text-[26px] text-ink tabular">
      <?= (int) $kpi['total_products'] ?>
    </div>
  </div>

  <div
    class="bg-surface rounded-lg border <?= $kpi['low_stock_count'] > 0 ? 'border-bad/30 bg-bad/5' : 'border-line' ?> p-5"
  >
    <div
      class="text-[13px] <?= $kpi['low_stock_count'] > 0 ? 'text-bad' : 'text-muted' ?> mb-1"
    >
      Chú ý số lượng hàng
    </div>

    <div
      class="font-display font-extrabold text-[26px] tabular <?= $kpi['low_stock_count'] > 0 ? 'text-bad' : 'text-ink' ?>"
    >
      <?= (int) $kpi['low_stock_count'] ?>
    </div>
  </div>
</div>


<div class="grid lg:grid-cols-3 gap-6">

  <!-- ================= CHARTS ================= -->
  <div class="lg:col-span-2 space-y-6">

    <!-- Revenue -->
    <div class="bg-surface rounded-lg border border-line p-5">

      <h3 class="font-semibold text-[14px] text-ink mb-4">
        Doanh thu 7 ngày gần nhất
      </h3>

      <div class="relative w-full h-[280px]">
        <canvas id="revenueChart"></canvas>
      </div>

    </div>


    <!-- Top products -->
    <div class="bg-surface rounded-lg border border-line p-5">

      <h3 class="font-semibold text-[14px] text-ink mb-4">
        Top 5 sản phẩm bán chạy tháng này
      </h3>

      <div class="relative w-full h-[320px]">
        <canvas id="topProductsChart"></canvas>
      </div>

    </div>


    <!-- Recent orders -->
    <div class="bg-surface rounded-lg border border-line overflow-hidden">

      <div class="px-5 py-4 border-b border-line flex items-center justify-between">
        <h3 class="font-semibold text-[14px] text-ink">
          10 đơn hàng gần nhất
        </h3>

        <a
          href="/orders"
          class="text-[13px] text-accent font-medium hover:underline"
        >
          Xem tất cả →
        </a>
      </div>

      <table class="w-full text-[13px]">

        <thead>
          <tr class="bg-[#F0F2F1] text-muted text-left">

            <th class="px-5 py-2.5 font-semibold">
              Mã đơn
            </th>

            <th class="px-5 py-2.5 font-semibold">
              Khách hàng
            </th>

            <th class="px-5 py-2.5 font-semibold">
              Trạng thái
            </th>

            <th class="px-5 py-2.5 font-semibold text-right">
              Tổng tiền
            </th>

          </tr>
        </thead>

        <tbody>

        <?php foreach ($recentOrders as $o): ?>

          <tr class="border-b border-[#EDEFEE] hover:bg-[#FAFBFA]">

            <td class="px-5 py-2.5">
              <a
                href="/orders/<?= (int) $o['id'] ?>"
                class="text-accent font-medium hover:underline"
              >
                <?= e($o['code']) ?>
              </a>
            </td>

            <td class="px-5 py-2.5">
              <?= e($o['customer_name'] ?? 'Khách hàng') ?>
            </td>

            <td class="px-5 py-2.5">
              <?= order_status_badge($o['status']) ?>
            </td>

            <td class="px-5 py-2.5 text-right tabular">
              <?= money($o['total']) ?>
            </td>

          </tr>

        <?php endforeach; ?>


        <?php if (empty($recentOrders)): ?>

          <tr>
            <td
              colspan="4"
              class="px-5 py-6 text-center text-muted"
            >
              Chưa có đơn hàng nào
            </td>
          </tr>

        <?php endif; ?>

        </tbody>
      </table>

    </div>

  </div>


  <!-- ================= LOW STOCK ================= -->
  <div class="bg-surface rounded-lg border border-line overflow-hidden self-start">

    <div class="px-5 py-4 border-b border-line flex items-center justify-between">

      <h3 class="font-semibold text-[14px] text-ink">
        Chú ý số lượng hàng
      </h3>

      <a
        href="/inventory"
        class="text-[13px] text-accent font-medium hover:underline"
      >
        Xem kho →
      </a>

    </div>


    <ul class="divide-y divide-[#EDEFEE]">

      <?php foreach ($lowStockItems as $item): ?>

        <li class="px-5 py-3 flex items-center justify-between gap-3">

          <div class="min-w-0">

            <div class="text-[13.5px] font-medium text-ink truncate">
              <?= e($item['name']) ?>
            </div>

            <div class="text-[12px] text-muted">
              Còn
              <span class="text-bad font-semibold tabular">
                <?= (int) $item['quantity'] ?>
              </span>
              /
              tối thiểu
              <?= (int) $item['min_stock'] ?>
            </div>

          </div>

          <a
            href="/inventory/import"
            class="shrink-0 text-[12px] font-semibold text-accent border border-accent/30 rounded-md px-2.5 py-1.5 hover:bg-accent/5"
          >
            Nhập kho
          </a>

        </li>

      <?php endforeach; ?>


      <?php if (empty($lowStockItems)): ?>

        <li class="px-5 py-6 text-center text-muted text-[13px]">
          Không có sản phẩm nào cần chú ý số lượng hàng
        </li>

      <?php endif; ?>

    </ul>

  </div>

</div>


<!-- ================= CHART.JS ================= -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>


<script>
  const revenueSeries = <?= json_encode(
      $revenueSeries,
      JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
  ) ?>;

  const topProducts = <?= json_encode(
      $topProducts,
      JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
  ) ?>;


  /*
   * ==========================================================
   * REVENUE CHART
   * ==========================================================
   */

  const revenueCanvas =
    document.getElementById('revenueChart');

  if (revenueCanvas && typeof Chart !== 'undefined') {

    new Chart(revenueCanvas, {

      type: 'line',

      data: {

        labels: revenueSeries.map(
          item => {

            const date = new Date(
              `${item.date}T00:00:00`
            );

            return date.toLocaleDateString(
              'vi-VN',
              {
                day: '2-digit',
                month: '2-digit',
              }
            );
          }
        ),

        datasets: [

          {
            label: 'Doanh thu',

            data: revenueSeries.map(
              item => Number(item.revenue || 0)
            ),

            borderColor: '#C2571B',

            backgroundColor:
              'rgba(194,87,27,0.08)',

            tension: 0.35,

            fill: true,

            pointRadius: 4,

            pointHoverRadius: 6,

            borderWidth: 2,
          },

        ],

      },

      options: {

        responsive: true,

        maintainAspectRatio: false,

        interaction: {
          intersect: false,
          mode: 'index',
        },

        plugins: {

          legend: {
            display: false,
          },

          tooltip: {
            callbacks: {
              label: context =>
                ' ' + Number(
                  context.parsed.y || 0
                ).toLocaleString('vi-VN') + ' ₫',
            },
          },

        },

        scales: {

          x: {
            grid: {
              display: false,
            },
          },

          y: {

            beginAtZero: true,

            ticks: {

              callback: value =>
                Number(value).toLocaleString('vi-VN'),

            },

          },

        },

      },

    });

  }


  /*
   * ==========================================================
   * TOP PRODUCTS CHART
   * ==========================================================
   */

  const topProductsCanvas =
    document.getElementById('topProductsChart');

  if (
    topProductsCanvas
    && typeof Chart !== 'undefined'
  ) {

    new Chart(topProductsCanvas, {

      type: 'bar',

      data: {

        labels: topProducts.map(
          product => {

            const name =
              product.name || 'Sản phẩm';

            return name.length > 28
              ? name.slice(0, 28) + '…'
              : name;

          }
        ),

        datasets: [

          {
            label: 'Số lượng bán',

            data: topProducts.map(
              product =>
                Number(product.total_qty || 0)
            ),

            backgroundColor: '#1F4B43',

            borderRadius: 4,

            barThickness: 28,

          },

        ],

      },

      options: {

        responsive: true,

        maintainAspectRatio: false,

        indexAxis: 'y',

        plugins: {

          legend: {
            display: false,
          },

          tooltip: {
            callbacks: {
              label: context =>
                ` ${Number(
                  context.parsed.x || 0
                ).toLocaleString('vi-VN')} sản phẩm`,
            },
          },

        },

        scales: {

          x: {
            beginAtZero: true,

            ticks: {
              precision: 0,
            },

          },

          y: {
            grid: {
              display: false,
            },
          },

        },

      },

    });

  }
</script>