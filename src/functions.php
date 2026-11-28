<?php
// Безопасный вывод данных (защита от XSS-атак)
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Чтение сотрудников из CSV с разделителем ";"
function loadEmployees(string $filePath): array {
    $employees = [];
    if (!file_exists($filePath)) {
        return [];
    }

    if (($handle = fopen($filePath, "r")) !== FALSE) {
        // Пропускаем первую строчку с заголовками, учитывая разделитель ";"
        fgetcsv($handle, 1000, ";"); 
        
        while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
            if (count($data) < 5) continue;

            $employees[] = [
                'id'         => trim($data[0] ?? ''),
                'name'       => trim($data[1] ?? ''),
                'department' => trim($data[2] ?? ''),
                'experience' => (int)($data[3] ?? 0),
                'email'      => trim($data[4] ?? '')
            ];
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
    } elseif (mb_strlen($input['name']) < 3) {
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
