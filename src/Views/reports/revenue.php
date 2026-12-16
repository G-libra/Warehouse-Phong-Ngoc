<?php
/** @var string $from */
/** @var string $to */
/** @var string $groupBy */
/** @var array $rows */
/** @var array $summary */
/** @var array $paymentBreakdown */
/** @var array $statusBreakdown */

$groupBy = $groupBy ?? 'day';

if (!in_array($groupBy, ['day', 'month'], true)) {
    $groupBy = 'day';
}

$summary = $summary ?? [];

$paymentBreakdown =
    is_array($paymentBreakdown ?? null)
        ? $paymentBreakdown
        : [];

$statusBreakdown =
    is_array($statusBreakdown ?? null)
        ? $statusBreakdown
        : [];

$totalRevenue =
    (float) ($summary['revenue'] ?? 0);

$paidOrders =
    (int) ($summary['paid_orders'] ?? 0);

$averageOrderValue =
    (float) (
        $summary['average_order_value']
        ?? 0
    );

$totalDiscount =
    (float) ($summary['discount'] ?? 0);

$totalTax =
    (float) ($summary['tax'] ?? 0);

$totalOrders =
    (int) ($summary['total_orders'] ?? 0);

$highestPeriod =
    null;

$highestRevenue =
    0.0;

foreach ($rows as $row) {
    $rowRevenue =
        (float) ($row['revenue'] ?? 0);

    if (
        $highestPeriod === null
        || $rowRevenue > $highestRevenue
    ) {
        $highestPeriod =
            (string) ($row['period'] ?? '');

        $highestRevenue =
            $rowRevenue;
    }
}

$chartLabels =
    array_map(
        static fn ($row) =>
            (string) ($row['period'] ?? ''),
        $rows
    );

$chartRevenue =
    array_map(
        static fn ($row) =>
            (float) ($row['revenue'] ?? 0),
        $rows
    );

$chartOrders =
    array_map(
        static fn ($row) =>
            (int) ($row['order_count'] ?? 0),
        $rows
    );

$paymentChartLabels = [];
$paymentChartValues = [];

foreach ($paymentBreakdown as $row) {
    $paymentChartLabels[] =
        (string) ($row['label'] ?? 'Khác');

    $paymentChartValues[] =
        (float) ($row['revenue'] ?? 0);
}

$statusChartLabels = [];
$statusChartValues = [];

foreach ($statusBreakdown as $row) {
    $statusChartLabels[] =
        (string) ($row['label'] ?? '');

    $statusChartValues[] =
        (int) ($row['order_count'] ?? 0);
}
?>

<form
    id="reportFilterForm"
    class="flex flex-wrap items-end gap-3 mb-5"
>
    <div>
        <label class="block text-[12px] text-muted mb-1">
            Từ ngày
        </label>

        <input
            type="date"
            name="from"
            value="<?= e($from) ?>"
            class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none"
        >
    </div>

    <div>
        <label class="block text-[12px] text-muted mb-1">
            Đến ngày
        </label>

        <input
            type="date"
            name="to"
            value="<?= e($to) ?>"
            class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none"
        >
    </div>

    <div>
        <label class="block text-[12px] text-muted mb-1">
            Nhóm theo
        </label>

        <select
            name="group_by"
            class="h-10 px-2.5 rounded-md border border-line text-[13.5px] outline-none"
        >
            <option
                value="day"
                <?= $groupBy === 'day' ? 'selected' : '' ?>
            >
                Ngày
            </option>

            <option
                value="month"
                <?= $groupBy === 'month' ? 'selected' : '' ?>
            >
                Tháng
            </option>
        </select>
    </div>

    <button
        type="submit"
        class="h-10 px-4 rounded-md bg-brand text-white text-[13.5px] font-medium hover:opacity-90"
    >
        Xem báo cáo
    </button>

    <div class="flex-1"></div>

    <a
        id="exportExcel"
        href="#"
        class="h-10 px-4 rounded-md text-white text-[13.5px] font-medium inline-flex items-center"
        style="background-color: #23944c;"
    >
        Xuất file Excel
    </a>

    <a
        id="exportPdf"
        href="#"
        class="h-10 px-4 rounded-md text-white text-[13.5px] font-medium inline-flex items-center"
        style="background-color: #d1722e;"
    >
        Xuất file PDF
    </a>
</form>


<!-- =========================================================
     KPI
========================================================= -->

<div
    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6"
>
    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Doanh thu
        </div>

        <div class="text-[24px] font-bold text-ink tabular">
            <?= money($totalRevenue) ?>
        </div>

        <div class="text-[12px] text-muted mt-2">
            Chỉ tính đơn đã thanh toán
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Đơn đã thanh toán
        </div>

        <div class="text-[24px] font-bold text-ink tabular">
            <?= number_format(
                $paidOrders,
                0,
                ',',
                '.'
            ) ?>
        </div>

        <div class="text-[12px] text-muted mt-2">
            Tổng số đơn có doanh thu
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Giá trị đơn trung bình
        </div>

        <div class="text-[24px] font-bold text-ink tabular">
            <?= money($averageOrderValue) ?>
        </div>

        <div class="text-[12px] text-muted mt-2">
            Doanh thu / đơn đã thanh toán
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Tổng số đơn
        </div>

        <div class="text-[24px] font-bold text-ink tabular">
            <?= number_format(
                $totalOrders,
                0,
                ',',
                '.'
            ) ?>
        </div>

        <div class="text-[12px] text-muted mt-2">
            Bao gồm mọi trạng thái
        </div>
    </div>
</div>


<!-- =========================================================
     KPI SECONDARY
========================================================= -->

<div
    class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6"
>
    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Tổng giảm giá
        </div>

        <div class="text-[20px] font-bold text-ink tabular">
            <?= money($totalDiscount) ?>
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Tổng thuế
        </div>

        <div class="text-[20px] font-bold text-ink tabular">
            <?= money($totalTax) ?>
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="text-[12px] text-muted mb-2">
            Kỳ doanh thu cao nhất
        </div>

        <div class="text-[20px] font-bold text-ink">
            <?= e(
                $highestPeriod
                ?: '—'
            ) ?>
        </div>

        <div class="text-[12px] text-muted mt-1 tabular">
            <?= $highestPeriod !== null
                ? money($highestRevenue)
                : 'Không có dữ liệu'
            ?>
        </div>
    </div>
</div>


<!-- =========================================================
     CHARTS
========================================================= -->

<div
    class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6"
>
    <!-- Revenue chart -->
    <div
        class="xl:col-span-2 bg-surface rounded-lg border border-line p-5"
    >
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="font-semibold text-[15px] text-ink">
                    Doanh thu theo kỳ
                </h3>

                <div class="text-[12px] text-muted mt-0.5">
                    <?= $groupBy === 'month'
                        ? 'Phân tích theo tháng'
                        : 'Phân tích theo ngày'
                    ?>
                </div>
            </div>

            <div class="text-[12px] text-muted">
                <?= number_format(
                    count($rows),
                    0,
                    ',',
                    '.'
                ) ?>
                kỳ
            </div>
        </div>

        <div
            id="revenueChartContainer"
            class="relative w-full"
            style="height: 320px;"
        >
            <?php if (!empty($rows)): ?>

                <canvas
                    id="revenueChart"
                ></canvas>

            <?php else: ?>

                <div
                    class="absolute inset-0 flex items-center justify-center text-muted text-[13.5px]"
                >
                    Không có dữ liệu doanh thu.
                </div>

            <?php endif; ?>
        </div>
    </div>


    <!-- Payment chart -->
    <div
        class="bg-surface rounded-lg border border-line p-5"
    >
        <div class="mb-4">
            <h3 class="font-semibold text-[15px] text-ink">
                Doanh thu theo thanh toán
            </h3>

            <div class="text-[12px] text-muted mt-0.5">
                Chỉ tính đơn đã thanh toán
            </div>
        </div>

        <div
            id="paymentChartContainer"
            class="relative w-full"
            style="height: 280px;"
        >
            <?php if (!empty($paymentBreakdown)): ?>

                <canvas
                    id="paymentChart"
                ></canvas>

            <?php else: ?>

                <div
                    class="absolute inset-0 flex items-center justify-center text-muted text-[13px] text-center"
                >
                    Chưa có dữ liệu thanh toán.
                </div>

            <?php endif; ?>
        </div>
    </div>
</div>


<!-- =========================================================
     STATUS + PAYMENT TABLE
========================================================= -->

<div
    class="grid grid-cols-1 xl:grid-cols-2 gap-5 mb-6"
>
    <div
        class="bg-surface rounded-lg border border-line overflow-hidden"
    >
        <div class="px-5 py-4 border-b border-line">
            <h3 class="font-semibold text-[15px] text-ink">
                Cơ cấu phương thức thanh toán
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-[13.5px]">
                <thead>
                    <tr
                        class="bg-[#F0F2F1] text-muted text-left"
                    >
                        <th class="px-5 py-3 font-semibold">
                            Phương thức
                        </th>

                        <th class="px-5 py-3 font-semibold text-right">
                            Số đơn
                        </th>

                        <th class="px-5 py-3 font-semibold text-right">
                            Doanh thu
                        </th>

                        <th class="px-5 py-3 font-semibold text-right">
                            Tỷ trọng
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($paymentBreakdown as $row): ?>

                        <?php
                        $paymentRevenue =
                            (float) (
                                $row['revenue']
                                ?? 0
                            );

                        $paymentOrders =
                            (int) (
                                $row['order_count']
                                ?? 0
                            );

                        $paymentShare =
                            $totalRevenue > 0
                                ? (
                                    $paymentRevenue
                                    / $totalRevenue
                                    * 100
                                )
                                : 0.0;
                        ?>

                        <tr
                            class="border-b border-[#EDEFEE]"
                        >
                            <td class="px-5 py-3 font-medium">
                                <?= e(
                                    $row['label']
                                    ?? 'Khác'
                                ) ?>
                            </td>

                            <td class="px-5 py-3 text-right tabular">
                                <?= number_format(
                                    $paymentOrders,
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td class="px-5 py-3 text-right tabular">
                                <?= money(
                                    $paymentRevenue
                                ) ?>
                            </td>

                            <td class="px-5 py-3 text-right tabular">
                                <?= number_format(
                                    $paymentShare,
                                    1,
                                    ',',
                                    '.'
                                ) ?>%
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($paymentBreakdown)): ?>

                        <tr>
                            <td
                                colspan="4"
                                class="px-5 py-8 text-center text-muted"
                            >
                                Không có dữ liệu.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


    <div
        class="bg-surface rounded-lg border border-line overflow-hidden"
    >
        <div class="px-5 py-4 border-b border-line">
            <h3 class="font-semibold text-[15px] text-ink">
                Trạng thái đơn hàng
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-[13.5px]">
                <thead>
                    <tr
                        class="bg-[#F0F2F1] text-muted text-left"
                    >
                        <th class="px-5 py-3 font-semibold">
                            Trạng thái
                        </th>

                        <th class="px-5 py-3 font-semibold text-right">
                            Số đơn
                        </th>

                        <th class="px-5 py-3 font-semibold text-right">
                            Giá trị đơn
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($statusBreakdown as $row): ?>

                        <?php
                        $status =
                            (string) (
                                $row['status']
                                ?? ''
                            );

                        $statusClasses = [
                            'pending' =>
                                'bg-warn/10 text-warn',

                            'paid' =>
                                'bg-ok/10 text-ok',

                            'cancelled' =>
                                'bg-muted/10 text-muted',

                            'refunded' =>
                                'bg-bad/10 text-bad',
                        ];

                        $statusClass =
                            $statusClasses[$status]
                            ?? 'bg-muted/10 text-muted';
                        ?>

                        <tr
                            class="border-b border-[#EDEFEE]"
                        >
                            <td class="px-5 py-3">
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium <?= $statusClass ?>"
                                >
                                    <?= e(
                                        $row['label']
                                        ?? $status
                                    ) ?>
                                </span>
                            </td>

                            <td class="px-5 py-3 text-right tabular">
                                <?= number_format(
                                    (int) (
                                        $row['order_count']
                                        ?? 0
                                    ),
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td class="px-5 py-3 text-right tabular">
                                <?= money(
                                    (float) (
                                        $row['total_value']
                                        ?? 0
                                    )
                                ) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($statusBreakdown)): ?>

                        <tr>
                            <td
                                colspan="3"
                                class="px-5 py-8 text-center text-muted"
                            >
                                Không có dữ liệu.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- =========================================================
     CHI TIẾT DOANH THU
========================================================= -->

<div
    class="bg-surface rounded-lg border border-line overflow-hidden"
>
    <div class="px-5 py-4 border-b border-line">
        <h3 class="font-semibold text-[15px] text-ink">
            Chi tiết doanh thu theo kỳ
        </h3>

        <div class="text-[12px] text-muted mt-0.5">
            Doanh thu và số đơn đã thanh toán.
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-[13.5px]">
            <thead>
                <tr
                    class="bg-[#F0F2F1] text-muted text-left"
                >
                    <th class="px-5 py-3 font-semibold">
                        Kỳ
                    </th>

                    <th class="px-5 py-3 font-semibold text-right">
                        Số đơn
                    </th>

                    <th class="px-5 py-3 font-semibold text-right">
                        Doanh thu
                    </th>

                    <th class="px-5 py-3 font-semibold text-right">
                        Đơn trung bình
                    </th>

                    <th class="px-5 py-3 font-semibold text-right">
                        Tỷ trọng
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $row): ?>

                    <?php
                    $period =
                        (string) (
                            $row['period']
                            ?? ''
                        );

                    $rowOrders =
                        (int) (
                            $row['order_count']
                            ?? 0
                        );

                    $rowRevenue =
                        (float) (
                            $row['revenue']
                            ?? 0
                        );

                    $rowAverage =
                        $rowOrders > 0
                            ? $rowRevenue / $rowOrders
                            : 0.0;

                    $rowShare =
                        $totalRevenue > 0
                            ? (
                                $rowRevenue
                                / $totalRevenue
                                * 100
                            )
                            : 0.0;
                    ?>

                    <tr
                        class="border-b border-[#EDEFEE] hover:bg-bg/50"
                    >
                        <td class="px-5 py-3 font-medium">
                            <?= e($period) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= number_format(
                                $rowOrders,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular font-medium">
                            <?= money(
                                $rowRevenue
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= money(
                                $rowAverage
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= number_format(
                                $rowShare,
                                1,
                                ',',
                                '.'
                            ) ?>%
                        </td>
                    </tr>

                <?php endforeach; ?>


                <?php if (empty($rows)): ?>

                    <tr>
                        <td
                            colspan="5"
                            class="px-5 py-10 text-center text-muted"
                        >
                            Không có dữ liệu trong khoảng thời gian này.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>


            <?php if (!empty($rows)): ?>

                <tfoot>
                    <tr
                        class="font-semibold bg-[#F0F2F1]"
                    >
                        <td class="px-5 py-3">
                            Tổng
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= number_format(
                                $paidOrders,
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= money(
                                $totalRevenue
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            <?= money(
                                $averageOrderValue
                            ) ?>
                        </td>

                        <td class="px-5 py-3 text-right tabular">
                            100,0%
                        </td>
                    </tr>
                </tfoot>

            <?php endif; ?>
        </table>
    </div>
</div>


<!-- =========================================================
     CHART.JS
========================================================= -->

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"
></script>


<script type="module">

    import {
        initReportFilters
    } from '/assets/js/report.js';


    initReportFilters({
        base: '/reports/revenue'
    });


    /*
     * ========================================================
     * REVENUE CHART
     * ========================================================
     */

    const revenueCanvas =
        document.getElementById(
            'revenueChart'
        );


    if (revenueCanvas) {

        try {

            if (
                typeof window.Chart
                !== 'function'
            ) {
                throw new Error(
                    'Chart.js chưa được tải.'
                );
            }


            const labels =
                <?= json_encode(
                    $chartLabels,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                ) ?>;


            const revenues =
                <?= json_encode(
                    $chartRevenue,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                ) ?>;


            const orders =
                <?= json_encode(
                    $chartOrders,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                ) ?>;


            const numberFormatter =
                new Intl.NumberFormat(
                    'vi-VN'
                );


            new window.Chart(
                revenueCanvas,
                {
                    type: 'line',

                    data: {
                        labels,

                        datasets: [
                            {
                                label:
                                    'Doanh thu',

                                data:
                                    revenues,

                                borderWidth:
                                    2,

                                tension:
                                    0.3,

                                fill:
                                    true,

                                pointRadius:
                                    3,

                                pointHoverRadius:
                                    5,
                            }
                        ],
                    },

                    options: {
                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        interaction: {
                            mode:
                                'index',

                            intersect:
                                false,
                        },

                        plugins: {
                            legend: {
                                display:
                                    false,
                            },

                            tooltip: {
                                callbacks: {
                                    label:
                                        (context) => {

                                            const index =
                                                context.dataIndex;

                                            const revenue =
                                                Number(
                                                    revenues[index]
                                                    || 0
                                                );

                                            const orderCount =
                                                Number(
                                                    orders[index]
                                                    || 0
                                                );

                                            return [
                                                'Doanh thu: '
                                                + numberFormatter.format(
                                                    revenue
                                                )
                                                + ' ₫',

                                                'Số đơn: '
                                                + numberFormatter.format(
                                                    orderCount
                                                ),
                                            ];
                                        },
                                },
                            },
                        },

                        scales: {
                            x: {
                                grid: {
                                    display:
                                        false,
                                },
                            },

                            y: {
                                beginAtZero:
                                    true,

                                ticks: {
                                    callback:
                                        (value) =>
                                            numberFormatter.format(
                                                Number(value)
                                            )
                                            + ' ₫',
                                },
                            },
                        },
                    },
                }
            );

        } catch (error) {

            console.error(
                '[REVENUE REPORT] Revenue chart error:',
                error
            );

            const container =
                document.getElementById(
                    'revenueChartContainer'
                );

            if (container) {
                container.innerHTML = `
                    <div
                        class="h-full flex items-center justify-center text-muted text-[13px] text-center px-5"
                    >
                        Không thể hiển thị biểu đồ doanh thu.
                    </div>
                `;
            }
        }
    }


    /*
     * ========================================================
     * PAYMENT CHART
     * ========================================================
     */

    const paymentCanvas =
        document.getElementById(
            'paymentChart'
        );


    if (paymentCanvas) {

        try {

            if (
                typeof window.Chart
                !== 'function'
            ) {
                throw new Error(
                    'Chart.js chưa được tải.'
                );
            }


            const labels =
                <?= json_encode(
                    $paymentChartLabels,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                ) ?>;


            const values =
                <?= json_encode(
                    $paymentChartValues,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                ) ?>;


            new window.Chart(
                paymentCanvas,
                {
                    type: 'doughnut',

                    data: {
                        labels,

                        datasets: [
                            {
                                data:
                                    values,

                                borderWidth:
                                    1,
                            }
                        ],
                    },

                    options: {
                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        plugins: {
                            legend: {
                                position:
                                    'bottom',

                                labels: {
                                    boxWidth:
                                        12,

                                    padding:
                                        14,

                                    font: {
                                        size:
                                            12,
                                    },
                                },
                            },

                            tooltip: {
                                callbacks: {
                                    label:
                                        (context) => {

                                            const value =
                                                Number(
                                                    context.raw
                                                    || 0
                                                );

                                            return (
                                                context.label
                                                + ': '
                                                + new Intl.NumberFormat(
                                                    'vi-VN'
                                                ).format(value)
                                                + ' ₫'
                                            );
                                        },
                                },
                            },
                        },
                    },
                }
            );

        } catch (error) {

            console.error(
                '[REVENUE REPORT] Payment chart error:',
                error
            );

            const container =
                document.getElementById(
                    'paymentChartContainer'
                );

            if (container) {
                container.innerHTML = `
                    <div
                        class="h-full flex items-center justify-center text-muted text-[13px] text-center px-5"
                    >
                        Không thể hiển thị biểu đồ thanh toán.
                    </div>
                `;
            }
        }
    }

</script>