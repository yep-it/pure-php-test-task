<?php

use App\Enums\UserPosition;

?>
<div class="bg-gray-50 p-4 rounded border">
    <h2 class="text-xl font-semibold mb-4" id="formTitle">Додавання нового користувача</h2>
    <form id="userForm" class="space-y-4">
        <input type="hidden" id="userId" name="id">

        <div>
            <label class="block text-gray-700">Ім'я і прізвище</label>
            <input type="text" id="fullName"
                class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                placeholder="Тарас Шевченко">
        </div>

        <div>
            <label class="block text-gray-700">Посада</label>
            <select id="position" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
                <?php foreach (UserPosition::options() as $value => $label): ?>
                    <option value="<?= htmlspecialchars($value) ?>">
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Зберегти</button>
            <button type="button" onclick="resetForm()"
                class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 hidden"
                id="cancelBtn">Відмінити</button>
        </div>
    </form>
</div>