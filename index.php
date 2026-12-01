<?php
/**
 * Historical Calendar Generator
 * Copyright (C) 2026 Evgueni Sytchev (Eugi Gufo)
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

declare(strict_types=1);

if (PHP_VERSION_ID < 80000) {
    http_response_code(500);
    exit('This application requires PHP 8.0 or later.');
}

require_once __DIR__ . '/src/Calendar.php';

use HistoricalCalendar\Calendar;

if (!extension_loaded('calendar')) {
    http_response_code(500);
    exit('The PHP calendar extension is required. Please enable ext-calendar.');
}

$yearInput = isset($_POST['year']) && is_string($_POST['year']) ? trim($_POST['year']) : '';
$isPostRequest = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$systemInput = !$isPostRequest
    ? 'catholic'
    : ((isset($_POST['calendar_system']) && is_string($_POST['calendar_system'])) ? $_POST['calendar_system'] : '');

$systemWasInvalid = !Calendar::isValidSystem($systemInput);
$calendarSystem = $systemWasInvalid ? 'catholic' : $systemInput;
$hasSubmitted = $isPostRequest;
$yearIsValid = $hasSubmitted && Calendar::isValidYearInput($yearInput);
$year = $yearIsValid ? Calendar::normaliseYear($yearInput) : null;

function hcg_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Generate printable Julian and Gregorian calendars with selected historical calendar reforms.">
    <title>Historical Calendar Generator</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/print.css" media="print">
</head>
<body class="calendar-page">
<header class="page-header">
    <h1>Historical Calendar Generator</h1>
    <p>Generate printable calendars for years from AD 1 to AD 32767.</p>
</header>

<main class="page-main">
    <form method="post" class="generator-form">
        <div class="form-row">
            <label for="year">Which year's calendar are you interested in?</label>
            <input
                type="text"
                inputmode="numeric"
                pattern="[0-9]+"
                name="year"
                id="year"
                class="yearask"
                value="<?= hcg_escape($yearInput) ?>"
                placeholder="Year (1–32767)"
                required
            >
        </div>

        <fieldset class="mode-selector">
            <legend>Choose the calendar system:</legend>
            <?php foreach (Calendar::systems() as $key => $details): ?>
                <label class="radio-option">
                    <input
                        type="radio"
                        name="calendar_system"
                        value="<?= hcg_escape($key) ?>"
                        <?= $calendarSystem === $key ? 'checked' : '' ?>
                    >
                    <span><?= hcg_escape($details['name']) ?></span>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="calendbutt">Show calendar</button>
            <button type="button" class="calendbutt reset-button" onclick="resetCalendar()">Reset</button>
        </div>
    </form>

    <?php if ($systemWasInvalid && $hasSubmitted): ?>
        <p class="message message--error">The selected calendar system was not recognised. Catholic European territories (1582 reform) have been selected instead.</p>
    <?php endif; ?>

    <?php if ($hasSubmitted && !$yearIsValid): ?>
        <p class="message message--error">
            The year &ldquo;<?= hcg_escape($yearInput) ?>&rdquo; is not valid. Enter a whole positive number from <?= Calendar::MIN_YEAR ?> to <?= Calendar::MAX_YEAR ?>.
        </p>
    <?php endif; ?>

    <?php if ($yearIsValid && $year !== null): ?>
        <button type="button" class="calendbutt print-button" onclick="window.print()">Print as PDF</button>

        <section class="calendar-print-area" aria-label="Calendar for <?= $year ?>">
            <h2>Calendar <?= $year ?></h2>
            <div class="calendar-system-label"><?= hcg_escape(Calendar::calendarLabel($year, $calendarSystem)) ?></div>

            <?php foreach (Calendar::monthNames() as $index => $monthName): ?>
                <section class="b-calendar b-calendar--many" aria-label="<?= hcg_escape($monthName) ?> <?= $year ?>">
                    <h3 class="b-calendar__title">
                        <span class="b-calendar__month"><?= hcg_escape($monthName) ?></span>
                        <span class="b-calendar__year"><?= $year ?></span>
                    </h3>
                    <?= Calendar::drawMonth($index + 1, $year, $calendarSystem) ?>
                </section>
            <?php endforeach; ?>

            <?php $transitionNote = Calendar::transitionNote($year, $calendarSystem); ?>
            <?php if ($transitionNote !== ''): ?>
                <p class="calendar-transition-note"><?= hcg_escape($transitionNote) ?></p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<footer class="page-footer">
    <p>Historical Calendar Generator · <a href="https://eugigufo.net/en/">Eugi Gufo</a></p>
</footer>
<script src="assets/js/calendar.js" defer></script>
</body>
</html>