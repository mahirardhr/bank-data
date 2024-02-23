<x-login-layout>
  <slot>
    <div class="signin-panel" style="background-image: url('{{ asset('assets/img/login/background-login.jpg') }}'); background-size: cover; background-repeat: no-repat">
      <div class="signin-sidebar">
        <div class="signin-sidebar-body">
          <h4 class="signin-title">Welcome back!</h4>
          <h5 class="signin-subtitle">Please signin to continue.</h5>
          @if (session('error'))
          <div class="alert alert-warning" role="alert">{{ session('error') }}</div>
          @endif
          <form action="{{ route('auth.login') }}" method="POST">
            @csrf
            <div class="signin-form">
              <div class="form-group">
                <label for="nik_sap">NIK SAP</label>
                <input id="nik_sap" type="text" name="nik_sap" class="form-control @error('nik_sap') is-invalid @enderror" placeholder="Masukkan NIK SAP" value="{{ old('nik_sap') }}">
                @error('nik_sap')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group">
                <label for="password" class="d-flex justify-content-between">
                  <span>Password</span>
                </label>
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan Password">
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group d-flex mg-b-0">
                <button class="btn btn-brand-01 btn-uppercase flex-fill" type="submit">Sign In</button>
              </div>
            </div>
          </form>
        </div><!-- signin-sidebar-body -->
      </div><!-- signin-sidebar -->
    </div>
  </slot>
</x-login-layout>
