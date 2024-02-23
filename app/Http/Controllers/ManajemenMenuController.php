<?php

namespace App\Http\Controllers;

use App\Enums\JenisFiturEnum;
use App\Http\Requests\StoreMenuUtamaRequest;
use App\Http\Requests\StoreSubMenuRequest;
use App\Models\Menu;
use App\Models\SubMenu;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManajemenMenuController extends Controller
{
    
    /**
     * @return [type]
     * Menampilkan Halaman Utama Manajemen Menu
     */
    public function index()
    {
        $menus = Menu::all();
        $data = compact('menus');
        return view('manajemen-menu.index', $data);
    }

    /**
     * @param Menu $menu
     * 
     * @return [type]
     * Menampilkan Halaman Detail Menu
     */
    public function show(Menu $menu)
    {
        $menu = $menu->load("submenu");
        $jenisFiturs = JenisFiturEnum::cases();
        $data = compact('menu', 'jenisFiturs');
        return view('manajemen-menu.show', $data);
    }

    
    /**
     * @return RedirectResponse
     * Menambahkan Menu Utama Di Aplikasi
     */
    public function store(StoreMenuUtamaRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $file = $request->file('image');
            $data['image'] = $file->hashName();
            Menu::create($data);
            $file->storeAs('public/menu', $file->hashName());
            return back()->with('success', 'berhasil menambahkan menu');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    /**
     * @param Menu $menu
     * 
     * @return [type]
     * Menghapus data menu
     */
    public function destroy(Menu $menu)
    {
        try {
            Storage::delete("public/menu/".$menu->image);
            $menu->delete();
            return back()->with('success', 'berhasil menghapus menu');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * @param Menu $menu
     * 
     * @return [type]
     * Mengubah status is aktif tabel menu menjadi true
     */
    public function enableMenu(Menu $menu)
    {
        try {
            $menu->update([
                'is_aktif' => true
            ]);
            return back()->with('success', 'berhasil mengaktifkan menu');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * @param Menu $menu
     * 
     * @return [type]
     * Mengubah status is aktif tabel menu menjadi false
     */
    public function disableMenu(Menu $menu)
    {
        try {
            $menu->update([
                'is_aktif' => false
            ]);
            return back()->with('success', 'berhasil menonaktifkan menu');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    /**
     * @param Menu $menu
     * 
     * @return [type]
     * Mengambil Gambar Untuk Menu Utama
     */
    public function getImageMenu(Menu $menu)
    {
        return Storage::response("public/menu/".$menu->image);
    }



    /**
     * @return [type]
     * Menambah Sub Menu/Fitur
     */
    public function storeSubMenu(StoreSubMenuRequest $request, Menu $menu)
    {
        try {
            $data = $request->validated();
            if ($request->type == JenisFiturEnum::PDF_VIEWER->value) {
                $data["file"] = $request->file('file')?->hashName();
            } elseif ($request->type == JenisFiturEnum::SUB_MENU->value) {
                $data["image"] = $request->file("image")?->hashName();
            }
            $data["menu_id"] = $menu->id;
            SubMenu::create($data);
            if ($request->type == JenisFiturEnum::PDF_VIEWER->value) {
                $request->file('file')?->storeAs("public/submenu", $request->file("file")?->hashName());
            } elseif ($request->type == JenisFiturEnum::SUB_MENU->value) {
                $request->file("image")?->storeAs("public/submenu", $request->file("image")?->hashName());
            }
            return back()->with('success', 'berhasil menambah fitur');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


}
