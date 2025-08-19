<style>
    body {
        font-family: Arial, sans-serif;
        background: #fff;
        color: #333;
        margin: 20px;
    }

    h1 {
        text-align: center;
        color: #4b227c;
        margin-bottom: 20px;
    }

    .btn-add {
        display: inline-block;
        padding: 8px 14px;
        background: #4b227c;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background 0.2s;
    }

    .btn-add:hover {
        background: #371a5e;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    th,
    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    thead,
    tr:first-child {
        background: #4b227c;
        color: #fff;
    }

    tr:hover {
        background: #f9f7ff;
    }

    .btn {
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        font-size: 14px;
        transition: background 0.2s;
    }

    .btn-edit {
        background: #4b227c;
    }

    .btn-edit:hover {
        background: #371a5e;
    }

    .btn-delete {
        background: #d9534f;
    }

    .btn-delete:hover {
        background: #b52b27;
    }

    .btn-add {
        display: inline-block;
        padding: 8px 14px;
        background: #4b227c;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background 0.2s;
    }
</style>
<h1>Tác giả (Nguồn)</h1>

<p><a href="index.php?action=author_create" class="btn-add">➕ Thêm tác giả</a></p>

<div style="border: 1px solid #ccc; padding: 10px; border-radius: 6px; background: #fafafa;">

    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr style="background: #4b227c;">
            <th>ID</th>
            <th>Tên</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($authors as $a): ?>
            <tr>
                <td><?= (int)$a['id'] ?></td>
                <td><?= htmlspecialchars($a['name']) ?></td>
                <td><?= htmlspecialchars($a['created_at'] ?? '') ?></td>
                <td>
                    <a href="index.php?action=author_edit&id=<?= (int)$a['id'] ?>" class="btn btn-edit">Sửa</a> |
                    <a href="index.php?action=author_delete&id=<?= (int)$a['id'] ?>"
                        onclick="return confirm('Xoá tác giả?');" class="btn btn-delete">Xoá</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>