<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Category;
use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use PDO;

final class InventoryController
{
    // ================= SSR PAGES =================

    public function indexPage(Request $request): void
    {
        Response::view('inventory/index', [
            'pageTitle'   => 'Tồn kho',
            'activeMenu'  => 'inventory',
            'items'       => Inventory::all((string) $request->query('search', '')),
            'lowStock'    => Inventory::lowStock(),
            'movements'   => StockMovement::paginate([], 1, 20),
            'stockValue'  => Inventory::totalStockValue(),
        ]);
    }

    public function importPage(Request $request): void
    {
        Response::view('inventory/import', [
            'pageTitle'  => 'Nhập kho',
            'activeMenu' => 'inventory',
            'categories' => Category::all(),
            'suppliers'  => Supplier::all(),
        ]);
    }

    public function exportPage(Request $request): void
    {
        Response::view('inventory/export', [
            'pageTitle'  => 'Xuất kho',
            'activeMenu' => 'inventory',
            'products'   => Product::forPos(),
        ]);
    }

    public function adjustPage(Request $request): void
    {
        Response::view('inventory/adjust', [
            'pageTitle'  => 'Kiểm kê kho',
            'activeMenu' => 'inventory',
            'items'      => Inventory::all(),
        ]);
    }

    // ================= JSON API =================

    public function apiIndex(Request $request): void
    {
        Response::ok(Inventory::all((string) $request->query('search', '')));
    }

    public function apiLowStock(Request $request): void
    {
        Response::ok(Inventory::lowStock());
    }

    public function apiMovements(Request $request): void
    {
        $filters = [
            'from'       => $request->query('from'),
            'to'         => $request->query('to'),
            'type'       => $request->query('type'),
            'product_id' => $request->query('product_id'),
        ];
        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(500, max(1, (int) $request->query('per_page', 30)));
        Response::ok(StockMovement::paginate($filters, $page, $perPage));
    }

    /** Phiếu nhập kho: one or more products received from a supplier. */
    public function apiImport(Request $request): void
    {
        $rawItems = $request->input('items', []);

        if (is_string($rawItems)) {
            $items = json_decode($rawItems, true);

            if (!is_array($items)) {
                Response::fail('Dữ liệu phiếu nhập không hợp lệ.');
            }
        } else {
            $items = (array) $rawItems;
        }

        if (empty($items)) {
            Response::fail('Vui lòng thêm ít nhất một sản phẩm.');
        }

        $refCode = generate_ref_code('PO');
        $note = trim((string) $request->input('note', ''));
        $userId = Auth::id();

        try {
            Database::transaction(function (PDO $pdo) use (
                $request,
                $items,
                $refCode,
                $note,
                $userId
            ) {
                foreach ($items as $index => $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $qty = (int) ($item['quantity'] ?? 0);

                    $unitCost = isset($item['unit_cost'])
                        ? (float) $item['unit_cost']
                        : null;

                    if ($qty <= 0) {
                        throw new \RuntimeException(
                            'Số lượng sản phẩm phải lớn hơn 0.'
                        );
                    }

                    /*
                    * Sản phẩm mới:
                    * tạo products + inventory ngay trong transaction
                    * của phiếu nhập.
                    */
                    if (!empty($item['is_new'])) {
                        $sku = trim((string) ($item['sku'] ?? ''));

                        if ($sku === '') {
                            $sku = generate_sku();
                        }

                        if (Product::skuExists($sku)) {
                            throw new \RuntimeException(
                                "SKU {$sku} đã tồn tại."
                            );
                        }

                        $imageUrl = null;

                        $imageKey = (string) (
                            $item['image_key'] ?? ''
                        );

                        if ($imageKey !== '') {
                            $imageFile = $request->file($imageKey);

                            if ($imageFile) {
                                $config = Config::all();

                                $uploadError = validate_upload(
                                    $imageFile,
                                    $config['upload']['max_size_mb']
                                );

                                if ($uploadError) {
                                    throw new \RuntimeException(
                                        $uploadError
                                    );
                                }

                                $imageUrl = store_upload(
                                    $imageFile,
                                    $config['upload']['path'],
                                    $config['upload']['public_url']
                                );
                            }
                        }

                        $productStmt = $pdo->prepare(
                            'INSERT INTO products (
                                sku,
                                barcode,
                                name,
                                category_id,
                                supplier_id,
                                unit,
                                cost_price,
                                sell_price,
                                image_url,
                                description,
                                status
                            )
                            VALUES (
                                :sku,
                                :barcode,
                                :name,
                                :category_id,
                                :supplier_id,
                                :unit,
                                :cost_price,
                                :sell_price,
                                :image_url,
                                :description,
                                "active"
                            )'
                        );

                        $productStmt->execute([
                            'sku'         => $sku,
                            'barcode'     => $item['barcode'] ?? null,
                            'name'        => $item['name'] ?? '',
                            'category_id' => !empty($item['category_id'])
                                ? (int) $item['category_id']
                                : null,
                            'supplier_id' => !empty($item['supplier_id'])
                                ? (int) $item['supplier_id']
                                : null,
                            'unit'        => $item['unit'] ?? 'cái',
                            'cost_price'  => (float) ($item['cost_price'] ?? 0),
                            'sell_price'  => (float) ($item['sell_price'] ?? 0),
                            'image_url'   => $imageUrl,
                            'description' => $item['description'] ?? null,
                        ]);

                        $productId = (int) $pdo->lastInsertId();

                        $inventoryStmt = $pdo->prepare(
                            'INSERT INTO inventory (
                                product_id,
                                quantity,
                                min_stock,
                                max_stock,
                                location
                            )
                            VALUES (
                                :product_id,
                                0,
                                :min_stock,
                                :max_stock,
                                :location
                            )'
                        );

                        $inventoryStmt->execute([
                            'product_id' => $productId,
                            'min_stock'  => (int) ($item['min_stock'] ?? 0),
                            'max_stock'  => (int) ($item['max_stock'] ?? 0),
                            'location'   => $item['location'] ?? null,
                        ]);
                    } else {
                        if ($productId <= 0) {
                            throw new \RuntimeException(
                                'Sản phẩm không hợp lệ.'
                            );
                        }
                    }

                    Inventory::lockForUpdate(
                        $pdo,
                        $productId
                    );

                    /*
                    * =====================================================
                    * 1. SẢN PHẨM ĐÃ TỒN TẠI
                    * =====================================================
                    */
                    if ($productId > 0) {
                        $productStmt = $pdo->prepare(
                            'SELECT id
                            FROM products
                            WHERE id = :id
                            AND deleted_at IS NULL
                            LIMIT 1'
                        );

                        $productStmt->execute([
                            'id' => $productId,
                        ]);

                        if (!$productStmt->fetch()) {
                            throw new \RuntimeException(
                                'Không tìm thấy sản phẩm cần nhập kho.'
                            );
                        }
                    }

                    /*
                    * =====================================================
                    * 3. KHÓA DÒNG TỒN KHO
                    * =====================================================
                    */
                    $inventory = Inventory::lockForUpdate(
                        $pdo,
                        $productId
                    );

                    if (!$inventory) {
                        throw new \RuntimeException(
                            'Không tìm thấy dữ liệu tồn kho của sản phẩm.'
                        );
                    }

                    /*
                    * =====================================================
                    * 4. CỘNG TỒN KHO
                    * =====================================================
                    */
                    Inventory::adjustQuantity(
                        $pdo,
                        $productId,
                        $qty
                    );

                    /*
                    * =====================================================
                    * 5. GHI LỊCH SỬ NHẬP KHO
                    * =====================================================
                    */
                    StockMovement::record($pdo, [
                        'product_id' => $productId,
                        'type'       => 'IN',
                        'quantity'   => $qty,
                        'unit_cost'  => $unitCost,
                        'ref_code'   => $refCode,
                        'reason'     => 'purchase',
                        'note'       => $note !== ''
                            ? $note
                            : 'Nhập kho',
                        'user_id'    => $userId,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Response::fail($e->getMessage());
        }

        Response::ok(
            ['ref_code' => $refCode],
            "Nhập kho thành công (Phiếu {$refCode})"
        );
    }

    /** Phiếu xuất kho: manual stock-out not tied to a POS sale (transfer / damage / other). */
    public function apiExport(Request $request): void
    {
        $items = (array) $request->input('items', []);
        $reason = (string) $request->input('reason', 'other');
        $note = (string) $request->input('note', '');

        if (empty($items)) {
            Response::fail('Vui lòng thêm ít nhất một sản phẩm.');
        }
        if (!in_array($reason, ['transfer', 'damage', 'other'], true)) {
            Response::fail('Lý do xuất kho không hợp lệ.');
        }

        $refCode = generate_ref_code('OUT');
        $userId = Auth::id();

        try {
            Database::transaction(function (PDO $pdo) use ($items, $refCode, $reason, $note, $userId) {
                foreach ($items as $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    $qty = (int) ($item['quantity'] ?? 0);
                    if ($productId <= 0 || $qty <= 0) {
                        throw new \RuntimeException('Sản phẩm hoặc số lượng không hợp lệ.');
                    }

                    $inv = Inventory::lockForUpdate($pdo, $productId);
                    if (!$inv || $inv['quantity'] < $qty) {
                        $have = $inv['quantity'] ?? 0;
                        throw new \RuntimeException("Không đủ hàng để xuất (còn {$have}, cần {$qty}).");
                    }

                    Inventory::adjustQuantity($pdo, $productId, -$qty);
                    StockMovement::record($pdo, [
                        'product_id' => $productId,
                        'type'       => 'OUT',
                        'quantity'   => $qty,
                        'ref_code'   => $refCode,
                        'reason'     => $reason,
                        'note'       => $note !== '' ? $note : null,
                        'user_id'    => $userId,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            Response::fail($e->getMessage());
        }

        Response::ok(['ref_code' => $refCode], "Xuất kho thành công (Phiếu {$refCode})");
    }

    /** Kiểm kê: reconcile counted quantity vs. system quantity, logging the delta as ADJUST. */
    public function apiAdjust(Request $request): void
    {
        $items = (array) $request->input('items', []);
        $note = (string) $request->input('note', '');
        if (empty($items)) {
            Response::fail('Vui lòng nhập số lượng kiểm kê cho ít nhất một sản phẩm.');
        }

        $refCode = generate_ref_code('ADJ');
        $userId = Auth::id();
        $changed = 0;

        Database::transaction(function (PDO $pdo) use ($items, $refCode, $note, $userId, &$changed) {
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $counted = (int) ($item['counted_quantity'] ?? -1);
                if ($productId <= 0 || $counted < 0) {
                    continue;
                }

                $inv = Inventory::lockForUpdate($pdo, $productId);
                if (!$inv) {
                    continue;
                }
                $delta = $counted - (int) $inv['quantity'];
                if ($delta === 0) {
                    continue;
                }

                Inventory::setQuantity($pdo, $productId, $counted);
                StockMovement::record($pdo, [
                    'product_id' => $productId,
                    'type'       => 'ADJUST',
                    'quantity'   => abs($delta),
                    'ref_code'   => $refCode,
                    'reason'     => 'count',
                    'note'       => sprintf(
                        '%s Lệch %s%d (hệ thống: %d, thực tế: %d).',
                        $note !== '' ? $note . ' — ' : '',
                        $delta > 0 ? '+' : '',
                        $delta,
                        $inv['quantity'],
                        $counted
                    ),
                    'user_id'    => $userId,
                ]);
                $changed++;
            }
        });

        Response::ok(['ref_code' => $refCode, 'changed' => $changed], "Đã ghi nhận kiểm kê ({$changed} sản phẩm có chênh lệch)");
    }
}
