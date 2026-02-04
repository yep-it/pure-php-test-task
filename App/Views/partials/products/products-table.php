<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 border-b text-left">Product Name</th>
                <th class="py-2 px-4 border-b text-left">Color Name</th>
                <th class="py-2 px-4 border-b text-left">Color Value</th>
                <th class="py-2 px-4 border-b text-left">Size Name</th>
                <th class="py-2 px-4 border-b text-left">Size Value</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 border-b">
                            <?= htmlspecialchars($product['product_name']) ?>
                        </td>
                        <td class="p-3 border-b">
                            <?= htmlspecialchars($product['field1_name'] ?? '-') ?>
                        </td>
                        <td class="p-3 border-b">
                            <?= htmlspecialchars($product['field1_value'] ?? '-') ?>
                        </td>
                        <td class="p-3 border-b">
                            <?= htmlspecialchars($product['field2_name'] ?? '-') ?>
                        </td>
                        <td class="p-3 border-b">
                            <?= htmlspecialchars($product['field2_value'] ?? '-') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="py-2 px-4 border-b text-center text-gray-500">No products found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>