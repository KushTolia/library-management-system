<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessImportJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class ImportController extends Controller
{
    public function create()
    {
        return view('librarian.imports.create');
    }

    public function store(Request $request)
    {
        // Dynamic validation based on the selected import type
        $request->validate([
            'import_type' => 'required|in:books,members',
            'import_file' => ['required', 'file', function ($attribute, $value, $fail) use ($request) {
                $type = $request->input('import_type');
                $extension = strtolower($value->getClientOriginalExtension());
                if ($type === 'books' && $extension !== 'zip') {
                    $fail('The import file must be a ZIP archive for book imports.');
                }
                if ($type === 'members' && !in_array($extension, ['csv', 'txt'])) {
                    $fail('The import file must be a CSV file for member imports.');
                }
            }],
        ]);

        $importType = $request->input('import_type');
        $file = $request->file('import_file');
        $disk = Storage::disk('imports_temp');
        $path = null;
        $isFile = false;

        if ($importType === 'books') {
            $zipFileName = Str::uuid() . '.zip';
            $file->storeAs('.', $zipFileName, 'imports_temp');
            $zipPath = $disk->path($zipFileName);
            $zip = new ZipArchive;

            if ($zip->open($zipPath) === TRUE) {
                $path = 'temp_' . Str::uuid();
                $disk->makeDirectory($path);
                $zip->extractTo($disk->path($path));
                $zip->close();
                $disk->delete($zipFileName);
                $isFile = false;
            } else {
                $disk->delete($zipFileName);
                return back()->with('error', 'Could not open the ZIP archive. Please ensure it is a valid file.');
            }
        } else {
            $path = $file->store('.', 'imports_temp');
            $isFile = true;
        }

        if ($path) {
            ProcessImportJob::dispatch($path, $importType, auth()->user(), $isFile);
            $routeNamePrefix = auth()->user()->role_id == 1 ? 'admin.' : 'librarian.';
            return redirect()->route($routeNamePrefix . 'imports.create')
                ->with('success', 'Your file has been uploaded and the import is now in progress. You will be notified by email upon completion.');
        }

        return back()->with('error', 'An unexpected error occurred during file upload.');
    }
}