<?php

declare(strict_types=1);

interface UserExport
{
    public function export(string $name): string;
}

interface Describable
{
    public function describe(): string;
}

// De abstracte class deelt code. Hij implementeert de interface maar half:
// export() schrijft hij niet zelf, dat moeten de children doen.
abstract class FileExport implements UserExport
{
    private string $extension;

    public function __construct(string $extension)
    {
        $this->extension = $extension;
    }

    public function fileName(string $name): string
    {
        return strtolower($name) . '.' . $this->extension;
    }
}

class CsvExport extends FileExport
{
    public function export(string $name): string
    {
        return $this->fileName($name) . " -> name;$name";
    }
}

class JsonExport extends FileExport
{
    public function export(string $name): string
    {
        return $this->fileName($name) . ' -> ' . json_encode(['name' => $name]);
    }
}

// Geen familie van FileExport en toch een UserExport. extends komt altijd voor implements.
class AuditLog
{
    public function describe(): string
    {
        return 'Logboek van alle exports';
    }
}

class ExportingAuditLog extends AuditLog implements UserExport, Describable
{
    public function export(string $name): string
    {
        return "logboek -> $name is geëxporteerd";
    }
}

function exportUser(UserExport $exporter, string $name): void
{
    echo $exporter->export($name) . "\n";
}

$exporters = [new CsvExport('csv'), new JsonExport('json'), new ExportingAuditLog()];

foreach ($exporters as $exporter) {
    exportUser($exporter, 'Anna');
}
