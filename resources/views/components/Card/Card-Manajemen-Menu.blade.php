<div class="col-sm-6 col-md-4 mb-5" data-aos="zoom-in-down" data-aos-once="true">
  <div class="card">
    <div class="marker marker-ribbon @if($detail->is_aktif) marker-success @else marker-danger @endif pos-absolute t-10 l-0">@if($detail->is_aktif) Aktif @else Nonaktif @endif</div>
    <img src="{{ route('manajemen-menu.get-image', $detail->slug) }}" class="card-img-top ht-150" alt="...">
    <div class="card-body">
      <h5 class="card-title">{{ $detail->name }}</h5>
      <div class="dropdown">
        <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
          Aksi
        </button>
        <div class="dropdown-menu tx-14" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 36px, 0px);">
          <a class="dropdown-item" href="{{ route('manajemen-menu.show', $detail->slug) }}">Detail</a>
          <a class="dropdown-item" data-toggle="modal" href="#">Edit Menu</a>
          @if ($detail->is_aktif)
          <form action="{{ route('manajemen-menu.disable-menu', $detail->slug) }}" method="POST">
            @csrf
            @method('put')
            <button class="dropdown-item" type="submit">Nonaktifkan</button>
          </form>
          @else
          <form action="{{ route('manajemen-menu.enable-menu', $detail->slug) }}" method="POST">
            @csrf
            @method('put')
            <button class="dropdown-item" type="submit">Aktifkan</button>
          </form>
          @endif
          <a x-data @click="$dispatch('delete-menu', {{ @json_encode($detail) }})" class="dropdown-item" data-toggle="modal" href="#deleteMenuModal">Hapus</a>
        </div>
      </div>
    </div>
  </div>
</div>