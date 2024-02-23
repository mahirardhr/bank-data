<x-landing-page-layout>

  @push('css')
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    .background-hero {
      background-size: cover;
      background-image: url({{ asset("img/gambar-sawit.jpg") }});
    }
    .navigasi {
      position: fixed;
      z-index: 9999999;
      top: 0%;
      background: rgba(0, 0, 0, 0.5)
      /* background-color: white;
      filter: blur(6px); */
    }

    .backdrop-filter {
      -webkit-backdrop-filter: blur(10px);
      backdrop-filter: blur(10px);
    }

    #sectionHome::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
      background-color: rgba(0, 0, 0, 0.4);
    }
  </style>
  @endpush

  @push('js-bottom')
      <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
      <script>
         function getDistanceFromTop(element) {
            var rect = element.getBoundingClientRect();
            return rect.top + window.scrollY;
        }

        function handleScroll() {
            var targetElement = document.getElementById('topbar');

            // Get the distance from the top and log it
            var distanceFromTop = getDistanceFromTop(targetElement);
            if (distanceFromTop > 0) {
              targetElement.classList.add("backdrop-filter")
            } else {
              targetElement.classList.remove("backdrop-filter")
            }
        }
        window.addEventListener('scroll', handleScroll);


        AOS.init();

        // document.addEventListener('DOMContentLoaded', function () {
        //     // Get all cards in the row
        //     var cards = document.querySelectorAll('#cardRow .card');

        //     // Calculate the maximum height
        //     var maxHeight = 0;
        //     cards.forEach(function (card) {
        //         maxHeight = Math.max(maxHeight, card.clientHeight);
        //     });

        //     // Set the same height for all cards
        //     cards.forEach(function (card) {
        //         card.style.height = maxHeight + 'px';
        //     });
        // });

      </script>
  @endpush

  <slot>
    <div class="background-hero">
      <div class="ld-header navigasi" id="topbar">
        <div class="container pd-sm-x-0 pd-md-x-15">
          <a href="{{ route('dashboard') }}">
            <div>
              <h6 class="ld-logo">TANAMAN</h6>
              <span class="ld-headline">Bank Data Tanaman</span>
            </div>
          </a>
          <nav class="nav nav-social">
            <a href="#sectionHome" class="nav-link">Home</a>
            <a href="#sectionDashboard" class="nav-link">Struktur</a>
          </nav>
        </div><!-- container -->
      </div><!-- ld-header -->

      <div id="sectionHome" class="slide-wrapper">
        <div class="container pd-sm-x-0 pd-md-x-15" style="z-index: 1000">
          <div class="mx-wd-sm-45p mx-wd-lg-40p">
            <h1 class="tx-24 tx-sm-22 tx-md-28 tx-lg-36 tx-white-8 tx-numeric tx-light lh-4 mg-b-30 mg-md-b-40" data-aos="fade-up"
            data-aos-anchor-placement="center-center" data-aos-duration="2000" data-aos-once="true">Bank Data Bagian Tanaman<span class="d-block">sistem by:</span> <span class="tx-white tx-normal">Bagian Tanaman</span> dan <span class="tx-white tx-normal">PST.</span></h1>

            <div class="mx-wd-sm-90p mx-wd-lg-80p d-flex flex-sm-column flex-md-row mg-b-40">
            </div>
          </div>
          <div class="slide-img-group">
          </div>
        </div><!-- container -->
      </div><!-- slide-wrapper -->
    </div>

    <div id="sectionDashboard" class="pd-t-40 pd-lg-t-60 pd-b-45 pd-lg-b-65 bg-white">
      <div class="container pd-xl-x-0">
        <h1 class="ld-title">NAVIGASI</h1>
        <div class="row row-sm card-deck" id="cardRow">
          @foreach ($menus as $menu)
          <x-card.card-landing-page :href="''" :image-source="route('manajemen-menu.get-image', $menu->slug)" :title="$menu->name" />
          @endforeach
          {{-- <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/division-action.svg')" :title="'DIVISION ACTION'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/produksi.svg')" :title="'PRODUKSI'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/investasi.svg')" :title="'INVESTASI'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/digitalisasi.svg')" :title="'DIGITALISASI & MEKANISASI'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/pemupukan.svg')" :title="'PEMUPUKAN, HAMA/PENYAKIT, & PEMELIHARAAN'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/division-action.svg')" :title="'KSO KOPI'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/biaya.svg')" :title="'BIAYA'" />
          <x-card.card-landing-page :href="''" :image-source="asset('assets/img/landing-page/reference.svg')" :title="'REFERENCE'" /> --}}
        </div>
      </div><!-- container -->
    </div>

    <div class="ld-footer pd-t-40 pd-lg-t-60 pd-b-20 bg-gray-900">
      <div class="container pd-xl-x-0">
        <div class="row align-items-start">
          <div class="col-lg-3">
            <div class="logo-wrapper">
              <h6 class="ld-logo">Bagian Tanaman</h6>
              <span class="ld-headline">Bank Data Tanaman</span>
            </div>
          </div><!-- col -->
          <div class="col-6 col-sm mg-t-20 mg-lg-t-0">
            <label class="tx-uppercase tx-white tx-numeric">Navigation</label>
            <ul class="list-unstyled mg-b-0">
              <li><a href="">Dashboard</a></li>
              <li><a href="">App Pages</a></li>
              <li><a href="">Authentication</a></li>
              <li><a href="">Error Pages</a></li>
              <li><a href="">User Pages</a></li>
              <li><a href="">Extras</a></li>
            </ul>
          </div><!-- col -->
           <div class="col-6 col-sm mg-t-20 mg-lg-t-0">
            <label class="tx-uppercase tx-white tx-numeric">Tentang</label>
            <ul class="list-unstyled mg-b-0">
              <li>
                <p class="text-secondary">Jl. Rambutan, No. 43, Kota Pekanbaru, Riau</p>
              </li>
            </ul>
          </div><!-- col -->
        </div><!-- row -->

        <div class="ld-footer-bottom">
          {{-- <span>Cassie &copy; 2019. All Right Reserved.</span> --}}
          <span>Created by: <a href="javascript:void(0)">Tanaman & PST</a></span>
        </div>
      </div><!-- container -->
    </div>
  </slot>

</x-landing-page-layout>
