<?php

declare(strict_types=1);

// ---------------------------------------------------------------------
// Global helper functions for formatting money/dates in Views and JSON.
// Loaded once via composer's autoload "files" entry.
// ---------------------------------------------------------------------

if (!function_exists('money')) {
    /** Formats a number as Vietnamese currency, e.g. 125000 -> "125.000 ₫" */
    function money(float|int|string|null $amount): string
    {
        $amount = (float) ($amount ?? 0);
        return number_format($amount, 0, ',', '.') . ' ₫';
    }
}

if (!function_exists('vidate')) {
    /** Formats a datetime string/timestamp as dd/mm/YYYY HH:ii */
    function vidate(string|int|null $value, string $format = 'd/m/Y H:i'): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        $timestamp = is_int($value) ? $value : strtotime($value);
        return $timestamp === false ? '' : date($format, $timestamp);
    }
}

if (!function_exists('generate_order_code')) {
    /** ORD-YYMMDD-XXXX, e.g. ORD-260915-0173 */
    function generate_order_code(): string
    {
        return 'ORD-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    }
}

if (!function_exists('generate_sku')) {
    /** SP-XXXXXX auto SKU when the user leaves the field blank */
    function generate_sku(): string
    {
        return 'SP-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
    }
}

if (!function_exists('generate_ref_code')) {
    /** Reference code for stock movements: IN-/OUT-/ADJ- + date + random */
    function generate_ref_code(string $prefix): string
    {
        return strtoupper($prefix) . '-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    }
}

if (!function_exists('e')) {
    /** Shorthand for htmlspecialchars — use in every view when echoing user data */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('order_status_badge')) {
    /** Small colored pill for an order's status — reused on dashboard, orders list/detail, customer/supplier pages. */
    function order_status_badge(string $status): string
    {
        $map = [
            'pending'   => ['Chờ xử lý',      'bg-warn/10 text-warn'],
            'paid'      => ['Đã thanh toán',  'bg-ok/10 text-ok'],
            'cancelled' => ['Đã hủy',          'bg-muted/10 text-muted'],
            'refunded'  => ['Đã hoàn trả',     'bg-bad/10 text-bad'],
        ];
        [$label, $classes] = $map[$status] ?? [$status, 'bg-muted/10 text-muted'];
        return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[12px] font-medium ' . $classes . '">' . e($label) . '</span>';
    }
}

if (!function_exists('movement_type_badge')) {
    /** Small colored pill for a stock movement's type — reused on inventory history & product pages. */
    function movement_type_badge(string $type): string
    {
        $map = [
            'IN'     => ['Nhập',      'bg-ok/10 text-ok'],
            'OUT'    => ['Xuất',      'bg-bad/10 text-bad'],
            'ADJUST' => ['Kiểm kê',   'bg-warn/10 text-warn'],
        ];
        [$label, $classes] = $map[$type] ?? [$type, 'bg-muted/10 text-muted'];
        return '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[12px] font-medium ' . $classes . '">' . e($label) . '</span>';
    }
}
