<?php

declare(strict_types=1);

function app_config(): array
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }

    return $config;
}

function app_url(string $path = ''): string
{
    $baseUrl = rtrim(app_config()['base_url'], '/');
    $path = ltrim($path, '/');
    return $path === '' ? $baseUrl : $baseUrl . '/' . $path;
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function grade_from_marks(float $marks): string
{
    return match (true) {
        $marks >= 90 => 'O',
        $marks >= 80 => 'A+',
        $marks >= 70 => 'A',
        $marks >= 60 => 'B+',
        $marks >= 50 => 'B',
        default => 'RA',
    };
}

function grade_points(float $marks): float
{
    return match (true) {
        $marks >= 90 => 10.0,
        $marks >= 80 => 9.0,
        $marks >= 70 => 8.0,
        $marks >= 60 => 7.0,
        $marks >= 50 => 6.0,
        default => 0.0,
    };
}

function recalculate_gpa(PDO $pdo, int $studentId): float
{
    $stmt = $pdo->prepare('SELECT marks, credits FROM subjects WHERE student_id = :student_id');
    $stmt->execute(['student_id' => $studentId]);
    $subjects = $stmt->fetchAll();

    $points = 0.0;
    $credits = 0.0;
    foreach ($subjects as $subject) {
        $credits += (float) $subject['credits'];
        $points += grade_points((float) $subject['marks']) * (float) $subject['credits'];
    }

    $gpa = $credits > 0 ? round($points / $credits, 2) : 0.0;
    $update = $pdo->prepare('UPDATE students SET gpa = :gpa WHERE id = :id');
    $update->execute(['gpa' => $gpa, 'id' => $studentId]);
    return $gpa;
}

function fee_badge_class(string $status): string
{
    return match (strtolower($status)) {
        'paid' => 'badge-success',
        'pending' => 'badge-warning',
        'overdue' => 'badge-danger',
        default => 'badge-neutral',
    };
}

function student_summary(PDO $pdo, int $studentId): array
{
    $stmt = $pdo->prepare(
        'SELECT s.*,
            (SELECT COUNT(*) FROM transactions t WHERE t.student_id = s.id) AS transaction_count,
            (SELECT AVG(marks) FROM subjects sub WHERE sub.student_id = s.id) AS average_marks
         FROM students s
         WHERE s.id = :id'
    );
    $stmt->execute(['id' => $studentId]);
    $student = $stmt->fetch();

    if (!$student) {
        return [];
    }

    $student['balance_fee'] = (float) $student['total_fee'] - (float) $student['paid_fee'];
    $student['average_marks'] = round((float) $student['average_marks'], 1);
    return $student;
}

function generate_ai_fallback(array $input): array
{
    $marks = (float) ($input['marks'] ?? 0);
    $attendance = (float) ($input['attendance'] ?? 0);
    $effort = strtolower((string) ($input['effort'] ?? 'medium'));
    $participation = strtolower((string) ($input['participation'] ?? 'medium'));
    $feeStatus = strtolower((string) ($input['fee_status'] ?? 'pending'));

    $standing = $marks >= 85 ? 'strong' : ($marks >= 65 ? 'steady' : 'at risk');
    $attendanceTone = $attendance >= 90 ? 'excellent' : ($attendance >= 75 ? 'acceptable' : 'needs urgent improvement');

    $remark = "The student is currently in a {$standing} academic position with {$attendanceTone} attendance. ";
    $remark .= $effort === 'high'
        ? 'Their effort level suggests they are capable of sustaining progress.'
        : 'Greater consistency in effort will help improve outcomes more quickly.';

    $recommendations = [
        $marks < 75 ? 'Focus on two weakest subjects with short daily revision blocks and weekly self-tests.' : 'Maintain concept revision and move into problem-solving and past-paper practice.',
        $attendance < 80 ? 'Create a strict attendance recovery plan and meet mentors weekly until attendance stabilizes.' : 'Preserve current attendance discipline and continue active classroom participation.',
        $participation === 'low' ? 'Encourage one classroom contribution per session to build confidence and engagement.' : 'Use participation strength to lead peer discussion and collaborative study.',
    ];

    if ($feeStatus !== 'paid') {
        $recommendations[] = 'Coordinate with the finance office early to avoid fee-related academic disruption.';
    }

    return [
        'remarks' => $remark,
        'recommendations' => $recommendations,
        'study_plan' => [
            'Monday to Friday: 90 minutes of focused subject revision split between theory recall and practice.',
            'Saturday: one cumulative mock test, followed by review of weak topics and mentor follow-up.',
            'Sunday: light recap, timetable planning, and preparation for the upcoming week.',
        ],
    ];
}

function generate_ai_insight(array $payload): array
{
    $config = app_config();
    $apiKey = $config['gemini']['api_key'];
    $endpoint = $config['gemini']['endpoint'];

    if ($apiKey === '' || $endpoint === '') {
        return generate_ai_fallback($payload);
    }

    $prompt = 'You are an academic advisor for a college ERP. Return JSON with keys remarks, recommendations, study_plan. Input: '
        . json_encode($payload, JSON_THROW_ON_ERROR);

    $body = json_encode([
        'contents' => [[
            'parts' => [['text' => $prompt]],
        ]],
    ], JSON_THROW_ON_ERROR);

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-goog-api-key: ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_TIMEOUT => 20,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $error !== '') {
        return generate_ai_fallback($payload);
    }

    $decoded = json_decode($response, true);
    $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
    $json = json_decode(trim($text), true);

    if (!is_array($json) || !isset($json['remarks'], $json['recommendations'], $json['study_plan'])) {
        return generate_ai_fallback($payload);
    }

    return $json;
}
