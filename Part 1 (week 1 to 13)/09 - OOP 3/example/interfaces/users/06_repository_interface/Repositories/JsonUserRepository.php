<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Repositories;

use Frl\Firda\Users\Contracts\UserRepository;
use Frl\Firda\Users\Models\User;

// Bewaart de gebruikers in een JSON bestand, zodat ze na het script blijven bestaan
class JsonUserRepository implements UserRepository
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    public function add(User $user): void
    {
        $names = $this->read();
        $names[$user->id] = $user->name;
        $this->write($names);
    }

    public function update(int $userId, array $userProperties): void
    {
        $names = $this->read();
        $names[$userId] = $userProperties['name'];
        $this->write($names);
    }

    public function remove(int $userId): void
    {
        $names = $this->read();
        unset($names[$userId]);
        $this->write($names);
    }

    /** @return User[] */
    public function all(): array
    {
        $users = [];
        foreach ($this->read() as $id => $name) {
            $users[$id] = new User($id, $name);
        }

        return $users;
    }

    public function getNextKey(): int
    {
        $names = $this->read();

        return $names === [] ? 1 : max(array_keys($names)) + 1;
    }

    // In het bestand staat per id alleen de naam: {"2": "Bobby"}
    private function read(): array
    {
        if (!file_exists($this->path)) {
            return [];
        }

        return json_decode(file_get_contents($this->path), true);
    }

    private function write(array $names): void
    {
        // JSON_FORCE_OBJECT: ook bij de ids 0, 1, 2 moet het een object blijven
        file_put_contents($this->path, json_encode($names, JSON_FORCE_OBJECT | JSON_PRETTY_PRINT));
    }
}
