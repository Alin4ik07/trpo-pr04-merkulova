<?php
// Безопасный вывод данных (защита от XSS-атак)
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Преобразование одной строки CSV в удобную структуру данных
function formatEmployeeRow(array $row): array {
    return [
        'id'         => trim($row[0] ?? ''),
        'name'       => trim($row[1] ?? ''),
        'department' => trim($row[2] ?? ''),
        'experience' => (int)($row[3] ?? 0),
        'email'      => trim($row[4] ?? '')
    ];
}

// Чтение сотрудников из CSV с разделителем ";" (с явным параметром escape для PHP 8.5)
function loadEmployees(string $filePath): array {
    $employees = [];
    if (!file_exists($filePath)) {
        return [];
    }

    if (($handle = fopen($filePath, "r")) !== FALSE) {
        // Пропускаем первую строчку с заголовками
        fgetcsv($handle, 1000, ";", '"', "\\"); 
        
        while (($data = fgetcsv($handle, 1000, ";", '"', "\\")) !== FALSE) {
            if (count($data) < 5) continue;
            $employees[] = formatEmployeeRow($data);
        }
        fclose($handle);
    }
    return $employees;
}

// Серверная валидация полей формы
function validateForm(array $input): array {
    $errors = [];

    if (empty($input['name'])) {
        $errors['name'] = 'Поле ФИО обязательно для заполнения.';
    } elseif (strlen($input['name']) < 3) {
        $errors['name'] = 'ФИО должно содержать минимум 3 символа.';
    }

    if (empty($input['email'])) {
        $errors['email'] = 'Укажите ваш email.';
    } elseif (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Некорректный формат email.';
    }

    if ($input['experience'] === '') {
        $errors['experience'] = 'Укажите опыт работы.';
    } else {
        $exp = (int)$input['experience'];
        if ($exp < 0 || $exp > 50) {
            $errors['experience'] = 'Опыт работы должен быть от 0 до 50 лет.';
        }
    }

    if (empty($input['department'])) {
        $errors['department'] = 'Выберите отдел.';
    }

    return $errors;
}
