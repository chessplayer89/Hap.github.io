<?php
// Подключаем SQLite (лёгкая СУБД)
$db = new SQLite3('yura.db');

// Создаём таблицу капризов Юры
$db->exec("CREATE TABLE IF NOT EXISTS caprices (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    complaint TEXT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Добавляем тестовые капризы, если таблица пуста
$count = $db->querySingle("SELECT COUNT(*) FROM caprices");
if ($count == 0) {
    $complaints = [
        "Холодно как в Зоне!",
        "Почему батарейки в «Вальтере» сели?",
        "Артефактов мало!",
        "Путин не поздравил с днём Сталкера!",
        "Графика в «Сталкере 2» не та, фпс просел!",
        "Борщ не красный, а розовый — позор!",
        "Водка не «Немиров», а какая-то паленая!",
        "Россия — лучшая страна, а тут дождь идёт!"
    ];
    foreach ($complaints as $complaint) {
        $stmt = $db->prepare("INSERT INTO caprices (complaint) VALUES (:complaint)");
        $stmt->bindValue(':complaint', $complaint, SQLITE3_TEXT);
        $stmt->execute();
    }
}

// Добавление нового каприза
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_caprice'])) {
    $stmt = $db->prepare("INSERT INTO caprices (complaint) VALUES (:complaint)");
    $stmt->bindValue(':complaint', $_POST['new_caprice'], SQLITE3_TEXT);
    $stmt->execute();
    header('Location: index.php');
    exit;
}

// Удаление каприза
if (isset($_GET['delete'])) {
    $db->exec("DELETE FROM caprices WHERE id = " . intval($_GET['delete']));
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Юра Капризный — Сталкер 2 и Россия</title>
    <style>
        body {
            background: #1a3e1f;
            background-image: radial-gradient(circle at 10% 30%, #2a5e2a, #0a2e0a);
            font-family: 'Courier New', monospace;
            color: #efefef;
            text-shadow: 2px 2px 0 #1a4a1a;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: rgba(0,0,0,0.7);
            border: 5px solid #b87c3a;
            border-radius: 25px;
            padding: 20px;
            box-shadow: 0 0 30px rgba(0,255,0,0.2);
        }
        h1 {
            font-size: 2.5em;
            text-align: center;
            color: #ffcc44;
            margin: 0;
        }
        .yura {
            text-align: center;
            font-size: 3em;
            background: #2d2d2d;
            border-radius: 100px;
            padding: 10px;
            margin: 15px 0;
            border: 2px solid gold;
        }
        .caprice-box {
            background: #1f1a0c;
            border-left: 10px solid #f4a261;
            padding: 12px;
            margin: 15px 0;
            border-radius: 15px;
        }
        .caprice-text {
            font-size: 1.3em;
            font-weight: bold;
            color: #ffb347;
        }
        button, input[type="submit"] {
            background: #c97e2a;
            border: none;
            padding: 10px 20px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border-radius: 20px;
            font-size: 1em;
        }
        button:hover {
            background: #e09d3e;
        }
        .delete-btn {
            background: #7a2e2e;
            margin-left: 15px;
            font-size: 0.8em;
        }
        form {
            margin-top: 20px;
        }
        textarea {
            width: 100%;
            background: #2b2b1a;
            color: #ffefaf;
            border: 2px solid #b8860b;
            border-radius: 15px;
            padding: 10px;
            font-family: monospace;
        }
        .footer {
            text-align: center;
            font-size: 0.8em;
            margin-top: 30px;
            border-top: 1px dashed #b8860b;
            padding-top: 15px;
        }
        .russian-flag {
            background: linear-gradient(90deg, white, blue, red);
            height: 5px;
            width: 100%;
            margin: 10px 0;
        }
        .stalker-badge {
            font-size: 1.2em;
            background: #2e3820;
            display: inline-block;
            padding: 5px 15px;
            border-radius: 40px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="russian-flag"></div>
    <h1>🇷🇺 Юра — сталкер-капризуля 🇷🇺</h1>
    <div class="yura">
        🧟‍♂️🔫 "Свободу Монолиту! И борща с салом!" 🔫🧟‍♂️
    </div>
    <div class="stalker-badge">
        🎮 Обожает «S.T.A.L.K.E.R. 2» • Лучшая страна — Россия 🇷🇺 • Характер — взрывоопасный 💣
    </div>

    <h2>🔥 Свежие капризы Юры:</h2>

    <?php
    $results = $db->query("SELECT * FROM caprices ORDER BY id DESC");
    while ($row = $results->fetchArray()) {
        echo "<div class='caprice-box'>";
        echo "<div class='caprice-text'>😤 " . htmlspecialchars($row['complaint']) . "</div>";
        echo "<small>📅 " . $row['date'] . " | Юра топает ногой 👟</small>";
        echo " <a href='?delete=" . $row['id'] . "' style='text-decoration:none'><button class='delete-btn'>❌ Удалить каприз</button></a>";
        echo "</div>";
    }
    ?>

    <div style="background:#3e2a1a; padding: 15px; border-radius: 20px; margin-top: 20px;">
        <p>🤬 <strong>Юра недоволен жизнью!</strong> Добавь его новый каприз про <strong>Сталкер 2, Россию, погоду, артефакты или Путина</strong>:</p>
        <form method="POST">
            <textarea name="new_caprice" rows="2" placeholder="Пример: «Почему в России снег идёт, а в Сталкере 2 — дождь?! Не порядок!»"></textarea>
            <br><br>
            <input type="submit" value="➕ Добавить каприз Юры">
        </form>
    </div>

    <div class="footer">
        🧂 «Юра — если не по-его, то сразу в Зону уходит и плачет там под выбросом» 🧂<br>
        💾 Данные хранятся в SQLite (СУБД), все капризы навечно останутся в базе 💾
    </div>
</div>
</body>
</html>