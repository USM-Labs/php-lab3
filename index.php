<?php

declare(strict_types=1);

$currentDay = (int) date('N');
$dayNames = [
    1 => 'Понедельник',
    2 => 'Вторник',
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6 => 'Суббота',
    7 => 'Воскресенье',
];

$johnSchedule = in_array($currentDay, [1, 3, 5], true) ? '8:00-12:00' : 'Нерабочий день';
$janeSchedule = in_array($currentDay, [2, 4, 6], true) ? '12:00-16:00' : 'Нерабочий день';

function buildForLoopRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;

    for ($i = 0; $i <= 5; $i++) {
        $a += 10;
        $b += 5;
        $rows[] = ['step' => $i, 'a' => $a, 'b' => $b];
    }

    return $rows;
}

function buildWhileLoopRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;
    $i = 0;

    while ($i <= 5) {
        $a += 10;
        $b += 5;
        $rows[] = ['step' => $i, 'a' => $a, 'b' => $b];
        $i++;
    }

    return $rows;
}

function buildDoWhileLoopRows(): array
{
    $rows = [];
    $a = 0;
    $b = 0;
    $i = 0;

    do {
        $a += 10;
        $b += 5;
        $rows[] = ['step' => $i, 'a' => $a, 'b' => $b];
        $i++;
    } while ($i <= 5);

    return $rows;
}

function renderLoopTable(string $title, array $rows): string
{
    $html = "<h3>{$title}</h3>";
    $html .= '<table><thead><tr><th>Шаг</th><th>a</th><th>b</th></tr></thead><tbody>';

    foreach ($rows as $row) {
        $html .= sprintf(
            '<tr><td>%d</td><td>%d</td><td>%d</td></tr>',
            $row['step'],
            $row['a'],
            $row['b']
        );
    }

    $last = end($rows);
    $html .= '</tbody></table>';
    $html .= sprintf('<p><strong>End of the loop:</strong> a = %d, b = %d</p>', $last['a'], $last['b']);

    return $html;
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа №3</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px; line-height: 1.5; color: #202124; }
        table { border-collapse: collapse; width: 100%; max-width: 760px; margin: 16px 0 28px; }
        th, td { border: 1px solid #c8ccd1; padding: 10px 12px; text-align: left; }
        th { background: #f1f3f4; }
        .note { background: #eef7f2; border-left: 4px solid #2f855a; padding: 12px; max-width: 760px; }
    </style>
</head>
<body>
    <h1>Лабораторная работа №3. Управляющие конструкции</h1>

    <section>
        <h2>Расписание на основе текущего дня</h2>
        <p class="note">Сегодня: <?= htmlspecialchars($dayNames[$currentDay], ENT_QUOTES, 'UTF-8') ?>.</p>
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Фамилия Имя</th>
                    <th>График работы</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>John Styles</td>
                    <td><?= htmlspecialchars($johnSchedule, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Jane Doe</td>
                    <td><?= htmlspecialchars($janeSchedule, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            </tbody>
        </table>
    </section>

    <section>
        <h2>Циклы</h2>
        <?= renderLoopTable('for', buildForLoopRows()) ?>
        <?= renderLoopTable('while', buildWhileLoopRows()) ?>
        <?= renderLoopTable('do-while', buildDoWhileLoopRows()) ?>
    </section>
</body>
</html>
