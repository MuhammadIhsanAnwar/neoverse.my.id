<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up(): void
    {
        $this->moveMediaPaths('profiles', ['avatar', 'photo'], 'profile-photos');
        $this->moveMediaPaths('profile_photos', ['path'], 'profile-photos');
        $this->moveMediaPaths('projects', ['image'], 'project-photos');
        $this->moveUnreferencedPortfolioFiles();
        $this->moveExistingUploads();
        $this->removeEmptyLegacyDirectories();
    }

    public function down(): void
    {
        $this->restoreMediaPaths('profiles', ['avatar', 'photo'], 'profile-photos');
        $this->restoreMediaPaths('profile_photos', ['path'], 'profile-photos');
        $this->restoreMediaPaths('projects', ['image'], 'project-photos');
        $this->restoreUnreferencedPhotoFiles();
    }

    /**
     * @param  list<string>  $columns
     */
    private function moveMediaPaths(string $table, array $columns, string $folder): void
    {
        foreach ($columns as $column) {
            $records = DB::table($table)
                ->select('id', $column)
                ->where(function ($query) use ($column, $folder): void {
                    $query->where($column, 'like', 'storage/portfolio/%')
                        ->orWhere($column, 'like', "storage/uploads/{$folder}/%");
                })
                ->get();

            foreach ($records as $record) {
                $oldPath = $record->{$column};
                if (str_starts_with($oldPath, 'storage/portfolio/')) {
                    $sourceRelativePath = substr($oldPath, strlen('storage/'));
                    $filename = substr($oldPath, strlen('storage/portfolio/'));
                } else {
                    $sourceRelativePath = substr($oldPath, strlen('storage/'));
                    $filename = substr($oldPath, strlen("storage/uploads/{$folder}/"));
                }

                if ($filename === '' || basename($filename) !== $filename) {
                    throw new RuntimeException("Path foto lama tidak valid: {$oldPath}");
                }

                $targetRelativePath = "{$folder}/{$filename}";
                $this->moveFile($sourceRelativePath, $targetRelativePath);
                DB::table($table)->where('id', $record->id)->update([
                    $column => "storage/{$targetRelativePath}",
                ]);
            }
        }
    }

    /**
     * @param  list<string>  $columns
     */
    private function restoreMediaPaths(string $table, array $columns, string $folder): void
    {
        foreach ($columns as $column) {
            $records = DB::table($table)
                ->select('id', $column)
                ->where($column, 'like', "storage/{$folder}/%")
                ->get();

            foreach ($records as $record) {
                $filename = substr($record->{$column}, strlen("storage/{$folder}/"));
                if ($filename === '' || basename($filename) !== $filename) {
                    throw new RuntimeException("Path foto baru tidak valid: {$record->{$column}}");
                }

                $targetRelativePath = "portfolio/{$filename}";
                $this->moveFile("{$folder}/{$filename}", $targetRelativePath);
                DB::table($table)->where('id', $record->id)->update([
                    $column => "storage/{$targetRelativePath}",
                ]);
            }
        }
    }

    private function moveFile(string $sourceRelativePath, string $targetRelativePath): void
    {
        $source = public_path("storage/{$sourceRelativePath}");
        $target = public_path("storage/{$targetRelativePath}");
        $sourceExists = File::exists($source);
        $targetExists = File::exists($target);

        if ($sourceExists && $targetExists) {
            if (hash_file('sha256', $source) !== hash_file('sha256', $target)) {
                throw new RuntimeException("Foto tujuan sudah ada dan berbeda: {$targetRelativePath}");
            }
            File::delete($source);

            return;
        }

        if ($sourceExists) {
            File::ensureDirectoryExists(dirname($target));
            File::move($source, $target);
            if (! File::exists($target)) {
                throw new RuntimeException("Gagal memindahkan foto ke {$targetRelativePath}");
            }

            return;
        }

        if (! $targetExists) {
            Log::warning('File foto tidak ditemukan saat migrasi media.', [
                'source' => $sourceRelativePath,
                'target' => $targetRelativePath,
            ]);
        }
    }

    private function moveUnreferencedPortfolioFiles(): void
    {
        $directory = public_path('storage/portfolio');
        if (! File::isDirectory($directory)) {
            return;
        }

        foreach (File::files($directory) as $file) {
            $filename = $file->getFilename();
            $folder = match (true) {
                preg_match('/^(foto_proyek_|proyek\d)/i', $filename) === 1 => 'project-photos',
                preg_match('/^(foto\d+_|fotoprofil)/i', $filename) === 1 => 'profile-photos',
                default => null,
            };

            if ($folder === null) {
                if ($filename !== '.gitkeep') {
                    Log::warning('File lama di folder portfolio tidak dapat dikategorikan.', [
                        'file' => $filename,
                    ]);
                }

                continue;
            }

            $this->moveFile("portfolio/{$filename}", "{$folder}/{$filename}");
        }
    }

    private function moveExistingUploads(): void
    {
        foreach (['profile-photos', 'project-photos'] as $folder) {
            $directory = public_path("storage/uploads/{$folder}");
            if (! File::isDirectory($directory)) {
                continue;
            }

            foreach (File::files($directory) as $file) {
                if (! in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    Log::warning('File non-foto tertinggal di folder unggahan lama.', [
                        'file' => $file->getPathname(),
                    ]);

                    continue;
                }

                $filename = $file->getFilename();
                $this->moveFile("uploads/{$folder}/{$filename}", "{$folder}/{$filename}");
            }
        }
    }

    private function removeEmptyLegacyDirectories(): void
    {
        $this->removeDirectoryWithPlaceholders(
            public_path('storage/portfolio'),
            ['.gitkeep'],
        );
        foreach (['profile-photos', 'project-photos'] as $folder) {
            $this->removeDirectoryWithPlaceholders(
                public_path("storage/uploads/{$folder}"),
                ['.gitignore', '.gitkeep', '.htaccess'],
            );
        }
        $this->removeDirectoryWithPlaceholders(
            public_path('storage/uploads'),
            ['.gitignore', '.gitkeep', '.htaccess'],
        );
    }

    /**
     * @param  list<string>  $allowedFiles
     */
    private function removeDirectoryWithPlaceholders(string $directory, array $allowedFiles): void
    {
        if (! File::isDirectory($directory) || File::directories($directory) !== []) {
            return;
        }

        $files = File::files($directory);
        foreach ($files as $file) {
            if (! in_array($file->getFilename(), $allowedFiles, true)) {
                return;
            }
        }

        foreach ($files as $file) {
            File::delete($file->getPathname());
        }
        File::deleteDirectory($directory);
    }

    private function restoreUnreferencedPhotoFiles(): void
    {
        foreach (['profile-photos', 'project-photos'] as $folder) {
            $directory = public_path("storage/{$folder}");
            if (! File::isDirectory($directory)) {
                continue;
            }

            foreach (File::files($directory) as $file) {
                $filename = $file->getFilename();
                if (! in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }

                $this->moveFile("{$folder}/{$filename}", "portfolio/{$filename}");
            }
        }
    }
};
