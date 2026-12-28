<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Complaint;
use App\Models\NewsItem;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function edit(string $section = 'sotk_preview'): View
    {
        abort_unless(array_key_exists($section, $this->sections()), 404);

        $content = SiteSetting::allContent();
        $content['sotk_full'] = $content['sotk_preview'];

        return view('admin.dashboard', [
            'content' => $content,
            'sections' => $this->sections(),
            'activeSection' => $section,
            'agendas' => $section === 'agenda'
                ? Agenda::query()->latest()->get()
                : collect(),
            'newsItems' => $section === 'news'
                ? NewsItem::query()->latest()->get()
                : collect(),
            'complaints' => $section === 'services'
                ? Complaint::query()->latest()->limit(50)->get()
                : collect(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(array_key_exists($section, $this->sections()), 404);

        $default = SiteSetting::defaults()[$section];
        $current = array_replace_recursive($default, SiteSetting::getValue($section, []));
        $value = $this->cleanSection($request->input($section, []), $current);

        if ($section === 'gallery') {
            $value = $this->storeGalleryUploads($request, $value);
        }

        if ($section === 'sotk_preview') {
            $value = $this->storeSotkPreviewUploads($request, $value);
        }

        SiteSetting::putValue($section, $value);

        if ($section === 'sotk_preview') {
            SiteSetting::putValue('sotk_full', ['items' => $value['items'] ?? []]);
        }

        return back()->with('success', 'Konten '.$this->sections()[$section].' berhasil disimpan.');
    }

    public function storeAgenda(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'badge' => ['required', 'string', 'max:255'],
            'badge_class' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'info' => ['nullable', 'string', 'max:255'],
        ]);

        Agenda::create($validated);

        return back()->with('success', 'Agenda baru berhasil ditambahkan.');
    }

    public function destroyAgenda(Agenda $agenda): RedirectResponse
    {
        $agenda->delete();

        return back()->with('success', 'Agenda berhasil dihapus.');
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'badge' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
            'detail' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('image_file')) {
            $validated['image'] = 'storage/'.$request->file('image_file')->store('news', 'public');
        }

        NewsItem::create($validated);

        return back()->with('success', 'Berita baru berhasil ditambahkan.');
    }

    public function destroyNews(NewsItem $newsItem): RedirectResponse
    {
        $newsItem->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function storeGalleryItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image_file' => ['required', 'image', 'max:4096'],
            'description' => ['nullable', 'string'],
        ]);

        $gallery = array_replace_recursive(
            SiteSetting::defaults()['gallery'],
            SiteSetting::getValue('gallery', []),
        );

        $path = $request->file('image_file')->store('gallery', 'public');
        $gallery['items'][] = [
            'image' => 'storage/'.$path,
            'description' => trim((string) ($validated['description'] ?? '')),
        ];

        SiteSetting::putValue('gallery', $gallery);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGalleryItem(int $index): RedirectResponse
    {
        $gallery = array_replace_recursive(
            SiteSetting::defaults()['gallery'],
            SiteSetting::getValue('gallery', []),
        );

        if (! array_key_exists($index, $gallery['items'] ?? [])) {
            return back()->with('success', 'Foto galeri tidak ditemukan.');
        }

        $image = $gallery['items'][$index]['image'] ?? '';

        if (str_starts_with($image, 'storage/')) {
            Storage::disk('public')->delete(substr($image, strlen('storage/')));
        }

        unset($gallery['items'][$index]);
        $gallery['items'] = array_values($gallery['items']);

        SiteSetting::putValue('gallery', $gallery);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function sections(): array
    {
        return [
            'sotk_preview' => 'SOTK',
            'population' => 'Penduduk',
            'news' => 'Artikel',
            'agenda' => 'Agenda',
            'services' => 'Layanan',
            'gallery' => 'Galeri',
            'footer' => 'Footer',
        ];
    }

    private function cleanSection(array $input, array $default): array
    {
        $section = array_replace_recursive($default, $input);

        foreach ($section as $key => $value) {
            if (is_array($value) && array_is_list($value)) {
                $section[$key] = $this->cleanList($value);
            }
        }

        return $section;
    }

    private function cleanList(array $items): array
    {
        return collect($items)
            ->map(fn ($item) => is_array($item) ? $this->trimStrings($item) : trim((string) $item))
            ->filter(function ($item) {
                if (is_string($item)) {
                    return $item !== '';
                }

                return collect($item)->filter(fn ($value) => trim((string) $value) !== '')->isNotEmpty();
            })
            ->values()
            ->all();
    }

    private function storeGalleryUploads(Request $request, array $value): array
    {
        foreach ($value['items'] ?? [] as $index => $item) {
            $value['items'][$index]['image'] = $item['existing_image'] ?? $item['image'] ?? '';
            unset($value['items'][$index]['existing_image']);

            $file = $request->file("gallery.items.$index.image_file");

            if ($file && $file->isValid()) {
                $value['items'][$index]['image'] = Storage::disk('public')->putFile('gallery', $file);
                $value['items'][$index]['image'] = 'storage/'.$value['items'][$index]['image'];
            }
        }

        return $value;
    }

    private function storeSotkPreviewUploads(Request $request, array $value): array
    {
        foreach ($value['items'] ?? [] as $index => $item) {
            $value['items'][$index]['image'] = $item['existing_image'] ?? $item['image'] ?? '';
            unset($value['items'][$index]['existing_image']);

            $file = $request->file("sotk_preview.items.$index.image_file");

            if ($file && $file->isValid()) {
                $value['items'][$index]['image'] = Storage::disk('public')->putFile('sotk', $file);
                $value['items'][$index]['image'] = 'storage/'.$value['items'][$index]['image'];
            }
        }

        return $value;
    }

    private function trimStrings(array $item): array
    {
        foreach ($item as $key => $value) {
            $item[$key] = is_array($value) ? $this->trimStrings($value) : trim((string) $value);
        }

        return $item;
    }
}
