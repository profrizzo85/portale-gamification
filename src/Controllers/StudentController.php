<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use PDO;

final class StudentController
{
    public function create(string $classId): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $classId);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $slug = slug_class_name($class['name']);
        $stmt = $pdo->prepare('INSERT INTO students (id, class_id) VALUES (:id, :class_id)');
        $studentId = $this->generateStudentId($pdo, $slug);
        $stmt->execute([':id' => $studentId, ':class_id' => $classId]);

        flash_set('success', "Studente $studentId creato.");
        redirect('/class/' . $classId);
    }

    public function delete(string $classId, string $studentId): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $stmt = $pdo->prepare('SELECT id FROM students WHERE id = :id AND class_id = :class_id LIMIT 1');
        $stmt->execute([':id' => $studentId, ':class_id' => $classId]);
        if (!$stmt->fetchColumn()) {
            not_found('Studente non trovato.');
        }

        $del = $pdo->prepare('DELETE FROM students WHERE id = :id AND class_id = :class_id');
        $del->execute([':id' => $studentId, ':class_id' => $classId]);
        flash_set('success', "Studente $studentId eliminato.");
        redirect('/class/' . $classId);
    }

    public function assignBadge(string $classId): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $classId);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $studentId = trim((string) ($_POST['student_id'] ?? ''));
        $badgeId = trim((string) ($_POST['badge_id'] ?? ''));
        $note = trim((string) ($_POST['note'] ?? ''));

        if ($studentId === '' || $badgeId === '') {
            $this->assignError('Seleziona studente e badge.', $classId);
        }
        if (mb_strlen($note) > 200) {
            $this->assignError('La nota non può superare 200 caratteri.', $classId);
        }

        $stmt = $pdo->prepare('SELECT id FROM students WHERE id = :id AND class_id = :class_id LIMIT 1');
        $stmt->execute([':id' => $studentId, ':class_id' => $classId]);
        if (!$stmt->fetchColumn()) {
            $this->assignError('Studente non valido per questa classe.', $classId);
        }

        $bstmt = $pdo->prepare('SELECT id, name FROM badges WHERE id = :id LIMIT 1');
        $bstmt->execute([':id' => $badgeId]);
        $badge = $bstmt->fetch(PDO::FETCH_ASSOC);
        if (!$badge) {
            $this->assignError('Badge non trovato.', $classId);
        }

        $exists = $pdo->prepare('SELECT 1 FROM student_badges WHERE student_id = :sid AND badge_id = :bid');
        $exists->execute([':sid' => $studentId, ':bid' => $badgeId]);
        if ($exists->fetchColumn()) {
            $this->assignError('Questo badge è già assegnato allo studente.', $classId, 409);
        }

        $ins = $pdo->prepare('INSERT INTO student_badges (student_id, badge_id, note) VALUES (:sid, :bid, :note)');
        $ins->execute([':sid' => $studentId, ':bid' => $badgeId, ':note' => $note]);

        if (wants_json()) {
            json_response(['ok' => true, 'message' => 'Badge assegnato con successo.']);
        }
        flash_set('success', 'Badge "' . $badge['name'] . '" assegnato a ' . $studentId . '.');
        redirect('/class/' . $classId);
    }

    public function removeBadge(string $classId, string $studentId, string $badgeId): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $stmt = $pdo->prepare('SELECT id FROM students WHERE id = :id AND class_id = :class_id LIMIT 1');
        $stmt->execute([':id' => $studentId, ':class_id' => $classId]);
        if (!$stmt->fetchColumn()) {
            not_found('Studente non trovato.');
        }

        $del = $pdo->prepare('DELETE FROM student_badges WHERE student_id = :sid AND badge_id = :bid');
        $del->execute([':sid' => $studentId, ':bid' => $badgeId]);
        flash_set('success', 'Badge rimosso dallo studente.');
        redirect('/class/' . $classId);
    }

    public function publicPage(string $studentId): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'SELECT s.id, s.class_id, s.created_at, c.name AS class_name
             FROM students s
             JOIN classes c ON c.id = s.class_id
             WHERE s.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $studentId]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$student) {
            not_found('Studente non trovato. Verifica il QR code o il link.');
        }

        $bstmt = $pdo->prepare(
            'SELECT b.id, b.name, b.description, b.category, b.icon, b.color, b.stars, sb.note, sb.assigned_at
             FROM student_badges sb
             JOIN badges b ON b.id = sb.badge_id
             WHERE sb.student_id = :sid
             ORDER BY sb.assigned_at DESC'
        );
        $bstmt->execute([':sid' => $studentId]);
        $badges = $bstmt->fetchAll(PDO::FETCH_ASSOC);

        $title = 'Profilo ' . $student['id'] . ' - Portale Gamification';
        $contentView = dirname(__DIR__, 2) . '/views/students/public.php';
        $publicPage = true;
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    private function findClass(PDO $pdo, string $classId): ?array
    {
        $stmt = $pdo->prepare('SELECT id, name FROM classes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $classId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function generateStudentId(PDO $pdo, string $slug): string
    {
        do {
            $id = $slug . '_' . str_uuid(3);
            $stmt = $pdo->prepare('SELECT 1 FROM students WHERE id = :id');
            $stmt->execute([':id' => $id]);
        } while ($stmt->fetchColumn());
        return $id;
    }

    private function assignError(string $message, string $classId, int $status = 422): never
    {
        if (wants_json()) {
            json_response(['ok' => false, 'error' => $message], $status);
        }
        flash_set('error', $message);
        redirect('/class/' . $classId);
    }
}
