<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function __invoke(File $file)
    {
        abort_unless(Storage::disk('public')->exists($file->file_path), 404, 'File not found on server');

        return Storage::disk('public')->download($file->file_path);
    }
}
