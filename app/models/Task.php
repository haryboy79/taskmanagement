<?php
class Task extends Model
{
    /** Counts for a specific user (team/client view). */
    public function countByUser(int $userId): array
    {
        $row = $this->fetchOne(
            'SELECT
                COUNT(*)                                              AS total,
                SUM(CASE WHEN status = "completed"  THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status != "completed" THEN 1 ELSE 0 END) AS pending
             FROM tasks
             WHERE assigned_to = ? AND deleted_at IS NULL',
            [$userId]
        );
        return $row ?: ['total' => 0, 'completed' => 0, 'pending' => 0];
    }

    /** Counts across all tasks (admin view). */
    public function countAll(): array
    {
        $row = $this->fetchOne(
            'SELECT
                COUNT(*)                                              AS total,
                SUM(CASE WHEN status = "completed"  THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status != "completed" THEN 1 ELSE 0 END) AS pending
             FROM tasks
             WHERE deleted_at IS NULL'
        );
        return $row ?: ['total' => 0, 'completed' => 0, 'pending' => 0];
    }

    /** Recent tasks for a specific user. */
    public function recentByUser(int $userId, int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT t.*, u.full_name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.assigned_to = ? AND t.deleted_at IS NULL
             ORDER BY t.updated_at DESC
             LIMIT ' . (int)$limit,
            [$userId]
        );
    }

    /** Recent tasks across all users (admin). */
    public function recentAll(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT t.*, u.full_name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.deleted_at IS NULL
             ORDER BY t.updated_at DESC
             LIMIT ' . (int)$limit
        );
    }
}
