<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use PDO;

final class BadgeController
{
    public function index(): void
    {
        $pdo = Database::pdo();
        $badges = $pdo->query('SELECT * FROM badges ORDER BY created_at DESC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
        $title = 'Badge - Portale Gamification';
        $contentView = dirname(__DIR__, 2) . '/views/badges/index.php';
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function create(): void
    {
        require_csrf_or_fail();
        [$data, $error] = $this->validate($_POST);
        if ($error !== null) {
            flash_set('error', $error);
            set_old($data);
            redirect('/badges');
        }

        $pdo = Database::pdo();
        $id = $this->generateId($pdo);
        $stmt = $pdo->prepare(
            'INSERT INTO badges (id, name, description, category, icon, color, stars)
             VALUES (:id, :name, :description, :category, :icon, :color, :stars)'
        );
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':category' => $data['category'],
            ':icon' => $data['icon'],
            ':color' => $data['color'],
            ':stars' => $data['stars'],
        ]);

        clear_old();
        flash_set('success', 'Badge creato con successo.');
        redirect('/badges');
    }

    public function update(string $id): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $existing = $this->find($pdo, $id);
        if (!$existing) {
            not_found('Badge non trovato.');
        }

        [$data, $error] = $this->validate($_POST);
        if ($error !== null) {
            flash_set('error', $error);
            redirect('/badges');
        }

        $stmt = $pdo->prepare(
            'UPDATE badges SET name = :name, description = :description, category = :category, icon = :icon, color = :color, stars = :stars
             WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':category' => $data['category'],
            ':icon' => $data['icon'],
            ':color' => $data['color'],
            ':stars' => $data['stars'],
        ]);

        flash_set('success', 'Badge aggiornato.');
        redirect('/badges');
    }

    public function delete(string $id): void
    {
        require_csrf_or_fail();
        $pdo = Database::pdo();
        $existing = $this->find($pdo, $id);
        if (!$existing) {
            not_found('Badge non trovato.');
        }
        $stmt = $pdo->prepare('DELETE FROM badges WHERE id = :id');
        $stmt->execute([':id' => $id]);
        flash_set('success', 'Badge eliminato (rimosso anche dagli studenti).');
        redirect('/badges');
    }

    /**
     * @param array<string,mixed> $input
     * @return array{0: array{name:string,description:string,category:string,icon:string,color:string,stars:int}, 1: ?string}
     */
    private function validate(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $category = trim((string) ($input['category'] ?? ''));
        $icon = trim((string) ($input['icon'] ?? ''));
        $colorRaw = (string) ($input['color'] ?? '');
        $stars = (int) ($input['stars'] ?? 0);
        $color = sanitize_hex_color($colorRaw);

        $data = [
            'name' => $name,
            'description' => $description,
            'category' => $category,
            'icon' => $icon,
            'color' => $color ?? '',
            'stars' => $stars,
        ];

        if ($name === '' || mb_strlen($name) > 60) {
            return [$data, 'Il nome del badge è obbligatorio (max 60 caratteri).'];
        }
        if (mb_strlen($description) > 200) {
            return [$data, 'La descrizione è troppo lunga (max 200 caratteri).'];
        }
        if (mb_strlen($category) > 40) {
            return [$data, 'La categoria è troppo lunga (max 40 caratteri).'];
        }
        if ($icon === '' || !preg_match('/^[A-Za-z0-9 _-]{1,40}$/', $icon)) {
            return [$data, 'Icona non valida. Usa un identificatore semplice (es. star, trophy, book).'];
        }
        if ($color === null) {
            return [$data, 'Colore non valido. Usa un valore esadecimale come #3B82F6.'];
        }
        if ($stars < 1 || $stars > 3) {
            return [$data, 'Il livello stelle deve essere tra 1 e 3.'];
        }

        $data['color'] = $color;
        return [$data, null];
    }

    private function find(PDO $pdo, string $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM badges WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function generateId(PDO $pdo): string
    {
        do {
            $id = bin2hex(random_bytes(4));
            $stmt = $pdo->prepare('SELECT 1 FROM badges WHERE id = :id');
            $stmt->execute([':id' => $id]);
        } while ($stmt->fetchColumn());
        return $id;
    }
}
