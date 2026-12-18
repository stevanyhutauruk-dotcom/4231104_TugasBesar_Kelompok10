<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Proses Tambah, Lihat, Ubah, dan Hapus yang dipakai semua modul Admin.
 * Setiap modul hanya menentukan model, judul, kolom tabel, dan isian form.
 */
abstract class CrudController extends Controller
{
    protected string $model;
    protected string $judul;
    protected string $route;
    protected bool $catatAdmin = true;

    /** [nama => ['label' => ..., 'type' => ..., 'options' => [...]]] */
    abstract protected function fields(): array;

    /** Aturan validasi; $item bernilai null saat menambah data. */
    abstract protected function rules(?Model $item): array;

    /** [judul kolom => fn (Model) => teks] */
    abstract protected function columns(): array;

    public function index()
    {
        $data = $this->model::orderByDesc((new $this->model)->getKeyName())->paginate(10);

        return view('admin.index', [
            'data' => $data, 'columns' => $this->columns(),
            'judul' => $this->judul, 'route' => $this->route,
        ]);
    }

    public function create()
    {
        return $this->form(new $this->model);
    }

    public function edit(int $id)
    {
        return $this->form($this->model::findOrFail($id));
    }

    private function form(Model $item)
    {
        return view('admin.form', [
            'item' => $item, 'fields' => $this->fields(),
            'judul' => $this->judul, 'route' => $this->route,
        ]);
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new $this->model);
    }

    public function update(Request $request, int $id)
    {
        return $this->simpan($request, $this->model::findOrFail($id));
    }

    private function simpan(Request $request, Model $item)
    {
        $data = $request->validate($this->rules($item->exists ? $item : null));
        $lama = [];

        foreach ($this->fields() as $nama => $field) {
            if ($field['type'] !== 'file') {
                continue;
            }
            unset($data[$nama]);
            if ($request->hasFile($nama)) {
                $file = $request->file($nama);
                $data = array_merge($data, $this->infoFile($file));
                $namaBaru = Str::random(32).'.'.$file->extension();
                $file->move(public_path('uploads/'.$this->route), $namaBaru);
                $lama[] = $item->$nama;
                $data[$nama] = 'uploads/'.$this->route.'/'.$namaBaru;
            }
        }

        if ($this->catatAdmin && ! $item->exists) {
            $data['id_admin'] = $request->user()->getKey();
        }

        $item->fill($data)->save();
        array_map([$this, 'hapusFile'], $lama);

        return redirect()->route("admin.{$this->route}.index")->with('sukses', 'Data berhasil disimpan.');
    }

    /** Data tambahan yang dihitung dari file yang diunggah. */
    protected function infoFile($file): array
    {
        return [];
    }

    public function destroy(int $id)
    {
        $item = $this->model::findOrFail($id);
        $files = $this->filesMilik($item);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return back()->with('gagal', 'Data tidak bisa dihapus karena masih dipakai data lain.');
        }
        array_map([$this, 'hapusFile'], $files);

        return back()->with('sukses', 'Data berhasil dihapus.');
    }

    protected function filesMilik(Model $item): array
    {
        $files = [];
        foreach ($this->fields() as $nama => $field) {
            if ($field['type'] === 'file') {
                $files[] = $item->$nama;
            }
        }

        return $files;
    }

    protected function hapusFile(?string $path): void
    {
        // File contoh (uploads/seed) dipakai bersama, jadi tidak dihapus.
        if ($path && ! str_starts_with($path, 'uploads/seed/')) {
            File::delete(public_path($path));
        }
    }
}
