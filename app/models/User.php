<?php
class User extends Model
{
    public function findByEmail(string $email): array|false
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE email = ? AND deleted_at IS NULL LIMIT 1',
            [$email]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->fetchOne(
            'SELECT * FROM users WHERE id = ? AND deleted_at IS NULL LIMIT 1',
            [$id]
        );
    }

    public function create(array $data): int
    {
        return $this->insert('users', [
            'full_name'  => $data['full_name'],
            'email'      => $data['email'],
            'password'   => password_hash($data['password'], PASSWORD_BCRYPT),
            'whatsapp'   => $data['whatsapp'],
            'role'       => $data['role'] ?? DEFAULT_ROLE,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateProfile(int $id, array $data): int
    {
        return $this->update(
            'users',
            [
                'full_name'  => $data['full_name'],
                'whatsapp'   => $data['whatsapp'],
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            'id = ?',
            [$id]
        );
    }

    public function updatePassword(int $id, string $newPassword): int
    {
        return $this->update(
            'users',
            [
                'password'   => password_hash($newPassword, PASSWORD_BCRYPT),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            'id = ?',
            [$id]
        );
    }

    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $row = $this->fetchOne(
            'SELECT id FROM users WHERE email = ? AND id != ? AND deleted_at IS NULL LIMIT 1',
            [$email, $excludeId]
        );
        return (bool) $row;
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    /** All non-deleted users ordered by newest first. */
    public function findAll(): array
    {
        return $this->fetchAll(
            'SELECT id, full_name, email, whatsapp, role, created_at
             FROM users
             WHERE deleted_at IS NULL
             ORDER BY created_at DESC'
        );
    }

    public function updateRole(int $id, string $role): int
    {
        if (!in_array($role, ['admin', 'team', 'client'], true)) {
            return 0;
        }
        return $this->update('users',
            ['role' => $role, 'updated_at' => date('Y-m-d H:i:s')],
            'id = ? AND deleted_at IS NULL',
            [$id]
        );
    }

    public function softDelete(int $id): int
    {
        return $this->update('users',
            ['deleted_at' => date('Y-m-d H:i:s')],
            'id = ? AND deleted_at IS NULL',
            [$id]
        );
    }
}
