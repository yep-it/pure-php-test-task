<?php

use App\Enums\UserPosition;

?>
<div class="overflow-x-auto mb-8">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-3 border">ID</th>
                <th class="p-3 border">Ім'я і прізвище</th>
                <th class="p-3 border">Посада</th>
                <th class="p-3 border">Додано</th>
                <th class="p-3 border">Оновлено</th>
                <th class="p-3 border">Дії</th>
            </tr>
        </thead>
        <tbody id="userTableBody">
        <?php /** @var array $users */
            foreach ($users as $user): ?>
                <tr class="border-b hover:bg-gray-50" id="row-<?= $user['id'] ?>">
                    <td class="p-3">
                        <?= htmlspecialchars($user['id']) ?>
                    </td>
                    <td class="p-3 name-cell">
                        <?= htmlspecialchars($user['full_name']) ?>
                    </td>
                    <td class="p-3 pos-cell" data-value="<?= htmlspecialchars($user['position']) ?>">
                        <?= htmlspecialchars(UserPosition::labelFor($user['position'])) ?>
                    </td>
                    <td class="p-3">
                        <?= $user['created_at'] ? date('d.m.y H:i', strtotime($user['created_at'])) : '' ?>
                    </td>
                    <td class="p-3">
                        <?= $user['updated_at'] ? date('d.m.y H:i', strtotime($user['updated_at'])) : '' ?>
                    </td>
                    <td class="p-3">
                        <button onclick="editUser(<?= $user['id'] ?>)"
                            class="text-blue-600 hover:underline mr-2">Оновити</button>
                        <button onclick="deleteUser(<?= $user['id'] ?>)"
                            class="text-red-600 hover:underline">Видалити</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>