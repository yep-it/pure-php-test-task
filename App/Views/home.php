<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="<?= $csrfToken ?>">
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Управління користувачами</h1>

        <div id="formContainer">
            <?php require __DIR__ . '/partials/users/users-form.php'; ?>
        </div>

        <div id="tableContainer">
            <?php require __DIR__ . '/partials/users/users-table.php'; ?>
        </div>

        <div class="mt-8">
            <button id="loadProductsBtn"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Показати результат частини 2</button>
            <div id="productTableContainer" class="mt-4"></div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const form = document.getElementById('userForm');

        async function api(url, method, data) {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });
            return response.json();
        }

        async function refreshTable() {
            const response = await fetch('/users/table');
            document.getElementById('tableContainer').innerHTML = await response.text();
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('userId').value;
            const data = {
                id: id,
                full_name: document.getElementById('fullName').value,
                position: document.getElementById('position').value
            };

            const url = id ? '/users/update' : '/users/store';
            const result = await api(url, 'POST', data);

            if (result.success) {
                await refreshTable();
                resetForm();
            } else {
                alert(result.message);
            }
        });

        function editUser(id) {
            const row = document.getElementById(`row-${id}`);
            const name = row.querySelector('.name-cell').innerText.trim();
            const pos = row.querySelector('.pos-cell').dataset.value;

            document.getElementById('userId').value = id;
            document.getElementById('fullName').value = name;
            document.getElementById('position').value = pos;
            document.getElementById('formTitle').innerText = "Оновити данні користувача";
            document.getElementById('cancelBtn').classList.remove('hidden');
        }

        async function deleteUser(id) {
            if (!confirm('Ви впевнені?')) return;

            const result = await api('/users/delete', 'DELETE', { id: id });
            if (result.success) {
                await refreshTable();
            } else {
                alert(result.message);
            }
        }

        document.getElementById('loadProductsBtn').addEventListener('click', async () => {
            const response = await fetch('/products/table');
            document.getElementById('productTableContainer').innerHTML = await response.text();
        });

        function resetForm() {
            form.reset();
            document.getElementById('userId').value = '';
            document.getElementById('formTitle').innerText = "Додавання нового користувача";
            document.getElementById('cancelBtn').classList.add('hidden');
        }
    </script>
</body>

</html>