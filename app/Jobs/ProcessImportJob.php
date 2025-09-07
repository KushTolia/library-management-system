<?php

namespace App\Jobs;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use App\Notifications\ImportCompleted;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use Illuminate\Support\Str;
use Throwable;

class ProcessImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $path;
    protected $importType;
    protected $user;
    protected $isFile;

    public function __construct(string $path, string $importType, User $user, bool $isFile)
    {
        $this->path = $path;
        $this->importType = $importType;
        $this->user = $user;
        $this->isFile = $isFile;
    }

    public function handle(): void
    {
        Log::info("Starting {$this->importType} import initiated by {$this->user->email} from path: {$this->path}");
        $csvPath = null;
        $disk = Storage::disk('imports_temp');

        if ($this->isFile) {
            $csvPath = $disk->path($this->path);
        } else {
            $csvFileName = ($this->importType === 'books') ? 'books.csv' : 'members.csv';
            $allFiles = $disk->files($this->path, true);
            foreach ($allFiles as $filePath) {
                if (basename($filePath) === $csvFileName) {
                    $csvPath = $disk->path($filePath);
                    break;
                }
            }
        }

        if (!$csvPath || !file_exists($csvPath)) {
            $errorMessage = "The required file named 'books.csv' (or 'members.csv') could not be found inside the uploaded archive. Please ensure the file exists and is spelled correctly.";
            Log::error("CRITICAL: {$errorMessage} Path: {$this->path}");
            $this->cleanup();
            $this->user->notify(new ImportCompleted($this->importType, 0, 0, 0, [], $errorMessage));
            return;
        }

        Log::info("Found CSV file at: {$csvPath}. Starting to process rows.");
        $file = fopen($csvPath, 'r');
        $headers = array_map(fn($h) => Str::snake(strtolower(trim($h))), fgetcsv($file));
        
        $totalRows = 0;
        $successfulRows = 0;
        $failedRows = 0;
        $failedRowsDetails = [];

        while (($row = fgetcsv($file)) !== false) {
            if (count(array_filter($row)) === 0) continue;
            
            $totalRows++;
            
            if (count($headers) !== count($row)) {
                $errorMessage = 'Column count does not match the header.';
                $failedRows++;
                $failedRowsDetails[] = ['row_number' => $totalRows + 1, 'data' => $row, 'error' => $errorMessage];
                continue;
            }
            
            $data = array_combine($headers, $row);

            try {
                if ($this->importType === 'books') {
                    $this->importBook($data);
                } elseif ($this->importType === 'members') {
                    $this->importMember($data);
                }
                $successfulRows++;
            } catch (Throwable $e) {
                $failedRows++;
                $errorMessage = $e->getMessage();
                $failedRowsDetails[] = ['row_number' => $totalRows + 1, 'data' => $data, 'error' => $errorMessage];
                Log::error("Failed to import row " . ($totalRows + 1) . ": " . $errorMessage, $data);
            }
        }

        fclose($file);
        $this->cleanup();
        
        $this->user->notify(new ImportCompleted(
            $this->importType, $totalRows, $successfulRows, $failedRows, $failedRowsDetails
        ));
        
        Log::info("Successfully completed {$this->importType} import initiated by {$this->user->email}. Notified user.");
    }

    private function importBook(array $data): void
    {
        $coverImagePath = null;
        if (!empty($data['cover_image'])) {
            $imageFilename = trim($data['cover_image']);
            $sourceImagePath = $this->findFileInDirectory($this->path, $imageFilename);
            
            if ($sourceImagePath) {
                $coverImagePath = Storage::disk('public')->putFile('covers', new File($sourceImagePath));
            } else {
                throw new \Exception("Image file '{$imageFilename}' specified in CSV was not found in the ZIP archive.");
            }
        }

        $author = Author::firstOrCreate(['name' => trim($data['author_name'])]);
        $genre = Genre::firstOrCreate(['name' => trim($data['genre_name'])]);

        Book::updateOrCreate(
            ['title' => trim($data['title'])],
            ['author_id' => $author->id, 'genre_id' => $genre->id, 'publication_year' => trim($data['publication_year']), 'total_copies' => trim($data['total_copies']), 'available_copies' => trim($data['total_copies']), 'cover_image_path' => $coverImagePath]
        );
    }

    private function importMember(array $data): void
    {
        User::updateOrCreate(
            ['email' => trim($data['email'])],
            ['name' => trim($data['name']), 'phone_number' => trim($data['phone_number']), 'password' => Hash::make(trim($data['password'])), 'address' => trim($data['address'] ?? null), 'city' => trim($data['city'] ?? null), 'state' => trim($data['state'] ?? null), 'role_id' => 3, 'can_borrow' => true]
        );
    }

    private function findFileInDirectory(string $directory, string $filename): ?string
    {
        $allFiles = Storage::disk('imports_temp')->files($directory, true);
        foreach ($allFiles as $filePath) {
            if (strtolower(basename($filePath)) === strtolower($filename)) {
                return Storage::disk('imports_temp')->path($filePath);
            }
        }
        return null;
    }

    private function cleanup(): void
    {
        if ($this->isFile) {
            Storage::disk('imports_temp')->delete($this->path);
        } else {
            Storage::disk('imports_temp')->deleteDirectory($this->path);
        }
    }
}