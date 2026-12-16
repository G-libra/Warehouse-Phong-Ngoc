<?php

declare(strict_types=1);

namespace App\Helpers;

use Dompdf\Dompdf;
use Dompdf\Options;

final class PdfExporter
{
    /**
     * Xuất HTML thành PDF với font Unicode đầy đủ.
     *
     * Dùng DejaVu Sans vì font này hỗ trợ tốt tiếng Việt
     * và các ký tự như "đ", "₫".
     */
    public static function download(
        string $filename,
        string $html
    ): never {
        $options = new Options();

        $options->set(
            'isRemoteEnabled',
            false
        );

        $options->set(
            'defaultFont',
            'DejaVu Sans'
        );

        /*
         * Một số HTML có CSS:
         *
         *   font-family: sans-serif;
         *
         * Khi đó CSS có thể ghi đè defaultFont của Dompdf.
         *
         * Ép toàn bộ nội dung PDF dùng DejaVu Sans
         * để đảm bảo Unicode tiếng Việt được render đúng.
         */
        $fontStyle = '
            <style>
                html,
                body,
                body *,
                table,
                thead,
                tbody,
                tr,
                th,
                td {
                    font-family: "DejaVu Sans", sans-serif !important;
                }
            </style>
        ';

        /*
         * Chèn CSS ngay sau thẻ <head>.
         */
        if (
            stripos(
                $html,
                '<head'
            ) !== false
        ) {
            $html =
                preg_replace(
                    '/(<head\b[^>]*>)/i',
                    '$1' . $fontStyle,
                    $html,
                    1
                )
                ?? $html;
        } else {
            $html =
                $fontStyle
                . $html;
        }

        $dompdf =
            new Dompdf(
                $options
            );

        $dompdf->loadHtml(
            $html,
            'UTF-8'
        );

        $dompdf->setPaper(
            'A4',
            'portrait'
        );

        $dompdf->render();

        header(
            'Content-Type: application/pdf'
        );

        header(
            'Content-Disposition: attachment; filename="'
            . $filename
            . '"'
        );

        echo $dompdf->output();

        exit;
    }
}