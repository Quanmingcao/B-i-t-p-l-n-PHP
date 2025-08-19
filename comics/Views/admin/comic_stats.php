<div class="stats-container">
    <h2>Thống kê truyện</h2>

    <div class="stats-grid">
        <!-- Form lọc -->
        <div class="filter-column">
            <form method="GET" action="index.php" class="filter-form">
                <input type="hidden" name="action" value="comic_stats">

                <label>Thể loại:
                    <select name="genre">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($genres as $g): ?>
                            <option value="<?= $g['id'] ?>" <?= ($genre == $g['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Tác giả:
                    <select name="author">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($authors as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= ($author == $a['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Tháng:
                    <input type="number" name="month" min="1" max="12" value="<?= htmlspecialchars($month) ?>">
                </label>

                <label>Năm:
                    <input type="number" name="year" min="2000" max="<?= date('Y') ?>"
                        value="<?= htmlspecialchars($year) ?>">
                </label>

                <button type="submit">Lọc</button>
            </form>
        </div>

        <!-- Biểu đồ -->
        <div class="chart-column">
            <h3>Biểu đồ thống kê</h3>
            <div class="chart-box">
                <canvas id="comicChart" width="400" height="400"></canvas>
            </div>
        </div>
    </div>

    <!-- Bảng -->
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Tiêu đề</th>
                <th>Lượt xem</th>
                <th>Tải xuống</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($top as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($c['title']) ?></td>
                    <td><?= (int)$c['view_count'] ?></td>
                    <td><?= (int)$c['download_count'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .stats-container {
        max-width: 1200px;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    .stats-container h2 {
        text-align: center;
        color: #4b227c;
        margin-bottom: 25px;
    }

    .stats-grid {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    /* Form lọc */
    .filter-column {
        flex: 1;
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .filter-form label {
        font-weight: bold;
        color: #333;
    }

    .filter-form select,
    .filter-form input {
        padding: 6px 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .filter-form button {
        padding: 8px 12px;
        background-color: #4b227c;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .filter-form button:hover {
        background-color: #3a1a61;
    }

    /* Biểu đồ */
    .chart-column {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .chart-box {
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Bảng */
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table th,
    .table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    .table th {
        background-color: #4b227c;
        color: #fff;
    }

    .table-striped tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f1f1;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('comicChart').getContext('2d');

    const labels = <?= json_encode(array_map(fn($c) => $c['title'], $top)) ?>;
    const viewData = <?= json_encode(array_map(fn($c) => (int)$c['view_count'], $top)) ?>;

    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                label: 'Lượt xem',
                data: viewData,
                backgroundColor: labels.map((_, i) => `hsl(${i * 60}, 70%, 60%)`),
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right'
                },
                title: {
                    display: true,
                    text: 'Tỉ lệ lượt xem các truyện',
                    color: '#4b227c',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });
</script>