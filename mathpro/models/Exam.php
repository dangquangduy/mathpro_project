<?php
class Exam {
    public static function all($pdo) {
        $stmt = $pdo->query("SELECT * FROM exams ORDER BY updated_at DESC");
        return $stmt->fetchAll();
    }
}