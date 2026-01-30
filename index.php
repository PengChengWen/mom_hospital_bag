<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

$categories = [
    '妈妈住院包' => [
        ['key' => 'mom_hospital_1', 'label' => '月子服2套'],
        ['key' => 'mom_hospital_2', 'label' => '哺乳内衣2件'],
        ['key' => 'mom_hospital_3', 'label' => '长筒袜2双'],
        ['key' => 'mom_hospital_4', 'label' => '防滑拖鞋1双'],
        ['key' => 'mom_hospital_5', 'label' => '月子帽1顶'],
        ['key' => 'mom_hospital_6', 'label' => '毛巾2张'],
        ['key' => 'mom_hospital_7', 'label' => '收腹带1个'],
        ['key' => 'mom_hospital_8', 'label' => '产褥垫2包'],
        ['key' => 'mom_hospital_9', 'label' => '刀纸2包'],
        ['key' => 'mom_hospital_10', 'label' => '超长夜用卫生巾1包'],
        ['key' => 'mom_hospital_11', 'label' => '安睡裤2包'],
        ['key' => 'mom_hospital_12', 'label' => '一次性内裤10条'],
        ['key' => 'mom_hospital_13', 'label' => '一次性马桶垫1包'],
        ['key' => 'mom_hospital_14', 'label' => '护肤品1套'],
        ['key' => 'mom_hospital_15', 'label' => '牙膏牙刷1套'],
        ['key' => 'mom_hospital_16', 'label' => '吸奶器1套'],
        ['key' => 'mom_hospital_17', 'label' => '储奶袋10个'],
        ['key' => 'mom_hospital_18', 'label' => '防溢乳垫10个'],
        ['key' => 'mom_hospital_19', 'label' => '吸管杯1个'],
        ['key' => 'mom_hospital_20', 'label' => '脸盆2个'],
        ['key' => 'mom_hospital_21', 'label' => '会阴清洗器1个'],
        ['key' => 'mom_hospital_22', 'label' => '出院衣物1套'],
    ],
    '宝宝住院包' => [
        ['key' => 'baby_hospital_1', 'label' => '包被2条'],
        ['key' => 'baby_hospital_2', 'label' => '浴巾2条'],
        ['key' => 'baby_hospital_3', 'label' => '52码衣服2-3套'],
        ['key' => 'baby_hospital_4', 'label' => '袜子2双'],
        ['key' => 'baby_hospital_5', 'label' => '胎帽2顶'],
        ['key' => 'baby_hospital_6', 'label' => '口水巾2条'],
        ['key' => 'baby_hospital_7', 'label' => '碗/硅胶勺1套'],
        ['key' => 'baby_hospital_8', 'label' => '小罐奶粉1个'],
        ['key' => 'baby_hospital_9', 'label' => '玻璃120ml奶瓶1个'],
        ['key' => 'baby_hospital_10', 'label' => '奶瓶清洗剂1瓶'],
        ['key' => 'baby_hospital_11', 'label' => '奶瓶刷1套'],
        ['key' => 'baby_hospital_12', 'label' => '一次性隔尿垫1包'],
        ['key' => 'baby_hospital_13', 'label' => 'NB码尿不湿1包'],
        ['key' => 'baby_hospital_14', 'label' => '碘伏棉签1盒'],
        ['key' => 'baby_hospital_15', 'label' => '肚脐贴1盒'],
        ['key' => 'baby_hospital_16', 'label' => '棉柔巾2包'],
        ['key' => 'baby_hospital_17', 'label' => '云柔巾2包'],
        ['key' => 'baby_hospital_18', 'label' => '婴儿湿巾2包'],
        ['key' => 'baby_hospital_19', 'label' => '折叠盆2个'],
        ['key' => 'baby_hospital_20', 'label' => '护臀膏1支'],
        ['key' => 'baby_hospital_21', 'label' => '抚触油/身体乳1瓶'],
        ['key' => 'baby_hospital_22', 'label' => '洗衣液、衣架一套'],
    ],
    '证件包' => [
        ['key' => 'docs_1', 'label' => '母子手册'],
        ['key' => 'docs_2', 'label' => '产检资料'],
        ['key' => 'docs_3', 'label' => '准生证'],
        ['key' => 'docs_4', 'label' => '双方身份证原件'],
        ['key' => 'docs_5', 'label' => '双方结婚证原件'],
        ['key' => 'docs_6', 'label' => '医保卡'],
        ['key' => 'docs_7', 'label' => '少量现金'],
    ],
    '妈妈产房包' => [
        ['key' => 'mom_labor_1', 'label' => '功能性饮料'],
        ['key' => 'mom_labor_2', 'label' => '面包/牛奶'],
        ['key' => 'mom_labor_3', 'label' => '手机'],
        ['key' => 'mom_labor_4', 'label' => '产褥垫1包'],
        ['key' => 'mom_labor_5', 'label' => '刀纸1包'],
        ['key' => 'mom_labor_6', 'label' => '吸管杯'],
        ['key' => 'mom_labor_7', 'label' => '安睡裤/姨妈巾'],
        ['key' => 'mom_labor_8', 'label' => '一次性内裤'],
    ],
    '宝宝产房包' => [
        ['key' => 'baby_labor_1', 'label' => '52码和尚衣1件'],
        ['key' => 'baby_labor_2', 'label' => '胎帽1件'],
        ['key' => 'baby_labor_3', 'label' => '包被1件'],
        ['key' => 'baby_labor_4', 'label' => 'NB码纸尿裤1片'],
    ],
];

$db = get_db();

$db->query(
    'CREATE TABLE IF NOT EXISTS checklist (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        item_key VARCHAR(64) NOT NULL UNIQUE,
        checked TINYINT(1) NOT NULL DEFAULT 0,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
);

$allKeys = [];
foreach ($categories as $items) {
    foreach ($items as $item) {
        $allKeys[] = $item['key'];
    }
}

$stmt = $db->prepare('INSERT IGNORE INTO checklist (item_key, checked) VALUES (?, 0)');
if ($stmt) {
    foreach ($allKeys as $key) {
        $stmt->bind_param('s', $key);
        $stmt->execute();
    }
    $stmt->close();
}

$result = $db->query('SELECT item_key, checked FROM checklist');
$checkedMap = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $checkedMap[$row['item_key']] = (int)$row['checked'];
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>待产包清单</title>
    <style>
        :root {
            --bg: #f5efe4;
            --card: #fff8ec;
            --accent: #c9a76a;
            --text: #4a3a1e;
            --muted: #7b6a47;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Microsoft YaHei", "PingFang SC", sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        .wrap {
            max-width: 1080px;
            margin: 24px auto 40px;
            padding: 0 16px;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
        header h1 {
            margin: 0;
            font-size: 28px;
            color: var(--text);
        }
        header p {
            margin: 8px 0 0;
            color: var(--muted);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }
        .card {
            background: var(--card);
            border: 2px dashed var(--accent);
            border-radius: 16px;
            padding: 16px 16px 8px;
            min-height: 220px;
        }
        .card h2 {
            margin: 0 0 8px;
            font-size: 18px;
            color: var(--text);
        }
        ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        li {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            border-bottom: 1px dashed rgba(201, 167, 106, 0.35);
        }
        li:last-child {
            border-bottom: none;
        }
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--accent);
        }
        .status {
            margin-top: 14px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            min-height: 18px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <h1>2025 最全待产包清单</h1>
            <p>勾选会自动保存到数据库</p>
        </header>

        <div class="grid">
            <?php foreach ($categories as $title => $items): ?>
                <section class="card">
                    <h2><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <ul>
                        <?php foreach ($items as $item): ?>
                            <?php $checked = !empty($checkedMap[$item['key']]); ?>
                            <li>
                                <input
                                    type="checkbox"
                                    data-key="<?php echo htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8'); ?>"
                                    <?php echo $checked ? 'checked' : ''; ?>
                                >
                                <span><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>

        <div class="status" id="status"></div>
    </div>

    <script>
        const statusEl = document.getElementById('status');
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');

        function showStatus(text, isError = false) {
            statusEl.textContent = text;
            statusEl.style.color = isError ? '#a03c2b' : '#7b6a47';
        }

        checkboxes.forEach((cb) => {
            cb.addEventListener('change', async () => {
                const key = cb.dataset.key;
                const checked = cb.checked ? 1 : 0;
                try {
                    const resp = await fetch('save.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `item_key=${encodeURIComponent(key)}&checked=${checked}`
                    });
                    const data = await resp.json();
                    if (!data.ok) {
                        throw new Error(data.message || '保存失败');
                    }
                    showStatus('已保存');
                    setTimeout(() => showStatus(''), 1200);
                } catch (err) {
                    showStatus(err.message || '保存失败', true);
                }
            });
        });
    </script>
</body>
</html>

