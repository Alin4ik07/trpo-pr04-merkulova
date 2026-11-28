<?php
// Включаем отображение ошибок для локальной разработки
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/functions.php';

// Проверка работы сервера
$appVersion = '1.0.0-beta';
$currentDate = date('d.m.Y H:i');

$errors = [];
$formData = [
    'name' => '',
    'email' => '',
    'experience' => '',
    'department' => ''
];

// 1. ОБРАБОТКА POST-ЗАПРОСА (Отправка формы)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['name']       = trim($_POST['name'] ?? '');
    $formData['email']      = trim($_POST['email'] ?? '');
    $formData['experience'] = trim($_POST['experience'] ?? '');
    $formData['department'] = trim($_POST['department'] ?? '');

    $errors = validateForm($formData);

    if (empty($errors)) {
        $successMessage = "Сотрудник " . e($formData['name']) . " успешно прошёл проверку!";
    }
}

// 2. ОБРАБОТКА GET-ПАРАМЕТРА (Фильтрация таблицы)
$employees = loadEmployees(__DIR__ . '/../dataset/employees.csv');
$filterDepartment = trim($_GET['department'] ?? '');

if ($filterDepartment !== '') {
    $employees = array_filter($employees, function($emp) use ($filterDepartment) {
        return $emp['department'] === $filterDepartment;
    });
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление сотрудниками</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; }
        section { background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #dee2e6; }
        label { display: block; margin-bottom: 1rem; font-weight: 500; }
        input, select { display: block; width: 100%; max-width: 400px; padding: 0.5rem; margin-top: 0.25rem; border: 1px solid #ced4da; border-radius: 4px; }
        button { background: #0d6efd; color: #fff; border: none; padding: 0.6rem 1.2rem; border-radius: 4px; cursor: pointer; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; background: #fff; }
        th, td { padding: 0.75rem; border: 1px solid #dee2e6; text-align: left; }
        th { background: #e9ecef; }
    </style>
</head>
<body>
    <main class="container">
        <header>
            <small>Версия приложения: <?= e($appVersion) ?> | Время сервера: <?= e($currentDate) ?></small>
        </header>

        <h1>Панель управления сотрудниками</h1>

        <!-- Вывод ошибок или успеха -->
        <?php if (!empty($errors)): ?>
            <div style="background-color: #ffdddd; color: #900; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <strong>Исправьте ошибки в форме:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (isset($successMessage)): ?>
            <div style="background-color: #ddffdd; color: #060; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <?= $successMessage ?>
            </div>
        <?php endif; ?>

        <!-- ФОРМА (POST) -->
        <section>
            <h2>Добавить сотрудника</h2>
            <form action="index.php" method="POST">
                <label>
                    ФИО сотрудника:
                    <input type="text" name="name" value="<?= e($formData['name']) ?>">
                </label>

                <label>
                    Электронная почта:
                    <input type="text" name="email" value="<?= e($formData['email']) ?>">
                </label>

                <label>
                    Отдел:
                    <select name="department">
                        <option value="">-- Выберите отдел --</option>
                        <option value="Разработка" <?= $formData['department'] === 'Разработка' ? 'selected' : '' ?>>Разработка</option>
                        <option value="Аналитика" <?= $formData['department'] === 'Аналитика' ? 'selected' : '' ?>>Аналитика</option>
                        <option value="Тестирование" <?= $formData['department'] === 'Тестирование' ? 'selected' : '' ?>>Тестирование</option>
                        <option value="Поддержка" <?= $formData['department'] === 'Поддержка' ? 'selected' : '' ?>>Поддержка</option>
                    </select>
                </label>

                <label>
                    Опыт работы (лет):
                    <input type="number" name="experience" value="<?= e($formData['experience']) ?>">
                </label>

                <button type="submit">Сохранить запись</button>
            </form>
        </section>

        <!-- ТАБЛИЦА С ФИЛЬТРАЦИЕЙ (GET) -->
        <section>
            <h2>Список сотрудников</h2>
            
            <form method="GET" action="index.php">
                <label for="department">Фильтр по отделу:</label>
                <select name="department" id="department" onchange="this.form.submit()">
                    <option value="">-- Все отделы --</option>
                    <option value="Разработка" <?= $filterDepartment === 'Разработка' ? 'selected' : '' ?>>Разработка</option>
                    <option value="Аналитика" <?= $filterDepartment === 'Аналитика' ? 'selected' : '' ?>>Аналитика</option>
                    <option value="Тестирование" <?= $filterDepartment === 'Тестирование' ? 'selected' : '' ?>>Тестирование</option>
                    <option value="Поддержка" <?= $filterDepartment === 'Поддержка' ? 'selected' : '' ?>>Поддержка</option>
                </select>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Отдел</th>
                        <th>Опыт (лет)</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr><td colspan="5">Сотрудники не найдены.</td></tr>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td><?= e($emp['id']) ?></td>
                                <td><?= e($emp['name']) ?></td>
                                <td><?= e($emp['department']) ?></td>
                                <td><?= e((string)$emp['experience']) ?></td>
                                <td><?= e($emp['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
