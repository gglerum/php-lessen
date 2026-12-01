<?php

declare(strict_types=1);

interface UserRemove
{
    public function remove(int $userId): void;
}

// UserRestore breidt UserRemove uit: wie kan terugzetten, moet ook kunnen verwijderen
interface UserRestore extends UserRemove
{
    public function restore(int $userId): void;
}

class PermanentRemovalService implements UserRemove
{
    public function remove(int $userId): void
    {
        echo "Gebruiker $userId is definitief verwijderd\n";
    }
}

// implements UserRestore: deze class moet remove() en restore() hebben
class ArchivingRemovalService implements UserRestore
{
    public function remove(int $userId): void
    {
        echo "Gebruiker $userId is naar het archief verplaatst\n";
    }

    public function restore(int $userId): void
    {
        echo "Gebruiker $userId is teruggezet\n";
    }
}

class UserController
{
    // Beide services passen hier: een UserRestore is ook een UserRemove
    public function removeUser(UserRemove $service, int $id): void
    {
        $service->remove($id);
    }

    public function undoRemove(UserRemove $service, int $id): void
    {
        // restore() hoort niet bij UserRemove, dus eerst controleren
        if (!$service instanceof UserRestore) {
            echo "Terugzetten kan niet\n";
            return;
        }

        $service->restore($id);
    }
}

$controller = new UserController();
$services = [new PermanentRemovalService(), new ArchivingRemovalService()];

foreach ($services as $service) {
    echo $service::class . "\n";
    $controller->removeUser($service, 1);
    $controller->undoRemove($service, 1);
}
