<?php

namespace Models;

use DateTime;

class Users
{
    private ?int $id;
    private string $name;
    private string $passwordHash;
    private ?DateTime $createdDate;

    public function __construct(?int $id, string $name, string $passwordHash, ?DateTime $createdDate = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->passwordHash = $passwordHash;
        $this->createdDate = $createdDate;
    }

    public static function fromArray(array $data): Users
    {
        $id = $data['id'] ?? null;
        $name = $data['user_name'];
        $passwordHash = $data['password_hash'];
        $createdDate = isset($data['created_at']) ? new DateTime($data['created_date']) : null;
        return new Users($id, $name, $passwordHash, $createdDate);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPasswordHash(): string
    {
        return $this->passwordHash;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdDate;
    }
}