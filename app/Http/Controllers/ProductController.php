<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bakery;
use App\Models\Hantaran;
use App\Models\Undangan;
use App\Models\Souvenir;
use App\Models\UndanganSubcategory;
use App\Models\SouvenirSubcategory;

class ProductController extends Controller
{

    public function index()
    {
        return view('produk', [
            'bakery'   => Bakery::latest()->take(4)->get(),
            'hantaran' => Hantaran::latest()->take(4)->get(),

            // Undangan
            'undanganUT' => Undangan::whereHas('subcategory', fn($q) =>
                $q->where('slug', 'undangan_ulangtahun')
            )->first(),

            'undanganHJ' => Undangan::whereHas('subcategory', fn($q) =>
                $q->where('slug', 'undangan_hajatan')
            )->first(),

            // Souvenir
            'souvenirHJ' => Souvenir::whereHas('subcategory', fn($q) =>
                $q->where('slug', 'souvenir_hajatan')
            )->first(),

            'souvenirLB' => Souvenir::whereHas('subcategory', fn($q) =>
                $q->where('slug', 'souvenir_lembaga')
            )->first(),

            'souvenirCS' => Souvenir::whereHas('subcategory', fn($q) =>
                $q->where('slug', 'souvenir_custom')
            )->first(),
        ]);
    }

    public function lihatProduk($slug)
    {

        if ($slug === 'bakery') {
            return view('produk.lihat_produk', [
                'judul'    => 'Java Bakery',
                'kategori' => 'bakery',
                'slug'     => $slug,
                'produk'   => Bakery::all()
            ]);
        }

        if ($slug === 'hantaran') {
            return view('produk.lihat_produk', [
                'judul'    => 'Hantaran',
                'kategori' => 'hantaran',
                'slug'     => $slug,
                'produk'   => Hantaran::all()
            ]);
        }

        $subUndangan = UndanganSubcategory::where('slug', $slug)->first();
        if ($subUndangan) {
            return view('produk.lihat_produk', [
                'judul'    => $subUndangan->name,
                'kategori' => 'undangan',
                'slug'     => $slug,
                'produk'   => Undangan::where('subcategory_id', $subUndangan->id)->get()
            ]);
        }

        $subSouvenir = SouvenirSubcategory::where('slug', $slug)->first();
        if ($subSouvenir) {
            return view('produk.lihat_produk', [
                'judul'    => $subSouvenir->name,
                'kategori' => 'souvenir',
                'slug'     => $slug,
                'produk'   => Souvenir::where('subcategory_id', $subSouvenir->id)->get()
            ]);
        }

        abort(404);
    }

    public function detailProduk($kategori, $id)
    {
        $produk = match ($kategori) {
            'bakery'   => Bakery::find($id),
            'hantaran' => Hantaran::find($id),
            'undangan' => Undangan::find($id),
            'souvenir' => Souvenir::find($id),
            default    => abort(404),
        };

        if (!$produk) abort(404);

        return view('produk.detail_produk', compact('produk', 'kategori'));
    }

    public function formTambah(Request $request)
    {
        return view('admin.tambah_produk', [
            'kategori' => $request->kategori,
            'sub'      => $request->sub
        ]);
    }

    public function simpanProduk(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'price' => 'required',
            'stock' => 'required',
            'image' => 'required|image',
        ]);

        $file     = $request->file('image');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $fileName);

        $path = 'images/' . $fileName;

        if ($request->kategori === 'bakery') {
            Bakery::create([
                'name'        => $request->name,
                'price'       => $request->price,
                'stock'       => $request->stock,
                'description' => $request->description,
                'image'       => $path
            ]);
            return redirect()->route('produk.lihat', 'bakery');
        }

        if ($request->kategori === 'hantaran') {
            Hantaran::create([
                'name'        => $request->name,
                'price'       => $request->price,
                'stock'       => $request->stock,
                'description' => $request->description,
                'image'       => $path
            ]);
            return redirect()->route('produk.lihat', 'hantaran');
        }

        if ($request->kategori === 'undangan') {
            $sub = UndanganSubcategory::where('slug', $request->sub)->first();
            Undangan::create([
                'subcategory_id' => $sub->id,
                'name'           => $request->name,
                'price'          => $request->price,
                'stock'          => $request->stock,
                'description'    => $request->description,
                'image'          => $path
            ]);
            return redirect()->route('produk.lihat', $request->sub);
        }

        if ($request->kategori === 'souvenir') {
            $sub = SouvenirSubcategory::where('slug', $request->sub)->first();
            Souvenir::create([
                'subcategory_id' => $sub->id,
                'name'           => $request->name,
                'price'          => $request->price,
                'stock'          => $request->stock,
                'description'    => $request->description,
                'image'          => $path
            ]);
            return redirect()->route('produk.lihat', $request->sub);
        }

        abort(404);
    }

    public function edit($kategori, $id)
    {
        $produk = match ($kategori) {
            'bakery'   => Bakery::find($id),
            'hantaran' => Hantaran::find($id),
            'undangan' => Undangan::find($id),
            'souvenir' => Souvenir::find($id),
            default    => null
        };

        if (!$produk) abort(404);

        return view('admin.edit_produk', compact('produk', 'kategori'));
    }

    public function update(Request $request, $kategori, $id)
    {
        $request->validate([
            'name'        => 'required',
            'price'       => 'required',
            'stock'       => 'required',
            'description' => 'required',
            'image'       => 'image|nullable'
        ]);

        $produk = match ($kategori) {
            'bakery'   => Bakery::find($id),
            'hantaran' => Hantaran::find($id),
            'undangan' => Undangan::find($id),
            'souvenir' => Souvenir::find($id),
            default    => null
        };

        if (!$produk) abort(404);

        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $produk->image = 'images/' . $fileName;
        }

        $produk->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('produk.detail', [
            'kategori' => $kategori,
            'id'       => $produk->id
        ])->with('success', 'Produk berhasil diperbarui!');
    }

    public function hapus($id)
    {
        $produk =
            Bakery::find($id) ??
            Hantaran::find($id) ??
            Undangan::find($id) ??
            Souvenir::find($id);

        if (!$produk) abort(404);

        if (file_exists(public_path($produk->image))) {
            @unlink(public_path($produk->image));
        }

        if ($produk instanceof Bakery)
            $redirect = redirect()->route('produk.lihat', 'bakery');
        elseif ($produk instanceof Hantaran)
            $redirect = redirect()->route('produk.lihat', 'hantaran');
        elseif ($produk instanceof Undangan)
            $redirect = redirect()->route('produk.lihat', $produk->subcategory->slug);
        else
            $redirect = redirect()->route('produk.lihat', $produk->subcategory->slug);

        $produk->delete();

        return $redirect->with('success', 'Produk berhasil dihapus');
    }
}
