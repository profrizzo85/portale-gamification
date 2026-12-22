<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use PDO;

final class ClassController
{
    public function index(): void
    {
        $pdo = Database::pdo();
        $stmt = $pdo->query(
            'SELECT c.id, c.name, c.created_at, COUNT(s.id) AS student_count
             FROM classes c
             LEFT JOIN students s ON s.class_id = c.id
             GROUP BY c.id
             ORDER BY c.created_at DESC, c.name ASC'
        );
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $title = 'Classi - Portale Gamification';
        $contentView = dirname(__DIR__, 2) . '/views/classes/index.php';
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function create(): void
    {
        require_csrf_or_fail();
        $name = trim((string) ($_POST['name'] ?? ''));
        $count = (int) ($_POST['student_count'] ?? 0);

        if ($name === '' || mb_strlen($name) > 60) {
            flash_set('error', 'Nome classe obbligatorio (max 60 caratteri).');
            set_old(['name' => $name, 'student_count' => (string) $count]);
            redirect('/');
        }
        if ($count < 0 || $count > 200) {
            flash_set('error', 'Il numero di studenti deve essere tra 0 e 200.');
            set_old(['name' => $name, 'student_count' => (string) $count]);
            redirect('/');
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $classId = $this->generateClassId($pdo);
            $stmt = $pdo->prepare('INSERT INTO classes (id, name) VALUES (:id, :name)');
            $stmt->execute([':id' => $classId, ':name' => $name]);

            $slug = slug_class_name($name);
            $insertStudent = $pdo->prepare('INSERT INTO students (id, class_id) VALUES (:id, :class_id)');
            for ($i = 0; $i < $count; $i++) {
                $studentId = $this->generateStudentId($pdo, $slug);
                $insertStudent->execute([':id' => $studentId, ':class_id' => $classId]);
            }

            $pdo->commit();
            clear_old();
            flash_set('success', "Classe creata con successo ($count studenti generati).");
            redirect('/class/' . $classId);
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash_set('error', 'Errore durante la creazione della classe.');
            redirect('/');
        }
    }

    public function show(string $id): void
    {
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $id);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $stmt = $pdo->prepare(
            'SELECT s.id, s.created_at
             FROM students s
             WHERE s.class_id = :class_id
             ORDER BY s.id ASC'
        );
        $stmt->execute([':class_id' => $id]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $badgeStmt = $pdo->prepare(
            'SELECT sb.student_id, b.id AS badge_id, b.name, b.icon, b.color, b.stars, sb.assigned_at, sb.note
             FROM student_badges sb
             JOIN badges b ON b.id = sb.badge_id
             WHERE sb.student_id IN (SELECT id FROM students WHERE class_id = :class_id)
             ORDER BY sb.assigned_at DESC'
        );
        $badgeStmt->execute([':class_id' => $id]);
        $badgesByStudent = [];
        foreach ($badgeStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $badgesByStudent[$row['student_id']][] = $row;
        }

        $allBadges = $pdo->query('SELECT id, name, icon, color, stars FROM badges ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);

        $title = 'Classe ' . $class['name'] . ' - Portale Gamification';
        $contentView = dirname(__DIR__, 2) . '/views/classes/show.php';
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function update(string $id): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $id);
        if (!$class) {
            not_found('Classe non trovata.');
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 60) {
            flash_set('error', 'Nome classe non valido.');
            redirect('/class/' . $id);
        }

        $stmt = $pdo->prepare('UPDATE classes SET name = :name WHERE id = :id');
        $stmt->execute([':name' => $name, ':id' => $id]);
        flash_set('success', 'Nome classe aggiornato.');
        redirect('/class/' . $id);
    }

    public function delete(string $id): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $class = $this->findClass($pdo, $id);
        if (!$class) {
            not_found('Classe non trovata.');
        }
        $stmt = $pdo->prepare('DELETE FROM classes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        flash_set('success', 'Classe eliminata.');
        redirect('/');
    }

    private function findClass(PDO $pdo, string $id): ?array
    {
        $stmt = $pdo->prepare('SELECT id, name, created_at FROM classes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function generateClassId(PDO $pdo): string
    {
        do {
            $id = bin2hex(random_bytes(4));
            $stmt = $pdo->prepare('SELECT 1 FROM classes WHERE id = :id');
            $stmt->execute([':id' => $id]);
        } while ($stmt->fetchColumn());
        return $id;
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
}
