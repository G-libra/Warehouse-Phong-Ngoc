<?php

declare(strict_types=1);

namespace App\Helpers;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class ExcelExporter
{
    /**
     * @param string[] $headers
     * @param array<int,array> $rows
     *
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public static function download(
        string $filename,
        array $headers,
        array $rows
    ): never {
        $spreadsheet =
            new Spreadsheet();

        $sheet =
            $spreadsheet->getActiveSheet();

        $headers =
            array_values($headers);

        /*
         * Định dạng tiền Việt Nam.
         *
         * Giá trị trong ô vẫn là NUMBER,
         * chỉ thay đổi cách Excel hiển thị.
         *
         * Ví dụ:
         * 3725000     → 3.725.000 ₫
         * 241000      → 241.000 ₫
         * 1740000     → 1.740.000 ₫
         */
        $moneyFormat =
            '[$-vi-VN]#,##0 "₫"';


        // ================= HEADER =================

        foreach (
            $headers as $i => $label
        ) {
            $col =
                Coordinate::stringFromColumnIndex(
                    $i + 1
                );

            $sheet->setCellValue(
                "{$col}1",
                $label
            );

            $sheet
                ->getStyle("{$col}1")
                ->getFont()
                ->setBold(true);
        }


        // ================= DATA =================

        $rowNum = 2;

        foreach ($rows as $row) {

            $values =
                array_is_list($row)
                    ? $row
                    : array_values($row);

            foreach (
                $values as $i => $value
            ) {
                $col =
                    Coordinate::stringFromColumnIndex(
                        $i + 1
                    );

                $cellAddress =
                    "{$col}{$rowNum}";

                /*
                 * Giữ nguyên number nếu là số.
                 *
                 * Không chuyển thành chuỗi có dấu chấm
                 * hoặc ký hiệu ₫ vì khi đó Excel sẽ
                 * không còn coi nó là number.
                 */
                $sheet->setCellValue(
                    $cellAddress,
                    $value
                );


                if (
                    self::isMoneyCell(
                        $headers,
                        $values,
                        $i
                    )
                    && is_numeric($value)
                ) {
                    $sheet
                        ->getStyle($cellAddress)
                        ->getNumberFormat()
                        ->setFormatCode(
                            $moneyFormat
                        );
                }
            }

            $rowNum++;
        }


        // ================= COLUMN WIDTH =================

        foreach (
            range(1, count($headers))
            as $i
        ) {
            $col =
                Coordinate::stringFromColumnIndex(
                    $i
                );

            $sheet
                ->getColumnDimension($col)
                ->setAutoSize(true);
        }


        // ================= DOWNLOAD =================

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment; filename="'
            . $filename
            . '"'
        );

        header(
            'Cache-Control: max-age=0'
        );


        $writer =
            new Xlsx(
                $spreadsheet
            );

        $writer->save(
            'php://output'
        );

        exit;
    }


    /**
     * Xác định một ô có phải giá trị tiền hay không.
     *
     * Dựa trên:
     * 1. Tên cột.
     * 2. Nội dung dòng mô tả.
     *
     * Cách này xử lý được trường hợp một cột
     * chứa cả tiền và số lượng đơn.
     */
    private static function isMoneyCell(
        array $headers,
        array $row,
        int $index
    ): bool {
        $header =
            mb_strtolower(
                trim(
                    (string) (
                        $headers[$index]
                        ?? ''
                    )
                )
            );

        /*
         * Các tên cột rõ ràng là tiền.
         */
        $moneyHeaderKeywords = [
            'doanh thu',
            'giá trị',
            'giá vốn',
            'lợi nhuận',
            'đơn giá',
            'thành tiền',
            'tổng tiền',
            'tiền',
            'revenue',
            'profit',
            'cost',
            'amount',
        ];

        foreach (
            $moneyHeaderKeywords
            as $keyword
        ) {
            if (
                mb_strpos(
                    $header,
                    $keyword
                ) !== false
            ) {
                /*
                 * Cột "Doanh thu / Giá trị" của báo cáo
                 * doanh thu có một dòng đặc biệt:
                 *
                 * Tổng số đơn đã thanh toán
                 *
                 * Dòng này là số lượng, không phải tiền.
                 */
                $description =
                    mb_strtolower(
                        trim(
                            (string) (
                                $row[0]
                                ?? ''
                            )
                        )
                    );

                if (
                    mb_strpos(
                        $description,
                        'tổng số đơn'
                    ) !== false
                    || mb_strpos(
                        $description,
                        'số đơn'
                    ) !== false
                ) {
                    return false;
                }

                return true;
            }
        }


        /*
         * Một số báo cáo dùng cột chung
         * như "Kỳ / Nội dung".
         *
         * Khi đó nhìn vào nội dung cột đầu tiên
         * để nhận diện giá trị tiền.
         */
        $description =
            mb_strtolower(
                trim(
                    (string) (
                        $row[0]
                        ?? ''
                    )
                )
            );

        $moneyRowKeywords = [
            'tổng doanh thu',
            'giá trị đơn trung bình',
            'giá vốn',
            'lợi nhuận',
            'đơn giá',
            'thành tiền',
            'tổng tiền',
        ];

        foreach (
            $moneyRowKeywords
            as $keyword
        ) {
            if (
                mb_strpos(
                    $description,
                    $keyword
                ) !== false
            ) {
                return true;
            }
        }


        return false;
    }
}