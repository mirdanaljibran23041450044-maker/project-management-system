<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $request->validate([
            'attachment' => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,txt|max:5120', // Max 5MB
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = $file->getClientOriginalName();
            
            // Simpan file ke dalam direktori storage/app/public/attachments
            $path = $file->store('attachments', 'public');

            $task->attachments()->create([
                'user_id' => Auth::id(),
                'file_name' => $fileName,
                'file_path' => $path,
            ]);

            return back()->with('success', 'Lampiran berhasil diunggah!');
        }

        return back()->with('error', 'Gagal mengunggah lampiran.');
    }

    public function destroy(Attachment $attachment)
    {
        // Pastikan hanya pengunggah atau admin yang bisa menghapus
        if (Auth::id() !== $attachment->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk menghapus lampiran ini.');
        }

        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        // Hapus data dari database
        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus!');
    }
}
