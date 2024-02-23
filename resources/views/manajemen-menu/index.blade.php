<x-main-layout>
  <x-content.header :title="'Manajemen Menu'"></x-content.header>
  <div class="content-body">
    
    <div class="component-section no-code">
      <x-alert.response-alert></x-alert.response-alert>
      <h5 id="section5" class="tx-semibold">Menu Utama</h5>
      <p class="mg-b-25">Ini adalah daftar menu yang akan muncul di halaman utama</p>
      <div class="d-block">
        <a class="btn btn-primary ml-auto mb-2" type="button" data-toggle="modal" href="#modal1">Tambah Menu</a>
      </div>

      {{-- Modal Tambah Menu --}}
      <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-modal="true">
        <div class="modal-dialog" role="document">
          <form action="{{ route('manajemen-menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Tambah Data Menu</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></span>
                </button>
              </div>
              <div class="modal-body">
                <div class="form-group">
                  <label for="">Nama Menu</label>
                  <input type="text" name="name" class="form-control" placeholder="Masukkan Nama Menu">
                </div>
                <div class="form-group">
                  <label for="">Gambar</label>
                  <input type="file" accept="image/png,jpg,jpeg" name="image" class="form-control" placeholder="Masukkan Nama Menu">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-dark">Save changes</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      {{-- End Modal Tambah Menu --}}


      <div class="row row-sm" id="cardRow">
        @forelse ($menus as $menu)
        <x-card.card-manajemen-menu :detail="$menu"></x-card.card-manajemen-menu>
        @empty
          <h1 class="tx-center mt-5">Belum ada menu</h1>
        @endforelse
      </div>


      {{-- Modal Hapus Menu --}}
      <div x-data="{data: {}}" x-on:delete-menu.window="data = $event.detail; console.log(data)" class="modal fade" id="deleteMenuModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-modal="true">
        <div class="modal-dialog" role="document">
          <form :action="`{{ route('manajemen-menu.destroy', ':id') }}`.replace(':id', data.slug)" method="POST">
            @method('delete')
            @csrf
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Hapus Menu</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></span>
                </button>
              </div>
              <div class="modal-body">

                <h4>Apakah anda yakin akan mengahapus menu ?</h4>
                <p>Mengahapus menu juga akan menghapus seluruh konten didalamnya</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dark">Ya, Hapus Menu</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      {{-- End Modal Hapus Menu --}}
    </div>

  </div>
</x-main-layout>