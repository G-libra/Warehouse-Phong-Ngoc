<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Customer;

final class CustomerController
{
    public function indexPage(Request $request): void
    {
        $search = (string) $request->query('search', '');
        $page = max(1, (int) $request->query('page', 1));

        Response::view('customers/index', [
            'pageTitle'  => 'Khách hàng',
            'activeMenu' => 'customers',
            'result'     => Customer::paginate(
                $search,
                $page,
                20
            ),
            'search'     => $search,
        ]);
    }

    public function showPage(Request $request): void
    {
        $id = (int) $request->param('id');
        $customer = Customer::find($id);

        if (!$customer) {
            Response::redirect('/customers');
            return;
        }

        Response::view('customers/show', [
            'pageTitle'  => $customer['name'],
            'activeMenu' => 'customers',
            'customer'   => $customer,
            'orders'     => Customer::orderHistory($id),
        ]);
    }

    public function apiIndex(Request $request): void
    {
        $search = (string) $request->query('search', '');
        $page = max(1, (int) $request->query('page', 1));

        Response::ok(
            Customer::paginate(
                $search,
                $page,
                20
            )
        );
    }

    public function apiStore(Request $request): void
    {
        [$data, $errors] = $this->validated($request);

        if ($errors) {
            Response::validationError($errors);
            return;
        }

        $id = Customer::create($data);

        Response::created(
            Customer::find($id),
            'Đã thêm khách hàng'
        );
    }

    public function apiUpdate(Request $request): void
    {
        $id = (int) $request->param('id');

        if (!Customer::find($id)) {
            Response::notFound(
                'Không tìm thấy khách hàng.'
            );
            return;
        }

        [$data, $errors] = $this->validated($request);

        if ($errors) {
            Response::validationError($errors);
            return;
        }

        Customer::update($id, $data);

        Response::ok(
            Customer::find($id),
            'Đã lưu thay đổi'
        );
    }

    public function apiDestroy(Request $request): void
    {
        $id = (int) $request->param('id');

        if (!Customer::find($id)) {
            Response::notFound(
                'Không tìm thấy khách hàng.'
            );
            return;
        }

        Customer::delete($id);

        Response::ok(
            null,
            'Đã xóa khách hàng'
        );
    }

    private function validated(Request $request): array
    {
        $v = Validator::make(
            $request->all(),
            [
                'name' =>
                    'required|string|max:150',

                'phone' =>
                    'nullable|string|max:30',

                'email' =>
                    'nullable|email',

                'address' =>
                    'nullable|string|max:255',
            ]
        );

        return $v->fails()
            ? [[], $v->errors()]
            : [$v->validated(), []];
    }
}