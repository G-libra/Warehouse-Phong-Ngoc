<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Helpers\ExcelExporter;
use App\Helpers\PdfExporter;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;

final class ReportController
{
    // ================= SSR PAGES =================

    public function revenuePage(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $groupBy =
            (string) $request->query(
                'group_by',
                'day'
            );

        if (
            !in_array(
                $groupBy,
                ['day', 'month'],
                true
            )
        ) {
            $groupBy = 'day';
        }

        $rows =
            Order::revenueByPeriod(
                $from,
                $to,
                $groupBy
            );

        $summary =
            $this->revenueSummary(
                $from,
                $to
            );

        $paymentBreakdown =
            $this->paymentBreakdown(
                $from,
                $to
            );

        $statusBreakdown =
            $this->orderStatusBreakdown(
                $from,
                $to
            );

        Response::view(
            'reports/revenue',
            [
                'pageTitle' =>
                    'Báo cáo doanh thu',

                'activeMenu' =>
                    'reports',

                'from' =>
                    $from,

                'to' =>
                    $to,

                'groupBy' =>
                    $groupBy,

                'rows' =>
                    $rows,

                'summary' =>
                    $summary,

                'paymentBreakdown' =>
                    $paymentBreakdown,

                'statusBreakdown' =>
                    $statusBreakdown,
            ]
        );
    }


    public function profitPage(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $rows =
            Order::profitByPeriod(
                $from,
                $to
            );

        Response::view(
            'reports/profit',
            [
                'pageTitle' =>
                    'Báo cáo lợi nhuận',

                'activeMenu' =>
                    'reports',

                'from' =>
                    $from,

                'to' =>
                    $to,

                'rows' =>
                    $rows,

                'totals' => [
                    'revenue' =>
                        array_sum(
                            array_column(
                                $rows,
                                'revenue'
                            )
                        ),

                    'cost' =>
                        array_sum(
                            array_column(
                                $rows,
                                'cost'
                            )
                        ),

                    'profit' =>
                        array_sum(
                            array_column(
                                $rows,
                                'profit'
                            )
                        ),
                ],
            ]
        );
    }


    public function topProductsPage(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        Response::view(
            'reports/top-products',
            [
                'pageTitle' =>
                    'Sản phẩm bán chạy',

                'activeMenu' =>
                    'reports',

                'from' =>
                    $from,

                'to' =>
                    $to,

                'topProducts' =>
                    Product::topSelling(
                        $from,
                        $to,
                        10
                    ),

                'slowProducts' =>
                    Product::slowMoving(
                        $from,
                        10
                    ),

                'inventoryValue' =>
                    Inventory::totalStockValue(),
            ]
        );
    }


    // ================= JSON DATA FEEDS =================

    public function apiRevenue(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $groupBy =
            (string) $request->query(
                'group_by',
                'day'
            );

        if (
            !in_array(
                $groupBy,
                ['day', 'month'],
                true
            )
        ) {
            $groupBy = 'day';
        }

        Response::ok(
            Order::revenueByPeriod(
                $from,
                $to,
                $groupBy
            )
        );
    }


    public function apiProfit(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        Response::ok(
            Order::profitByPeriod(
                $from,
                $to
            )
        );
    }


    public function apiTopProducts(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $limit =
            min(
                50,
                max(
                    1,
                    (int) $request->query(
                        'limit',
                        10
                    )
                )
            );

        Response::ok(
            Product::topSelling(
                $from,
                $to,
                $limit
            )
        );
    }


    public function apiSlowProducts(
        Request $request
    ): void {
        [$from] =
            $this->periodOrDefault(
                $request
            );

        $limit =
            min(
                50,
                max(
                    1,
                    (int) $request->query(
                        'limit',
                        10
                    )
                )
            );

        Response::ok(
            Product::slowMoving(
                $from,
                $limit
            )
        );
    }


    public function apiInventoryValuation(
        Request $request
    ): void {
        Response::ok(
            [
                'total_value' =>
                    Inventory::totalStockValue(),

                'items' =>
                    Inventory::all(),
            ]
        );
    }


    /**
     * API tổng hợp cho báo cáo doanh thu.
     *
     * Trả về:
     * - doanh thu
     * - số đơn đã thanh toán
     * - giá trị đơn trung bình
     * - giảm giá
     * - thuế
     * - đơn chờ xử lý
     * - đơn đã hủy
     * - đơn đã hoàn trả
     */
    public function apiRevenueSummary(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        Response::ok(
            [
                'summary' =>
                    $this->revenueSummary(
                        $from,
                        $to
                    ),

                'payment_breakdown' =>
                    $this->paymentBreakdown(
                        $from,
                        $to
                    ),

                'status_breakdown' =>
                    $this->orderStatusBreakdown(
                        $from,
                        $to
                    ),
            ]
        );
    }


    // ================= EXPORTS =================

    public function exportRevenueExcel(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $groupBy =
            (string) $request->query(
                'group_by',
                'day'
            );

        if (
            !in_array(
                $groupBy,
                ['day', 'month'],
                true
            )
        ) {
            $groupBy = 'day';
        }

        $rows =
            Order::revenueByPeriod(
                $from,
                $to,
                $groupBy
            );

        $summary =
            $this->revenueSummary(
                $from,
                $to
            );

        $exportRows = [
            [
                'TỔNG QUAN',
                '',
                '',
            ],

            [
                'Tổng doanh thu',
                '',
                $summary['revenue'],
            ],

            [
                'Tổng số đơn đã thanh toán',
                '',
                $summary['paid_orders'],
            ],

            [
                'Giá trị đơn trung bình',
                '',
                $summary['average_order_value'],
            ],

            [
                '',
                '',
                '',
            ],

            [
                'CHI TIẾT THEO KỲ',
                '',
                '',
            ],
        ];

        foreach ($rows as $row) {
            $exportRows[] = [
                $row['period'],
                $row['order_count'],
                $row['revenue'],
            ];
        }

        ExcelExporter::download(
            'bao-cao-doanh-thu.xlsx',
            [
                'Kỳ / Nội dung',
                'Số đơn',
                'Doanh thu / Giá trị',
            ],
            $exportRows
        );
    }


    public function exportRevenuePdf(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $groupBy =
            (string) $request->query(
                'group_by',
                'day'
            );

        if (
            !in_array(
                $groupBy,
                ['day', 'month'],
                true
            )
        ) {
            $groupBy = 'day';
        }

        $rows =
            Order::revenueByPeriod(
                $from,
                $to,
                $groupBy
            );

        PdfExporter::download(
            'bao-cao-doanh-thu.pdf',
            $this->simpleReportHtml(
                'Báo cáo doanh thu',
                $from,
                $to,
                [
                    'Kỳ',
                    'Số đơn',
                    'Doanh thu',
                ],
                array_map(
                    fn ($r) => [
                        $r['period'],
                        $r['order_count'],
                        money($r['revenue']),
                    ],
                    $rows
                )
            )
        );
    }


    public function exportProfitExcel(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $rows =
            Order::profitByPeriod(
                $from,
                $to
            );

        ExcelExporter::download(
            'bao-cao-loi-nhuan.xlsx',
            [
                'Ngày',
                'Doanh thu',
                'Giá vốn',
                'Lợi nhuận',
            ],
            array_map(
                fn ($r) => [
                    $r['day'],
                    $r['revenue'],
                    $r['cost'],
                    $r['profit'],
                ],
                $rows
            )
        );
    }


    public function exportProfitPdf(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $rows =
            Order::profitByPeriod(
                $from,
                $to
            );

        PdfExporter::download(
            'bao-cao-loi-nhuan.pdf',
            $this->simpleReportHtml(
                'Báo cáo lợi nhuận',
                $from,
                $to,
                [
                    'Ngày',
                    'Doanh thu',
                    'Giá vốn',
                    'Lợi nhuận',
                ],
                array_map(
                    fn ($r) => [
                        vidate(
                            $r['day'],
                            'd/m/Y'
                        ),

                        money(
                            $r['revenue']
                        ),

                        money(
                            $r['cost']
                        ),

                        money(
                            $r['profit']
                        ),
                    ],
                    $rows
                )
            )
        );
    }


    public function exportTopProductsExcel(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $rows =
            Product::topSelling(
                $from,
                $to,
                50
            );

        ExcelExporter::download(
            'san-pham-ban-chay.xlsx',
            [
                'SKU',
                'Sản phẩm',
                'SL bán',
                'Doanh thu',
            ],
            array_map(
                fn ($r) => [
                    $r['sku'],
                    $r['name'],
                    $r['total_qty'],
                    $r['total_revenue'],
                ],
                $rows
            )
        );
    }


    public function exportTopProductsPdf(
        Request $request
    ): void {
        [$from, $to] =
            $this->periodOrDefault(
                $request
            );

        $rows =
            Product::topSelling(
                $from,
                $to,
                50
            );

        PdfExporter::download(
            'san-pham-ban-chay.pdf',
            $this->simpleReportHtml(
                'Sản phẩm bán chạy',
                $from,
                $to,
                [
                    'SKU',
                    'Sản phẩm',
                    'SL bán',
                    'Doanh thu',
                ],
                array_map(
                    fn ($r) => [
                        $r['sku'],
                        $r['name'],
                        $r['total_qty'],
                        money(
                            $r['total_revenue']
                        ),
                    ],
                    $rows
                )
            )
        );
    }


    // ================= REPORT DATA =================

    /**
     * Tổng hợp doanh thu trong khoảng thời gian.
     *
     * Chỉ doanh thu của đơn paid mới được tính
     * vào revenue.
     */
    private function revenueSummary(
        string $from,
        string $to
    ): array {
        $pdo =
            Database::connection();

        $stmt =
            $pdo->prepare(
                "SELECT
                    COALESCE(
                        SUM(
                            CASE
                                WHEN status = 'paid'
                                THEN total
                                ELSE 0
                            END
                        ),
                        0
                    ) AS revenue,

                    COUNT(
                        CASE
                            WHEN status = 'paid'
                            THEN 1
                        END
                    ) AS paid_orders,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN status = 'paid'
                                THEN discount
                                ELSE 0
                            END
                        ),
                        0
                    ) AS discount,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN status = 'paid'
                                THEN tax
                                ELSE 0
                            END
                        ),
                        0
                    ) AS tax,

                    COUNT(*) AS total_orders

                 FROM orders

                 WHERE created_at
                 BETWEEN :from AND :to"
            );

        $stmt->execute([
            'from' =>
                $from . ' 00:00:00',

            'to' =>
                $to . ' 23:59:59',
        ]);

        $row =
            $stmt->fetch()
            ?: [];

        $revenue =
            (float) (
                $row['revenue']
                ?? 0
            );

        $paidOrders =
            (int) (
                $row['paid_orders']
                ?? 0
            );

        return [
            'revenue' =>
                $revenue,

            'paid_orders' =>
                $paidOrders,

            'average_order_value' =>
                $paidOrders > 0
                    ? $revenue / $paidOrders
                    : 0.0,

            'discount' =>
                (float) (
                    $row['discount']
                    ?? 0
                ),

            'tax' =>
                (float) (
                    $row['tax']
                    ?? 0
                ),

            'total_orders' =>
                (int) (
                    $row['total_orders']
                    ?? 0
                ),
        ];
    }


    /**
     * Cơ cấu doanh thu theo phương thức thanh toán.
     */
    private function paymentBreakdown(
        string $from,
        string $to
    ): array {
        $pdo =
            Database::connection();

        $stmt =
            $pdo->prepare(
                "SELECT
                    payment_method,
                    COUNT(*) AS order_count,
                    COALESCE(
                        SUM(total),
                        0
                    ) AS revenue

                 FROM orders

                 WHERE status = 'paid'
                 AND created_at
                 BETWEEN :from AND :to

                 GROUP BY payment_method

                 ORDER BY revenue DESC"
            );

        $stmt->execute([
            'from' =>
                $from . ' 00:00:00',

            'to' =>
                $to . ' 23:59:59',
        ]);

        $rows =
            $stmt->fetchAll();

        $map = [
            'cash' => [
                'label' =>
                    'Tiền mặt',

                'order_count' =>
                    0,

                'revenue' =>
                    0.0,
            ],

            'card' => [
                'label' =>
                    'Thẻ',

                'order_count' =>
                    0,

                'revenue' =>
                    0.0,
            ],

            'transfer' => [
                'label' =>
                    'Chuyển khoản',

                'order_count' =>
                    0,

                'revenue' =>
                    0.0,
            ],
        ];

        foreach ($rows as $row) {
            $method =
                (string) (
                    $row['payment_method']
                    ?? ''
                );

            if (!isset($map[$method])) {
                $map[$method] = [
                    'label' =>
                        $method !== ''
                            ? $method
                            : 'Khác',

                    'order_count' =>
                        0,

                    'revenue' =>
                        0.0,
                ];
            }

            $map[$method]['order_count'] =
                (int) (
                    $row['order_count']
                    ?? 0
                );

            $map[$method]['revenue'] =
                (float) (
                    $row['revenue']
                    ?? 0
                );
        }

        return array_values(
            $map
        );
    }


    /**
     * Tổng hợp trạng thái đơn trong khoảng thời gian.
     */
    private function orderStatusBreakdown(
        string $from,
        string $to
    ): array {
        $pdo =
            Database::connection();

        $stmt =
            $pdo->prepare(
                "SELECT
                    status,
                    COUNT(*) AS order_count,
                    COALESCE(
                        SUM(total),
                        0
                    ) AS total_value

                 FROM orders

                 WHERE created_at
                 BETWEEN :from AND :to

                 GROUP BY status

                 ORDER BY order_count DESC"
            );

        $stmt->execute([
            'from' =>
                $from . ' 00:00:00',

            'to' =>
                $to . ' 23:59:59',
        ]);

        $rows =
            $stmt->fetchAll();

        $labels = [
            'pending' =>
                'Chờ xử lý',

            'paid' =>
                'Đã thanh toán',

            'cancelled' =>
                'Đã hủy',

            'refunded' =>
                'Đã hoàn trả',
        ];

        $result = [];

        foreach ($rows as $row) {
            $status =
                (string) (
                    $row['status']
                    ?? ''
                );

            $result[] = [
                'status' =>
                    $status,

                'label' =>
                    $labels[$status]
                    ?? $status,

                'order_count' =>
                    (int) (
                        $row['order_count']
                        ?? 0
                    ),

                'total_value' =>
                    (float) (
                        $row['total_value']
                        ?? 0
                    ),
            ];
        }

        return $result;
    }


    // ================= HELPERS =================

    private function periodOrDefault(
        Request $request
    ): array {
        $from =
            (string) $request->query(
                'from',
                date('Y-m-01')
            );

        $to =
            (string) $request->query(
                'to',
                date('Y-m-d')
            );

        return [
            $from,
            $to,
        ];
    }


    private function simpleReportHtml(
        string $title,
        string $from,
        string $to,
        array $headers,
        array $rows
    ): string {
        $safeTitle =
            e($title);

        $thead =
            implode(
                '',
                array_map(
                    fn ($h) =>
                        '<th>'
                        . e($h)
                        . '</th>',
                    $headers
                )
            );

        $tbody =
            implode(
                '',
                array_map(
                    fn ($row) =>
                        '<tr>'
                        . implode(
                            '',
                            array_map(
                                fn ($cell) =>
                                    '<td>'
                                    . e(
                                        (string) $cell
                                    )
                                    . '</td>',
                                $row
                            )
                        )
                        . '</tr>',
                    $rows
                )
            );

        return <<<HTML
        <html>
        <head>
            <meta charset="utf-8">
            <style>
                body {
                    font-family: sans-serif;
                    font-size: 12px;
                    color: #14171F;
                }

                h1 {
                    font-size: 18px;
                    color: #1F4B43;
                    margin-bottom: 2px;
                }

                p.sub {
                    color: #555;
                    margin-top: 0;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 12px;
                }

                th,
                td {
                    border: 1px solid #ccc;
                    padding: 6px 8px;
                    text-align: left;
                }

                th {
                    background: #F0F2F1;
                }
            </style>
        </head>

        <body>
            <h1>{$safeTitle}</h1>

            <p class="sub">
                Từ {$from} đến {$to}
            </p>

            <table>
                <thead>
                    <tr>
                        {$thead}
                    </tr>
                </thead>

                <tbody>
                    {$tbody}
                </tbody>
            </table>
        </body>
        </html>
        HTML;
    }
}