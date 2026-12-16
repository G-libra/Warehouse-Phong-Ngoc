<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Category;

final class CategoryController
{
    public function indexPage(Request $request): void
    {
        Response::view('categories/index', [
            'pageTitle'  => 'Danh mục',
            'activeMenu' => 'categories',
            'categories' => Category::allWithProductCount(),
        ]);
    }

    public function apiIndex(Request $request): void
    {
        Response::ok(Category::allWithProductCount());
    }

    public function apiStore(Request $request): void
    {
        [$data, $errors] = $this->validated($request);
        if ($errors) {
            Response::validationError($errors);
        }
        $data['slug'] = slugify($data['name']);
        $id = Category::create($data);
        Response::created(Category::find($id), 'Đã tạo danh mục');
    }

    public function apiUpdate(Request $request): void
    {
        $id = (int) $request->param('id');
        if (!Category::find($id)) {
            Response::notFound('Không tìm thấy danh mục.');
        }
        [$data, $errors] = $this->validated($request);
        if ($errors) {
            Response::validationError($errors);
        }
        $data['slug'] = slugify($data['name']);
        Category::update($id, $data);
        Response::ok(Category::find($id), 'Đã lưu thay đổi');
    }

    public function apiDestroy(Request $request): void
    {
        $id = (int) $request->param('id');
        if (!Category::find($id)) {
            Response::notFound('Không tìm thấy danh mục.');
        }
        Category::delete($id);
        Response::ok(null, 'Đã xóa danh mục');
    }

    private function validated(Request $request): array
    {
        $v = Validator::make($request->all(), [
            'name'        => 'required|string|max:120',
            'parent_id'   => 'nullable|integer',
            'description' => 'nullable|string',
        ]);
        return $v->fails() ? [[], $v->errors()] : [$v->validated(), []];
    }
}
