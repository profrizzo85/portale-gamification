<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use PDO;

final class ExportController
{
    public function exportCsv(string $classId): void
    {
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $classId);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $stmt = $pdo->prepare(
            'SELECT s.id AS student_id
             FROM students s
             WHERE s.class_id = :class_id
             ORDER BY s.id ASC'
        );
        $stmt->execute([':class_id' => $classId]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $badgeStmt = $pdo->prepare(
            'SELECT sb.student_id, b.name
             FROM student_badges sb
             JOIN badges b ON b.id = sb.badge_id
             WHERE sb.student_id IN (SELECT id FROM students WHERE class_id = :class_id)
             ORDER BY b.name ASC'
        );
        $badgeStmt->execute([':class_id' => $classId]);
        $badgesByStudent = [];
        foreach ($badgeStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $badgesByStudent[$row['student_id']][] = $row['name'];
        }

        $filename = 'classe_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $class['name']) . '_export.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'wb');
        if ($out === false) {
            http_response_code(500);
            echo 'Errore generazione CSV.';
            return;
        }

        // BOM UTF-8 per compatibilità Excel
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID Studente', 'Link Pagina Pubblica', 'Numero Badge', 'Elenco Badge Assegnati'], ';');

        $base = base_url();
        foreach ($students as $student) {
            $sid = $student['student_id'];
            $badgeNames = $badgesByStudent[$sid] ?? [];
            fputcsv($out, [
                $sid,
                $base . '/student/' . $sid,
                (string) count($badgeNames),
                implode(' | ', $badgeNames),
            ], ';');
        }
        fclose($out);
        exit;
    }

    public function printCards(string $classId): void
    {
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $classId);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $stmt = $pdo->prepare('SELECT id FROM students WHERE class_id = :class_id ORDER BY id ASC');
        $stmt->execute([':class_id' => $classId]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $title = 'Tessere ' . $class['name'] . ' - Stampa';
        $contentView = dirname(__DIR__, 2) . '/views/classes/print_cards.php';
        $printMode = true;
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    private function findClass(PDO $pdo, string $classId): ?array
    {
        $stmt = $pdo->prepare('SELECT id, name FROM classes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $classId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
