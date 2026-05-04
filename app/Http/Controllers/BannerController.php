<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/webm,video/quicktime,video/ogg|max:102400',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1200',
            'is_active' => 'nullable|boolean',
        ]);

        $path = $request->file('video')->store('intro-videos', 'public');

        Banner::create([
            'image_path' => $path,
            'video_path' => $path,
            'title' => trim((string) $request->input('title')),
            'subtitle' => trim((string) $request->input('subtitle')),
            'description' => trim((string) $request->input('description')),
            'order' => (int) Banner::whereNotNull('video_path')->max('order') + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Đã thêm video giới thiệu mới.');
    }

    public function destroy(Banner $banner)
    {
        $this->ensureAdmin();

        foreach (array_unique(array_filter([
            $banner->video_path,
            $banner->image_path,
        ])) as $storedPath) {
            Storage::disk('public')->delete($storedPath);
        }

        $banner->delete();

        return back()->with('success', 'Đã xóa video giới thiệu.');
    }

    public function update(Request $request, Banner $banner)
    {
        $this->ensureAdmin();

        $request->validate([
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime,video/ogg|max:102400',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1200',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'title' => trim((string) $request->input('title')),
            'subtitle' => trim((string) $request->input('subtitle')),
            'description' => trim((string) $request->input('description')),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('video')) {
            // Delete old video
            Storage::disk('public')->delete($banner->video_path);
            if ($banner->image_path && $banner->image_path !== $banner->video_path) {
                Storage::disk('public')->delete($banner->image_path);
            }

            $path = $request->file('video')->store('intro-videos', 'public');
            $data['video_path'] = $path;
            $data['image_path'] = $path;
        }

        $banner->update($data);

        return back()->with('success', 'Đã cập nhật video giới thiệu.');
    }

    public function toggle(Banner $banner)
    {
        $this->ensureAdmin();

        $banner->update(['is_active' => !$banner->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái video giới thiệu.');
    }

    private function ensureAdmin(): void
    {
        $currentUser = Auth::user();

        abort_unless($currentUser instanceof User && $currentUser->isAdmin(), 403);
    }
}
