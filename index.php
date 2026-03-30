<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\CharacterManager;

$modifierResult = null;
$levelResult = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $manager = new CharacterManager();

    if (isset($_POST['stat_value']) && $_POST['stat_value'] !== '') {
        $statValue = (int)$_POST['stat_value'];
        try {
            $modifier = $manager->calculateModifier($statValue);
            $modifierResult = ($modifier > 0 ? "+" : "") . $modifier;
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }

    if (isset($_POST['xp_value']) && $_POST['xp_value'] !== '') {
        $xpValue = (int)$_POST['xp_value'];
        try {
            $levelResult = $manager->calculateLevel($xpValue);
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character Stats Manager</title>
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg: #0f172a;
            --surface: #1e293b;
            --text: #f8fafc;
            --error: #ef4444;
            --success: #22c55e;
        }
        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background-color: var(--surface);
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
        }
        h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.5rem;
            color: var(--primary);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #cbd5e1;
        }
        input[type="number"] {
            width: 100%;
            padding: 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #334155;
            background-color: #0f172a;
            color: var(--text);
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
        }
        button {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 0.5rem;
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: var(--primary-hover);
        }
        .result-box {
            margin-top: 1.5rem;
            padding: 1rem;
            border-radius: 0.5rem;
            background-color: #0f172a;
            border: 1px solid #334155;
        }
        .error {
            color: var(--error);
            margin-top: 1rem;
            font-size: 0.875rem;
            text-align: center;
        }
        .success-text {
            color: var(--success);
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Character Stats Manager</h1>

    <form method="POST">
        <div class="form-group">
            <label for="stat_value">Значення характеристики (1-100)</label>
            <input type="number" id="stat_value" name="stat_value" min="1" max="150" placeholder="Наприклад: 75">
        </div>

        <div class="form-group">
            <label for="xp_value">Очки досвіду (XP)</label>
            <input type="number" id="xp_value" name="xp_value" min="0" placeholder="Наприклад: 2500">
        </div>

        <button type="submit" id="calculate_btn">Зробити розрахунок</button>
    </form>

    <?php if ($error): ?>
        <div class="error" id="error_message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($modifierResult !== null || $levelResult !== null): ?>
        <div class="result-box" id="result_box">
            <?php if ($modifierResult !== null): ?>
                <p>Модифікатор: <span class="success-text" id="modifier_result"><?= htmlspecialchars($modifierResult) ?></span></p>
            <?php endif; ?>
            
            <?php if ($levelResult !== null): ?>
                <p>Рівень: <span class="success-text" id="level_result"><?= htmlspecialchars($levelResult) ?></span></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
