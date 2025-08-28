<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<?php
$db = new mysqli("localhost", "root", "", "alfajri");
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$tableName = $_REQUEST['table'];
$sql = "SELECT * FROM " . $tableName;
$res = $db->query($sql);

if (!$res) {
    die("Error in SQL query: " . $db->error);
}

$fields = $res->fetch_fields();
$data = $res->fetch_all(MYSQLI_ASSOC);
?>

<!-- Header -->
<div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Dynamic Tables</h1>

    <!-- Table container -->
    <div class="overflow-x-auto rounded-lg shadow-lg bg-white w-full">
        <table class="min-w-full w-full border-collapse border border-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <?php foreach ($fields as $key => $value): ?>
                        <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">
                            <?php echo htmlspecialchars(ucfirst($value->name)); ?>
                        </th>
                    <?php endforeach ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($data as $row): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <?php foreach ($row as $key => $value): ?>
                            <td class="px-6 py-3 text-sm text-gray-700">
                                <?php echo htmlspecialchars($value); ?>
                            </td>
                        <?php endforeach ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$res->free_result();
$db->close();
?>