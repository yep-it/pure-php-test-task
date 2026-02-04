<?php
namespace App\Repositories;

class UserRepository extends Repository
{
    protected string $table = 'users';

    public function getAll(): array
    {
        $sql = "SELECT * FROM $this->table ORDER BY $this->orderBy";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function create(string $fullName, string $position): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO $this->table (full_name, position, created_at, updated_at) 
                    VALUES (:name, :pos, NOW(), NOW())"
        );
        return $stmt->execute(['name' => $fullName, 'pos' => $position]);
    }

    public function update(int $id, string $fullName, string $position): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE $this->table SET full_name = :name, position = :pos, updated_at = NOW() 
                    WHERE id = :id"
        );
        return $stmt->execute(['name' => $fullName, 'pos' => $position, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM $this->table WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
