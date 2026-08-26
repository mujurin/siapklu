<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="{{ asset('guest') }}/tribrata.png" class="logo-icon" alt="logo icon">
        </div>
        <div>
            <h4 class="logo-text">@if(Auth::user()->isAdmin == 'koperasi') PRIMKOPPOL LOTARA @else SIAP KLU @endif
            </h4>
        </div>
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
        </div>
    </div>

    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li class="{{ request()->is('dashboard') ? 'mm-active' : '' }}">
            <a href="/dashboard">
                <div class="parent-icon"><i class='bx bx-home-alt'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        @if(Auth::user()->isAdmin == 'admin')
            <li class="menu-label">GAJI & POTONGAN</li>
            <li class="{{ request()->is('anggota*') ? 'mm-active' : '' }}">
                <a href="/anggota">
                    <div class="parent-icon"><i class='bx bx-user'></i>
                    </div>
                    <div class="menu-title">Gaji</div>
                </a>
            </li>
            <li class="{{ request()->is('potGaji*') ? 'mm-active' : '' }}">
                <a href="/potGaji">
                    <div class="parent-icon"><i class='lni lni-files'></i>
                    </div>
                    <div class="menu-title">Jenis Potongan Gaji</div>
                </a>
            </li>
            <li class="{{ request()->is('potongan*') ? 'mm-active' : '' }}">
                <a href="/potongan">
                    <div class="parent-icon"><i class='lni lni-cut'></i>
                    </div>
                    <div class="menu-title">Input Potongan Gaji</div>
                </a>
            </li>
            <li class="{{ request()->is('unduhgaji*') ? 'mm-active' : '' }}">
                <a href="/unduhgaji">
                    <div class="parent-icon"><i class='lni lni-download'></i>
                    </div>
                    <div class="menu-title">Unduh Gaji Komulatif PDF</div>
                </a>
            </li>
            <li class="{{ request()->is('unduhpotongangaji*') ? 'mm-active' : '' }}">
                <a href="/unduhpotongangaji">
                    <div class="parent-icon"><i class='lni lni-download'></i>
                    </div>
                    <div class="menu-title">Unduh Pot Gaji Komulatif Excel</div>
                </a>
            </li>
            <li class="menu-label">TUNKIN & POTONGAN</li>
            <li class="{{ request()->is('tunkin*') ? 'mm-active' : '' }}">
                <a href="/tunkin">
                    <div class="parent-icon"><i class='bx bx-money'></i>
                    </div>
                    <div class="menu-title">Tunkin</div>
                </a>
            </li>
            <li class="{{ request()->is('potTunkin*') ? 'mm-active' : '' }}">
                <a href="/potTunkin">
                    <div class="parent-icon"><i class='lni lni-files'></i>
                    </div>
                    <div class="menu-title">Jenis Potongan Tunkin</div>
                </a>
            </li>
            <li class="{{ request()->is('tunpot*') ? 'mm-active' : '' }}">
                <a href="/tunpot">
                    <div class="parent-icon"><i class='lni lni-cut'></i>
                    </div>
                    <div class="menu-title">Input Potongan Tunkin</div>
                </a>
            </li>
            <li class="{{ request()->is('unduhtunkin*') ? 'mm-active' : '' }}">
                <a href="/unduhtunkin">
                    <div class="parent-icon"><i class='lni lni-download'></i>
                    </div>
                    <div class="menu-title">Unduh Tunkin Komulatif PDF</div>
                </a>
            </li>
            <li class="{{ request()->is('unduhpotongan*') ? 'mm-active' : '' }}">
                <a href="/unduhpotongan">
                    <div class="parent-icon"><i class='lni lni-download'></i>
                    </div>
                    <div class="menu-title">Unduh Pot Tunkin Komulatif Excel</div>
                </a>
            </li>
        @endif
        @if(Auth::user()->isAdmin == 'user' || Auth::user()->isAdmin == 'admin')
            <li class="menu-label">KEUANGAN</li>
            <li class="{{ request()->is('realisasi*') ? 'mm-active' : '' }}">
                <a href="/realisasii">
                    <div class="parent-icon"><i class='bx bx-checkbox-checked'></i>
                    </div>
                    <div class="menu-title">RPD dan Realisasi</div>
                </a>
            </li>
        @endif
        <!-- <li class="{{ request()->is('bukukas*') ? 'mm-active' : '' }}">
            <a href="/bukukas">
                <div class="parent-icon"><i class='lni lni-notepad'></i>
                </div>
                <div class="menu-title">Buku Kas</div>
            </a>
        </li> -->

        <!-- koprasi -->
        @if(Auth::user()->isAdmin == 'koperasi' || Auth::user()->isAdmin == 'admin')
            <!-- <li class="menu-label">Simpanan Koprasi</li>
            <li class="{{ request()->is('/simpanan*') ? 'mm-active' : '' }}">
                <a href="/simpanan">
                    <div class="parent-icon"><i class='bx bx-download'></i>
                    </div>
                    <div class="menu-title">Input Simpanan Koperasi</div>
                </a>
            </li>

            <li class="menu-label">Pinjaman Koprasi</li>
            <li class="{{ request()->is('daftarpinjaman') ? 'mm-active' : '' }}">
                <a href="/daftarPermohonan">
                    <div class="parent-icon"><i class='bx bx-list-ul'></i>
                    </div>
                    <div class="menu-title">Antrian Pinjaman</div>
                </a>
            </li>
            <li class="{{ request()->is('users*') ? 'mm-active' : '' }}">
                <a href="/daftarPinjaman">
                    <div class="parent-icon"><i class='bx bx-check-circle'></i>
                    </div>
                    <div class="menu-title">Daftar Pinjaman</div>
                </a>
            </li>
            <li class="{{ request()->is('tarikDataSetoran*') ? 'mm-active' : '' }}">
                <a href="/tarikDataSetoran">
                    <div class="parent-icon"><i class='bx bx-data'></i>
                    </div>
                    <div class="menu-title">Tarik Data Setoran</div>
                </a>
            </li> -->
            <!-- <li class="menu-label">Inventaris Barang Koprasi</li>
                        <li class="{{ request()->is('daftarBarang') ? 'mm-active' : '' }}">
                            <a href="{{route('barangKoprasi.index')}}">
                                <div class="parent-icon"><i class='bx bx-spreadsheet'></i>
                                </div>
                                <div class="menu-title">Daftar Barang</div>
                            </a>
                        </li>
                        <li class="{{ request()->is('keluarMasukBarang') ? 'mm-active' : '' }}">
                            <a href="{{route('transaksiKoprasi.index')}}">
                                <div class="parent-icon"><i class='bx bx-calculator'></i>
                                </div>
                                <div class="menu-title">Transaksi Barang</div>
                            </a>
                        </li> -->
            <!-- <li class="menu-label">Rekap</li>
            <li class="{{ request()->is('pangkat*') ? 'mm-active' : '' }}">
                <a href="{{route('koprasi.rekap')}}">
                    <div class="parent-icon"><i class='bx bxs-wallet'></i>
                    </div>
                    <div class="menu-title">Rekapitulasi keuangan Koprasi</div>
                </a>
            </li> -->
        @endif
        @if(Auth::user()->isAdmin !== 'koperasi')
            <li class="menu-label">BERITA & PENGUMUMAN</li>
            <li class="{{ request()->is('/blogs', 'blogs/create') ? 'mm-active' : '' }}">
                <a href="/blogs">
                    <div class="parent-icon"><i class='bx bx-news'></i>
                    </div>
                    <div class="menu-title">Berita</div>
                </a>
            </li>
            <li class="{{ request()->is('pengumuman', 'blogs/create') ? 'mm-active' : '' }}">
                <a href="/pengumumans">
                    <div class="parent-icon"><i class='lni lni-bullhorn'></i>
                    </div>
                    <div class="menu-title">Pengumuman</div>
                </a>
            </li>
        @endif
        @if(Auth::user()->isAdmin == 'admin')
            <li class="menu-label">SETTING</li>
            <li class="{{ request()->is('pangkat*') ? 'mm-active' : '' }}">
                <a href="/pangkat">
                    <div class="parent-icon"><i class='bx bx-star'></i>
                    </div>
                    <div class="menu-title">Pangkat</div>
                </a>
            </li>
            <li class="{{ request()->is('users*') ? 'mm-active' : '' }}">
                <a href="/users">
                    <div class="parent-icon"><i class='bx bx-key'></i>
                    </div>
                    <div class="menu-title">Menejemen User</div>
                </a>
            </li>

        @endif
    </ul>
    <!--end navigation-->
</div>