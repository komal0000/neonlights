<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

class BackupSite extends Command
{
    private const KEEP = 7;

    protected $signature = 'site:backup';

    protected $description = 'Save the database and all pictures in one zip file';

    // shortcut: the files stay on this server, copy them to another place when the host has no backup of its own.
    public function handle(): int
    {
        $disk = Storage::disk('local');
        $disk->makeDirectory('backups');
        $name = 'backups/site-'.now()->format('Y-m-d-His');
        $sql = $disk->path($name.'.sql');
        $part = $disk->path($name.'.part');

        try {
            $this->dump($sql);
            $this->zip($part, $sql);
            File::move($part, $disk->path($name.'.zip'));
        } finally {
            File::delete([$sql, $part]);
        }

        // Only after a good backup, so a broken one never pushes out the last good one.
        $disk->delete(collect($disk->files('backups'))->filter(fn ($file) => str_ends_with($file, '.zip'))->sortDesc()->skip(self::KEEP)->all());
        $this->info('Saved '.$disk->path($name.'.zip'));

        return self::SUCCESS;
    }

    private function dump(string $file): void
    {
        $db = DB::connection()->getConfig();

        // The password goes in the environment: other users on the server can read a command line.
        Process::env(['MYSQL_PWD' => (string) $db['password']])->timeout(600)->run([
            'mysqldump', '--host='.$db['host'], '--port='.$db['port'], '--user='.$db['username'],
            '--single-transaction', '--no-tablespaces', '--default-character-set=utf8mb4', '--result-file='.$file, $db['database'],
        ])->throw();
    }

    private function zip(string $file, string $sql): void
    {
        $zip = new ZipArchive;
        $ok = $zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true && $zip->addFile($sql, 'database.sql');
        foreach (File::allFiles(public_path('media')) as $picture) {
            $ok = $ok && $zip->addFile($picture->getPathname(), 'media/'.str_replace('\\', '/', $picture->getRelativePathname()));
        }

        if (! $ok || ! $zip->close()) {
            throw new RuntimeException('The backup zip file could not be written.');
        }
    }
}
