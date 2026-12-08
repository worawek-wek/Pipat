
@if (in_array(Auth::user()->user_has_branch?->position?->id, [3,4]))
    <style>
        .d-write {
            pointer-events: none;       /* ปิดการคลิก */
            opacity: 0.5;               /* ทำให้ดูจาง */
            background-color: #f5f5f5;  /* สีพื้นคล้าย disabled */
            color: #888; 
        }
    </style>
@endif
<nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="ti ti-menu-2 ti-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              {{-- <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                  <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
                    <i class="ti ti-search ti-md me-2"></i>
                    <span class="d-none d-md-inline-block text-muted">Search (Ctrl+/)</span>
                  </a>
                </div>
              </div> --}}
              <!-- /Search -->

              <!-- สาขาที่กำลังเข้าใช้งาน -->
              @php $current_branch = App\Models\Branch::find(session('branch_id')); @endphp
              @if ($current_branch)
              <div class="navbar-nav align-items-center me-2">
                <a href="/branch/manage" class="nav-item branch-chip d-none d-md-flex align-items-center" title="เปลี่ยนสาขา / กลับไปหน้ารวมสาขา">
                  <div class="avatar flex-shrink-0 me-2" style="width: 2.1rem;height: 2.1rem;">
                    <span class="avatar-initial rounded-circle branch-chip-icon">
                      <i class="ti ti-building-community"></i>
                    </span>
                  </div>
                  <span class="branch-chip-name">{{ $current_branch->name }}</span>
                </a>
              </div>
              @endif
              <!-- /สาขาที่กำลังเข้าใช้งาน -->

              <!-- ชื่อผู้ใช้งาน -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item user-chip d-none d-sm-flex align-items-center">
                  <div class="avatar flex-shrink-0 me-2" style="width: 2.1rem;height: 2.1rem;">
                    <span class="avatar-initial rounded-circle bg-label-warning">
                      <i class="ti ti-user"></i>
                    </span>
                  </div>
                  <div class="d-flex flex-column lh-sm">
                    <span class="user-chip-name text-body">{{ Auth::user()->name }}</span>
                    {{-- ตำแหน่ง "ในสาขาปัจจุบัน" (user_has_branchs) ไม่ใช่ users.ref_position_id ซึ่งเป็นค่ารวมทั้งระบบ อาจไม่ตรงกับสาขานี้ --}}
                    <small class="user-chip-position text-muted">{{ Auth::user()->user_has_branch?->position?->position_name }}</small>
                  </div>
                </div>
              </div>
              <!-- /ชื่อผู้ใช้งาน -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Language -->
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="assets/img/avatars/1.png" alt class="h-auto rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <div class="dropdown-item" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#insurance_2" onclick="user_view({{ Auth::id(); }})">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="assets/img/avatars/1.png" alt class="h-auto rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-medium d-block">{{ Auth::user()->name }}</span>
                            <small class="text-muted">{{ Auth::user()->user_has_branch?->position?->position_name }}</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/branch/manage">
                        <i class="ti ti-user-check me-2 ti-sm"></i>
                        <span class="align-middle">
                          {{ @App\Models\Branch::find(session('branch_id'))->name }}
                        </span>
                      </a>
                    </li>
                    @if (Auth::user()->username === '0987654321')
                    <li>
                      <a class="dropdown-item {{ session('test_data_mode') ? 'text-success' : '' }}" href="/room/toggle-test-data">
                        <i class="ti ti-dice-5 me-2 ti-sm"></i>
                        <span class="align-middle">ข้อมูลทดสอบ: {{ session('test_data_mode') ? 'เปิด' : 'ปิด' }}</span>
                      </a>
                    </li>
                    @endif
                    <li>
                      <a class="dropdown-item" href="/logout">
                        <i class="ti ti-logout me-2 ti-sm"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>

            <!-- Search Small Screens -->
            <div class="navbar-search-wrapper search-input-wrapper d-none">
              <input
                type="text"
                class="form-control search-input container-xxl border-0"
                placeholder="Search..."
                aria-label="Search..." />
              <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
            </div>
          </nav>