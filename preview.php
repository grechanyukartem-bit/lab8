<?php

// preview.php

// Якщо сесії використовуються, стартуємо
session_start();

// Важливо: закриваємо запис у сесію перед запитом, щоб не блокувати файл сесії
session_write_close();

// URL до json.php
$jsonUrl = 'http://localhost:8082/дод.8/json.php';

// Налаштування контексту (опціонально, але корисно для таймауту)
$options = [
    'http' => [
        'method' => 'GET',
        'timeout' => 5 // чекати максимум 5 секунд
    ]
];
$context = stream_context_create($options);

// @ перед функцією пригнічує warning, якщо сервер не відповідає (ми обробимо це нижче)
$jsonData = @file_get_contents($jsonUrl, false, $context);

// Перевірка, чи отримали ми дані
if ($jsonData === false) {
    // Отримання останньої помилки (якщо є)
    $error = error_get_last();
    die('Помилка: не вдалося отримати дані з ' . $jsonUrl . '. <br>Деталі: ' . $error['message']);
}


// Перетворюємо JSON у PHP-масив
$surveys = json_decode($jsonData, true);

if ($surveys === null) {
    die('Помилка: отримані дані не є коректним JSON.');
}

// Початок HTML
echo '<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Перегляд анкет</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        ul { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>
<h1>Анкети користувачів</h1>';

if (!empty($surveys)) {
    echo '<table>
        <tr>
            <th>Ім’я</th>
            <th>Email</th>
            <th>Відповіді</th>
        </tr>';

    foreach ($surveys as $survey) {
        echo '<tr>';
        // Перевіряємо існування ключів, щоб уникнути помилок Undefined index
        $name = isset($survey['name']) ? $survey['name'] : '—';
        $email = isset($survey['email']) ? $survey['email'] : '—';
        $answers = isset($survey['answers']) ? $survey['answers'] : [];

        echo '<td>' . htmlspecialchars($name) . '</td>';
        echo '<td>' . htmlspecialchars($email) . '</td>';

        echo '<td>';
        if (is_array($answers)) {
            echo '<ul>';
            foreach ($answers as $key => $answer) {
                // Якщо відповідь теж масив (наприклад, чекбокси), перетворюємо в рядок
                $ansText = is_array($answer) ? implode(', ', $answer) : $answer;
                echo '<li><strong>' . htmlspecialchars($key) . ':</strong> ' . htmlspecialchars($ansText) . '</li>';
            }
            echo '</ul>';
        } else {
            echo htmlspecialchars($answers);
        }
        echo '</td>';

        echo '</tr>';
    }

    echo '</table>';
} else {
    echo '<p>Анкет не знайдено.</p>';
}

echo '</body></html>';
