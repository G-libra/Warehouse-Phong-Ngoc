<?php
/** @var array $users */
$roleLabel = [
    'admin'    => 'Quản trị viên',
    'manager'  => 'Quản lý kho',
    'cashier'  => 'Nhân viên bán hàng',
    'customer' => 'Khách hàng',
    'viewer'   => 'Chỉ xem',
];

$roleColor = [
    'admin'    => 'bg-accent/10 text-accent',
    'manager'  => 'bg-brand/10 text-brand',
    'cashier'  => 'bg-ok/10 text-ok',
    'customer' => 'bg-accent/10 text-accent',
    'viewer'   => 'bg-muted/10 text-muted',
];
?>
<div class="flex justify-end mb-5">
  <a href="/users/create" class="h-10 px-4 rounded-md bg-accent hover:bg-accent-hover text-white text-[13.5px] font-semibold flex items-center">+ Thêm người dùng</a>
</div>

<div class="bg-surface rounded-lg border border-line overflow-hidden">
  <table class="w-full text-[13.5px]">
    <thead>
      <tr class="bg-[#F0F2F1] text-muted text-left">
        <th class="px-5 py-2.5 font-semibold">Tên đăng nhập</th>
        <th class="px-5 py-2.5 font-semibold">Họ tên</th>
        <th class="px-5 py-2.5 font-semibold">Vai trò</th>
        <th class="px-5 py-2.5 font-semibold">Trạng thái</th>
        <th class="px-5 py-2.5 font-semibold w-32">Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr class="border-b border-[#EDEFEE] hover:bg-[#FAFBFA]">
          <td class="px-5 py-3 font-medium tabular"><?= e($u['username']) ?></td>
          <td class="px-5 py-3"><?= e($u['full_name']) ?></td>
          <td class="px-5 py-3"><span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium <?= $roleColor[$u['role']] ?? '' ?>"><?= e($roleLabel[$u['role']] ?? $u['role']) ?></span></td>
          <td class="px-5 py-3">
            <?= $u['status'] === 'active'
              ? '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-ok/10 text-ok">Hoạt động</span>'
              : '<span class="inline-flex px-2 py-0.5 rounded-full text-[12px] font-medium bg-muted/10 text-muted">Đã khóa</span>' ?>
          </td>
          <td class="px-5 py-3">
            <div class="flex gap-2">
              <a href="/users/<?= $u['id'] ?>/edit" class="text-[12.5px] font-medium text-accent hover:underline">Sửa</a>
              <?php if ((int) $u['id'] !== (int) ($currentUser['id'] ?? 0)): ?>
                <button
                    type="button"
                    data-delete-url="/api/users/<?= $u['id'] ?>"
                    data-delete-label="người dùng &quot;<?= e($u['username']) ?>&quot;"
                    class="text-[12.5px] font-medium text-bad hover:underline"
                  >
                    Xóa
                </button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
