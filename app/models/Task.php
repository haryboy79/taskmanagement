<?php
class Task extends Model
{
    private const VALID_STATUSES   = ['pending', 'in_progress', 'completed', 'cancelled'];
    private const VALID_PRIORITIES = ['low', 'medium', 'high'];

    // ----------------------------------------------------------------
    // Dashboard helpers (existing)
    // ----------------------------------------------------------------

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

    // ----------------------------------------------------------------
    // CRUD — list
    // ----------------------------------------------------------------

    /** All tasks with optional filters (admin view). */
    public function findAll(array $filters = []): array
    {
        [$where, $params] = $this->buildFilters($filters);
        return $this->fetchAll(
            'SELECT t.*, u.full_name AS assigned_name, c.full_name AS creator_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             LEFT JOIN users c ON t.created_by  = c.id
             WHERE t.deleted_at IS NULL' . $where . '
             ORDER BY t.updated_at DESC',
            $params
        );
    }

    /** Tasks assigned to a specific user with optional filters. */
    public function findByUser(int $userId, array $filters = []): array
    {
        [$where, $params] = $this->buildFilters($filters);
        array_unshift($params, $userId);
        return $this->fetchAll(
            'SELECT t.*, u.full_name AS assigned_name, c.full_name AS creator_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             LEFT JOIN users c ON t.created_by  = c.id
             WHERE t.assigned_to = ? AND t.deleted_at IS NULL' . $where . '
             ORDER BY t.updated_at DESC',
            $params
        );
    }

    /** Single task by ID with joined names. */
    public function findById(int $id): array|false
    {
        return $this->fetchOne(
            'SELECT t.*, u.full_name AS assigned_name, c.full_name AS creator_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             LEFT JOIN users c ON t.created_by  = c.id
             WHERE t.id = ? AND t.deleted_at IS NULL
             LIMIT 1',
            [$id]
        );
    }

    // ----------------------------------------------------------------
    // CRUD — write
    // ----------------------------------------------------------------

    public function createTask(array $data): int
    {
        return $this->insert('tasks', [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => in_array($data['status'] ?? '', self::VALID_STATUSES, true) ? $data['status'] : 'pending',
            'priority'    => in_array($data['priority'] ?? '', self::VALID_PRIORITIES, true) ? $data['priority'] : 'medium',
            'assigned_to' => !empty($data['assigned_to']) ? (int)$data['assigned_to'] : null,
            'created_by'  => (int)$data['created_by'],
            'due_date'    => !empty($data['due_date']) ? $data['due_date'] : null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateTask(int $id, array $data): int
    {
        return $this->update('tasks', [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'status'      => in_array($data['status'] ?? '', self::VALID_STATUSES, true) ? $data['status'] : 'pending',
            'priority'    => in_array($data['priority'] ?? '', self::VALID_PRIORITIES, true) ? $data['priority'] : 'medium',
            'assigned_to' => !empty($data['assigned_to']) ? (int)$data['assigned_to'] : null,
            'due_date'    => !empty($data['due_date']) ? $data['due_date'] : null,
            'updated_at'  => date('Y-m-d H:i:s'),
        ], 'id = ? AND deleted_at IS NULL', [$id]);
    }

    /** Update status only — used by team members and admin. */
    public function updateStatus(int $id, string $status): int
    {
        if (!in_array($status, self::VALID_STATUSES, true)) {
            return 0;
        }
        return $this->update('tasks',
            ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')],
            'id = ? AND deleted_at IS NULL',
            [$id]
        );
    }

    public function softDelete(int $id): int
    {
        return $this->update('tasks',
            ['deleted_at' => date('Y-m-d H:i:s')],
            'id = ? AND deleted_at IS NULL',
            [$id]
        );
    }

    // ----------------------------------------------------------------
    // Notifications
    // ----------------------------------------------------------------

    /**
     * Tasks due within $days days that are not completed/cancelled.
     * If $userId = 0, return all (admin). Else filter by assigned_to.
     */
    public function getDueSoon(int $userId = 0, int $days = 3): array
    {
        $userClause = $userId > 0 ? ' AND t.assigned_to = ' . $userId : '';
        return $this->fetchAll(
            'SELECT t.*, u.full_name AS assigned_name
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.deleted_at IS NULL
               AND t.due_date IS NOT NULL
               AND t.due_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY)
               AND t.due_date >= CURDATE()
               AND t.status NOT IN ("completed", "cancelled")' . $userClause . '
             ORDER BY t.due_date ASC',
            [$days]
        );
    }

    // ----------------------------------------------------------------
    // Private helpers
    // ----------------------------------------------------------------

    private function buildFilters(array $filters): array
    {
        $where  = '';
        $params = [];

        if (!empty($filters['status']) && in_array($filters['status'], self::VALID_STATUSES, true)) {
            $where   .= ' AND t.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority']) && in_array($filters['priority'], self::VALID_PRIORITIES, true)) {
            $where   .= ' AND t.priority = ?';
            $params[] = $filters['priority'];
        }

        return [$where, $params];
    }
}
