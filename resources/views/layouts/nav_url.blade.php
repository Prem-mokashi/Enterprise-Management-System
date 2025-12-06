    @if(Auth::user()->role === 1)

      @include('layouts.super_admin_nav')

    @elseif(Auth::user()->role === 2)

      @include('layouts.main_admin_nav')

    @elseif(Auth::user()->role === 3)

      @include('layouts.admin_nav')

    @elseif(Auth::user()->role === 4)

      @include('layouts.employee_hrms')

    @elseif(Auth::user()->role === 5)

      @include('layouts.employee_reg')

    @elseif(Auth::user()->role === 6)

      @include('layouts.employee_inventory')

    @elseif(Auth::user()->role === 7)

      @include('layouts.employee_billing')

    @endif