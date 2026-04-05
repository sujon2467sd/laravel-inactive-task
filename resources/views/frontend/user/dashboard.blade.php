  <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="dropdown-item d-flex align-items-center gap-2 py-2 bg-transparent border-0">
                            {{-- <i class="material-icons-outlined">power_settings_new</i> --}}
                            Logout
                        </button>
                    </form>

        <h4>user dashboard</h4>