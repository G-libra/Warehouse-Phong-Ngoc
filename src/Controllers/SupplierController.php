<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Supplier;

final class SupplierController
{
    public function indexPage(Request $request): void
    {
        $search = (string) $request->query('search', '');
        $page = max(1, (int) $request->query('page', 1));

        Response::view('suppliers/index', [
            'pageTitle'  => 'Nhà cung cấp',
            'activeMenu' => 'suppliers',
            'result'     => Supplier::paginate($search, $page, 20),
            'search'     => $search,
        ]);
    }

    public function showPage(Request $request): void
    {
        $id = (int) $request->param('id');
        $supplier = Supplier::find($id);
        if (!$supplier) {
            Response::redirect('/suppliers');
        }

        Response::view('suppliers/show', [
            'pageTitle'  => $supplier['name'],
            'activeMenu' => 'suppliers',
            'supplier'   => $supplier,
            'history'    => Supplier::purchaseHistory($id),
        ]);
    }

    public function apiIndex(Request $request): void
    {
        $search = (string) $request->query('search', '');
        $page = max(1, (int) $request->query('page', 1));
        Response::ok(Supplier::paginate($search, $page, 20));
    }

    public function apiStore(Request $request): void
    {
        [$data, $errors] = $this->validated($request);
        if ($errors) {
            Response::validationError($errors);
        }
        $id = Supplier::create($data);
        Response::created(Supplier::find($id), 'Đã thêm nhà cung cấp');
    }

    public function apiUpdate(Request $request): void
    {
        $id = (int) $request->param('id');
        if (!Supplier::find($id)) {
            Response::notFound('Không tìm thấy nhà cung cấp.');
        }
        [$data, $errors] = $this->validated($request);
        if ($errors) {
            Response::validationError($errors);
        }
        Supplier::update($id, $data);
        Response::ok(Supplier::find($id), 'Đã lưu thay đổi');
    }

    public function apiDestroy(Request $request): void
    {
        $id = (int) $request->param('id');
        if (!Supplier::find($id)) {
            Response::notFound('Không tìm thấy nhà cung cấp.');
        }
        Supplier::delete($id);
        Response::ok(null, 'Đã xóa nhà cung cấp');
    }

    private function validated(Request $request): array
    {
        $v = Validator::make($request->all(), [
            'name'     => 'required|string|max:150',
            'phone'    => 'nullable|string|max:30',
            'email'    => 'nullable|email',
            'address'  => 'nullable|string|max:255',
            'tax_code' => 'nullable|string|max:50',
            'note'     => 'nullable|string',
            'status'   => 'nullable|in:active,inactive',
        ]);
        return $v->fails() ? [[], $v->errors()] : [$v->validated(), []];
    }
}
