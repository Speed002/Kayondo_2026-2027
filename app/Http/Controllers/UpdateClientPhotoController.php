<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Saves a client's passport photo.
 *
 * The browser crops the photo to 3:4 with Cropper.js (the 30 x 40 mm passport
 * box on the agreements). As a safety net the server also centre-crops any
 * other shape to 3:4 and scales it to 600 x 800, so the document layout never
 * changes whatever is uploaded.
 */
class UpdateClientPhotoController extends Controller
{
    private const WIDTH = 600;
    private const HEIGHT = 800;

    public function __invoke(Request $request, Client $client)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.max' => 'The photo must be smaller than 5 MB.',
        ]);

        $folder = public_path('client-photos');
        File::ensureDirectoryExists($folder);

        $upload = $request->file('photo');
        $filename = Str::uuid() . '.jpg';
        $target = $folder . DIRECTORY_SEPARATOR . $filename;

        if (! $this->saveAsPassport($upload->getRealPath(), $target)) {
            // GD not available: keep the (already cropped) upload as it is.
            $filename = Str::uuid() . '.' . $upload->getClientOriginalExtension();
            $upload->move($folder, $filename);
        }

        $old = $client->profile_photo_path;

        $client->update(['profile_photo_path' => 'client-photos/' . $filename]);

        if ($old && is_file(public_path($old))) {
            @unlink(public_path($old));
        }

        return back()->with('toast', 'Profile photo updated');
    }

    /**
     * Centre-crop to 3:4, scale to 600 x 800 and save as JPEG. Returns false if GD is missing.
     */
    private function saveAsPassport(string $source, string $target): bool
    {
        if (! function_exists('imagecreatefromstring')) {
            return false;
        }

        $image = @imagecreatefromstring(file_get_contents($source));
        if (! $image) {
            return false;
        }

        $w = imagesx($image);
        $h = imagesy($image);
        $ratio = self::WIDTH / self::HEIGHT;

        if ($w / $h > $ratio) {          // too wide: trim the sides
            $cropH = $h;
            $cropW = (int) round($h * $ratio);
        } else {                          // too tall: trim top and bottom
            $cropW = $w;
            $cropH = (int) round($w / $ratio);
        }
        $x = (int) floor(($w - $cropW) / 2);
        $y = (int) floor(($h - $cropH) / 2);

        $out = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $image, 0, 0, $x, $y, self::WIDTH, self::HEIGHT, $cropW, $cropH);

        $saved = imagejpeg($out, $target, 88);

        imagedestroy($image);
        imagedestroy($out);

        return $saved;
    }
}
