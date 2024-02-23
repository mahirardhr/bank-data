<x-main-layout>

  <div class="content-header justify-content-between">
    <div>
      <h4 class="content-title content-title-xs">Welcome to Dashboard</h4>
    </div>
    <div class="d-none d-sm-flex">
      <div class="form-group">
        <label for="">Bulan</label>
        <select name="" id="" class="custom-select">
          @foreach(range(1, 12) as $bulan)
              <option value="">{{ now()->month($bulan)->translatedFormat('F') }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label for="">Tahun</label>
        <select name="" id="" class="custom-select">
          @foreach (range(now()->year, now()->year-5) as $tahun)
              <option value="">{{ $tahun }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group d-flex align-items-end">
        <button class="btn btn-primary">Filter</button>
      </div>
      {{-- <a href="" class="btn btn-brand-01 mg-l-5">Filter</a> --}}
    </div>
  </div>
  <div class="content-body">
    <div class="row mb-5">
      <div class="col-12">
        <div class="card">
          <div class="card-header tx-semibold bg-transparent  bd-white-2">Tambah Konten</div>
          <x-alert.response-alert></x-alert.response-alert>
          <form action="{{ route('manajemen-menu.store-sub-menu', $menu->slug) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div x-data="{fitur: ''}" class="card-body">
                <div class="row">
                  <div class="col-lg-6 col-sm-12">
                    <div class="form-group">
                      <label for="">Jenis Fitur</label>
                      <select x-model="fitur" name="type" id="" class="custom-select">
                        <option value="" selected>Pilih Fitur</option>
                        @foreach ($jenisFiturs as $fitur)
                            <option value="{{ $fitur->value }}">{{ $fitur->name }}</option>
                        @endforeach
                      </select>
                    </div>
                    <template x-if="fitur == `{{ \App\Enums\JenisFiturEnum::PDF_VIEWER->value }}`">
                      <div class="form-group">
                        <label for="">Upload File</label>
                        <input type="file" name="file" class="form-control">
                      </div>
                    </template>

                    <template x-if="fitur == `{{ \App\Enums\JenisFiturEnum::SUB_MENU->value }}`">
                      <div class="form-group">
                        <label for="">Nama Sub Menu</label>
                        <input type="text" name="name" class="form-control">
                      </div>
                    </template>
                    <template x-if="fitur == `{{ \App\Enums\JenisFiturEnum::SUB_MENU->value }}`">
                      <div class="form-group">
                        <label for="">Deskripsi</label>
                        <textarea class="form-control" name="description"></textarea>
                      </div>
                    </template>
                    <template x-if="fitur == `{{ \App\Enums\JenisFiturEnum::SUB_MENU->value }}`">
                      <div class="form-group">
                        <label for="">Gambar</label>
                        <input type="file" name="image" class="form-control">
                      </div>
                    </template>
                  </div>
                </div>
            </div>
          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-dark">Simpan</button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header tx-semibold bg-transparent  bd-white-2">Preview</div>
          <div class="card-body">
            <div class="row">
            @forelse ($menu->submenu as $submenu)
                  @if ($submenu->is_pdf_viewer)
                    <div class="col-lg-6 col-sm-12">
                      <div class="card">
                        <div class="card-header d-flex justify-content-between">
                          <p>Content 1</p>
                          <div>
                            <button class="btn btn-sm btn-primary">Aksi</button>
                          </div>
                        </div>
                        {{-- <iframe src="{{ route('submenu.get-submenu-file', $submenu->id) }}" frameborder="0" class="w-100" height="500"></iframe> --}}
                        {{-- <iframe src='https://view.officeapps.live.com/op/view.aspx?src=https://k4f4w9c2.stackpathcdn.com/wp-content/uploads/01_big_files_kim7/2019_best_ppt/Social-Media-Marketing-PowerPoint-Templates.pptx' width='100%' height='600px' frameborder='0'> --}}
                        {{-- <iframe src='https://view.officeapps.live.com/op/view.aspx?src=https%3A%2F%2Flkeb.umm.ac.id%2Ffiles%2Ffile%2FTA_APLIKOM_AKUNTANSI.xlsx&usg=AOvVaw3oQcDNh2xOKgVaTkCm7qly&opi=89978449' width='100%' height='600px' frameborder='0'> --}}
                        <iframe src='https://view.officeapps.live.com/op/view.aspx?src={{ route('submenu.get-submenu-file', [$submenu->id, 'token' => csrf_token()]) }}' width='100%' height='600px' frameborder='0'>
                        {{-- <iframe src="{{ route('submenu.get-submenu-file', $submenu->id) }}" frameborder="0" class="w-100" height="500"></iframe> --}}
                      </div>
                    </div>
                  @endif
                  @if ($submenu->is_submenu)
                      <div class="col-lg-6 col-sm-12">
                        <div class="card">
                          <div class="card-header d-flex justify-content-between">
                            <p>Content 1</p>
                            <div>
                              <button class="btn btn-sm btn-primary">Aksi</button>
                            </div>
                          </div>
                          <div class="card-body">
                            <img src="{{ route('submenu.get-submenu-image', $submenu->id) }}" class="card-img-top ht-150" alt="...">
                          </div>
                        </div>
                      </div>
                  @endif
              @empty                
              <p class="card-text">Belum ada konten</p>
              @endforelse
              </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</x-main-layout>