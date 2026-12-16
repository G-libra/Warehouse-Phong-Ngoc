<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Helpers\ExcelExporter;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Picqer\Barcode\BarcodeGeneratorPNG;
use PhpOffice\PhpSpreadsheet\IOFactory;

final class ProductController
{
    // ================= SSR PAGES =================

    public function indexPage(Request $request): void
    {
        $user = Auth::user();
        $role = $user['role'] ?? null;

        $filters = [
            'search'      => (string) $request->query('search', ''),
            'category_id' => $request->query('category_id')
                ?? $request->query('category'),
            'in_stock'    => 1,
        ];

        /*
         * Customer đã đăng ký và khách chưa đăng ký
         * đều chỉ được xem sản phẩm đang hoạt động.
         */
        if ($role === null || $role === 'customer') {
            $filters['status'] = 'active';
        }

        $page = max(1, (int) $request->query('page', 1));

        Response::view('products/index', [
            'pageTitle'  => 'Sản phẩm',
            'activeMenu' => 'products',
            'result'     => Product::paginate($filters, $page, 20),
            'categories' => Category::all(),
            'filters'    => $filters,
        ]);
    }
        public function showPage(Request $request): void
    {
        $product = Product::find(
            (int) $request->param('id')
        );

        if (!$product) {
            Response::notFound(
                'Không tìm thấy sản phẩm.'
            );
        }

        $user = Auth::user();
        $role = $user['role'] ?? null;

        /*
         * Guest và customer chỉ được xem
         * sản phẩm đang hoạt động.
         */
        if (
            ($role === null || $role === 'customer')
            && (($product['status'] ?? null) !== 'active')
        ) {
            Response::notFound(
                'Không tìm thấy sản phẩm.'
            );
        }

        Response::view('products/show', [
            'pageTitle'  => $product['name'] ?? 'Chi tiết sản phẩm',
            'activeMenu' => 'products',
            'product'    => $product,
        ]);
    }

    public function createPage(Request $request): void
    {
        Response::view('products/create', [
            'pageTitle'   => 'Thêm sản phẩm',
            'activeMenu'  => 'products',
            'categories'  => Category::all(),
            'suppliers'   => Supplier::all(),
            'suggestedSku' => generate_sku(),
        ]);
    }

    public function editPage(Request $request): void
    {
        $product = Product::find((int) $request->param('id'));

        if (!$product) {
            Response::redirect('/products');
        }

        Response::view('products/edit', [
            'pageTitle'  => 'Sửa sản phẩm',
            'activeMenu' => 'products',
            'product'    => $product,
            'categories' => Category::all(),
            'suppliers'  => Supplier::all(),
        ]);
    }

    /** GET /products/barcode/{code} — Code128 PNG used by print labels & the product edit page. */
    public function barcodeImage(Request $request): void
    {
        $code = (string) $request->param('code');
        $code = preg_replace('/[^a-zA-Z0-9\-]/', '', $code) ?? '';

        if ($code === '') {
            http_response_code(400);
            exit;
        }

        $generator = new BarcodeGeneratorPNG();

        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=86400');

        echo $generator->getBarcode(
            $code,
            $generator::TYPE_CODE_128,
            2,
            60
        );

        exit;
    }

    // ================= JSON API =================

    public function apiIndex(Request $request): void
    {
        $user = Auth::user();
        $role = $user['role'] ?? null;

        $filters = [
            'search'      => (string) $request->query('search', ''),
            'category_id' => $request->query('category_id')
                ?? $request->query('category'),
            'low_stock'   => $request->query('low_stock'),
            'in_stock'    => $request->query('in_stock'),
        ];

        /*
         * Customer đã đăng ký và khách chưa đăng ký
         * đều chỉ được xem sản phẩm đang hoạt động.
         */
        if ($role === null || $role === 'customer') {
            $filters['status'] = 'active';
        }

        $page = max(1, (int) $request->query('page', 1));
        $perPage = min(
            500,
            max(1, (int) $request->query('per_page', 20))
        );

        Response::ok(
            Product::paginate($filters, $page, $perPage)
        );
    }

    public function apiShow(Request $request): void
    {
        $product = Product::find((int) $request->param('id'));

        if (!$product) {
            Response::notFound('Không tìm thấy sản phẩm.');
        }

        $user = Auth::user();
        $role = $user['role'] ?? null;

        /*
         * Khách chưa đăng ký và customer chỉ được xem
         * sản phẩm đang hoạt động.
         */
        if (
            ($role === null || $role === 'customer')
            && (($product['status'] ?? null) !== 'active')
        ) {
            Response::notFound('Không tìm thấy sản phẩm.');
        }

        Response::ok($product);
    }

    public function apiLookupBarcode(Request $request): void
    {
        $barcode = (string) $request->query('barcode', '');
        $product = $barcode !== ''
            ? Product::findByBarcode($barcode)
            : null;

        if (!$product) {
            Response::notFound(
                'Không tìm thấy sản phẩm với mã vạch này.'
            );
        }

        $user = Auth::user();
        $role = $user['role'] ?? null;

        /*
         * Khách chưa đăng ký và customer không được
         * tra cứu sản phẩm đã ngừng hoạt động.
         */
        if (
            ($role === null || $role === 'customer')
            && (($product['status'] ?? null) !== 'active')
        ) {
            Response::notFound(
                'Không tìm thấy sản phẩm với mã vạch này.'
            );
        }

        Response::ok($product);
    }

    public function apiStore(Request $request): void
    {
        [$data, $errors] = $this->validateProduct($request);

        if ($errors) {
            Response::validationError($errors);
        }

        if ($data['sku'] === '') {
            $data['sku'] = generate_sku();
        }

        if (Product::skuExists($data['sku'])) {
            Response::validationError([
                'sku' => ['Mã SKU đã tồn tại.'],
            ]);
        }

        $imageUrl = $this->handleImageUpload($request);

        if ($imageUrl !== null) {
            $data['image_url'] = $imageUrl;
        }

        $data['user_id'] = Auth::id();

        $id = Product::create($data);

        Response::created(
            Product::find($id),
            'Đã tạo sản phẩm mới'
        );
    }

    public function apiUpdate(Request $request): void
    {
        $id = (int) $request->param('id');

        if (!Product::find($id)) {
            Response::notFound('Không tìm thấy sản phẩm.');
        }

        [$data, $errors] = $this->validateProduct($request);

        if ($errors) {
            Response::validationError($errors);
        }

        if (Product::skuExists($data['sku'], $id)) {
            Response::validationError([
                'sku' => ['Mã SKU đã tồn tại.'],
            ]);
        }

        $imageUrl = $this->handleImageUpload($request);

        if ($imageUrl !== null) {
            $data['image_url'] = $imageUrl;
        }

        Product::update($id, $data);

        Response::ok(
            Product::find($id),
            'Đã lưu thay đổi'
        );
    }

    public function apiDestroy(Request $request): void
    {
        $id = (int) $request->param('id');

        if (!Product::find($id)) {
            Response::notFound('Không tìm thấy sản phẩm.');
        }

        Product::softDelete($id);

        Response::ok(
            null,
            'Đã xóa sản phẩm'
        );
    }

    /** @return array{0:array,1:array} [validatedData, errors] */
    private function validateProduct(Request $request): array
    {
        $v = Validator::make($request->all(), [
            'sku'         => 'nullable|string|max:50',
            'barcode'     => 'nullable|string|max:50',
            'name'        => 'required|string|max:200',
            'category_id' => 'nullable|integer',
            'supplier_id' => 'nullable|integer',
            'unit'        => 'required|string|max:30',
            'cost_price'  => 'required|numeric|min:0',
            'sell_price'  => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
            'min_stock'   => 'nullable|integer|min:0',
            'max_stock'   => 'nullable|integer|min:0',
            'location'    => 'nullable|string|max:100',
        ]);

        if ($v->fails()) {
            return [[], $v->errors()];
        }

        return [$v->validated(), []];
    }

    private function handleImageUpload(Request $request): ?string
    {
        $file = $request->file('image');

        if (
            !$file
            || ($file['error'] ?? UPLOAD_ERR_NO_FILE)
                === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $config = Config::all();

        $error = validate_upload(
            $file,
            $config['upload']['max_size_mb']
        );

        if ($error) {
            Response::validationError([
                'image' => [$error],
            ]);
        }

        return store_upload(
            $file,
            $config['upload']['path'],
            $config['upload']['public_url']
        );
    }

    // ================= EXCEL EXPORT =================

    public function exportExcel(Request $request): void
    {
        $filters = [
            'search' => (string) $request->query('search', ''),
        ];

        $rows = Product::paginate(
            $filters,
            1,
            10000
        )['data'];

        $out = array_map(
            fn ($p) => [
                $p['sku'],
                $p['barcode'],
                $p['name'],
                $p['category_name'],
                $p['supplier_name'],
                $p['unit'],
                $p['cost_price'],
                $p['sell_price'],
                $p['quantity'],
                $p['status'],
            ],
            $rows
        );

        ExcelExporter::download(
            'san-pham.xlsx',
            [
                'SKU',
                'Mã vạch',
                'Tên sản phẩm',
                'Danh mục',
                'Nhà cung cấp',
                'Đơn vị',
                'Giá vốn',
                'Giá bán',
                'Tồn kho',
                'Trạng thái',
            ],
            $out
        );
    }
}