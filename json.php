<?php
// json.php
header('Content-Type: application/json; charset=utf-8');

$csvFile = 'survey_results.csv'; 
$results = [];

if (file_exists($csvFile)) {
    if (($handle = fopen($csvFile, "r")) !== FALSE) {
        // Визначаємо розділювач
        $firstLine = fgets($handle);
        $separator = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($handle);

        $headers = fgetcsv($handle, 1000, $separator);

        while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
            if (count($headers) !== count($data)) continue;

            $row = array_combine($headers, $data);
            
            $survey = [
                'name'    => '—',
                'email'   => '—',
                'answers' => []
            ];

            foreach ($row as $key => $value) {
                $cleanKey = trim($key);
                $cleanValue = trim($value);

                // ЛОГІКА РОЗПОДІЛУ (згідно з твоїм скріншотом):
                // 1. Якщо ключ містить "Artem" (або це перша колонка з ім'ям)
                if ($cleanKey === 'Artem') {
                    $survey['name'] = $cleanValue;
                } 
                // 2. Якщо ключ схожий на email
                elseif (strpos($cleanKey, '@') !== false) {
                    $survey['email'] = $cleanValue;
                } 
                // 3. Якщо це дата/час (перша колонка на скріншоті) — ігноруємо або в відповіді
                elseif (preg_match('/^\d{4}-\d{2}-\d{2}/', $cleanKey)) {
                    // можна пропустити дату, щоб не захаращувати відповіді
                }
                // 4. Все інше — у відповіді
                else {
                    $survey['answers'][$cleanKey] = $cleanValue;
                }
            }
            $results[] = $survey;
        }
        fclose($handle);
    }
}

echo json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
