{{-- สร้างโดยสคริปต์ gen_color_override.js: ทับสีธีมให้เข้มขึ้น (ตัวหนังสือเทา -> ดำ, ขอบเข้ม, ปุ่ม/ป้ายเข้ม) + ฟอนต์ที่เล็กกว่า 15.5px เพิ่ม 2px --}}
@verbatim
<style id="color-override">
/* ---- core.css ---- */
:root, [data-bs-theme=light] {
  --bs-purple: #5a4fd6;
  --bs-red: #d42f30;
  --bs-yellow: #f08a24;
  --bs-green: #1e9f57;
  --bs-cyan: #00a5bb;
  --bs-primary: #5a4fd6;
  --bs-secondary: #82868b;
  --bs-success: #1e9f57;
  --bs-info: #00a5bb;
  --bs-warning: #f08a24;
  --bs-danger: #d42f30;
  --bs-primary-rgb: 90, 79, 214;
  --bs-success-rgb: 30, 159, 87;
  --bs-info-rgb: 0, 165, 187;
  --bs-warning-rgb: 240, 138, 36;
  --bs-danger-rgb: 212, 47, 48;
  --bs-body-font-size: 17px;
  --bs-body-color: #000000;
  --bs-body-color-rgb: 0, 0, 0;
  --bs-emphasis-color: #000000;
  --bs-emphasis-color-rgb: 0, 0, 0;
  --bs-secondary-color: #000000;
  --bs-secondary-color-rgb: 0, 0, 0;
  --bs-tertiary-color: #000000;
  --bs-tertiary-color-rgb: 0, 0, 0;
  --bs-heading-color: #000000;
  --bs-link-color: #5a4fd6;
  --bs-link-color-rgb: 90, 79, 214;
  --bs-link-hover-color: #4a40bf;
  --bs-border-color: #b4b2bb;
  --bs-form-valid-color: #1e9f57;
  --bs-form-valid-border-color: #1e9f57;
  --bs-form-invalid-color: #d42f30;
  --bs-form-invalid-border-color: #d42f30;
}
h6, .h6 {
  font-size: 17px;
}
small, .small {
  font-size: 15px;
}
pre {
  font-size: 15px;
}
code {
  font-size: 15px;
}
kbd {
  font-size: 15px;
}
caption {
  color: #000000;
}
.initialism {
  font-size: 15px;
}
.blockquote-footer {
  font-size: 15px;
  color: #000000;
}
.figure-caption {
  font-size: 15px;
  color: #000000;
}
.table {
  --bs-table-active-bg: rgba(90, 79, 214, 0.08);
}
.table-primary {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-secondary {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-success {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-info {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-warning {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-danger {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.table-light {
  --bs-table-color: #000000;
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
}
.form-label {
  font-size: 15px;
  color: #000000;
}
.col-form-label {
  color: #000000;
}
.col-form-label-sm {
  font-size: 15px;
}
.form-text {
  font-size: 15px;
  color: #000000;
}
.form-control {
  font-size: 17px;
  color: #000000;
  border: var(--bs-border-width) solid #b4b2bb;
}
.form-control:focus {
  color: #000000;
  border-color: #5a4fd6;
}
.form-control::file-selector-button {
  color: #000000;
}
.form-control-sm {
  font-size: 15px;
}
.form-select {
  font-size: 17px;
  color: #000000;
  border: var(--bs-border-width) solid #b4b2bb;
}
.form-select:focus {
  border-color: #5a4fd6;
}
.form-select-sm {
  font-size: 15px;
}
.form-check-input {
  border: 2px solid #b4b2bb;
}
.form-check-input:focus {
  border-color: #5a4fd6;
}
.form-check-input:checked {
  background-color: #5a4fd6;
  border-color: #5a4fd6;
}
.form-check-input[type=checkbox]:indeterminate {
  background-color: #5a4fd6;
  border-color: #5a4fd6;
}
.input-group-text {
  font-size: 17px;
  color: #000000;
  border: var(--bs-border-width) solid #b4b2bb;
}
.input-group-sm > .form-control, .input-group-sm > .form-select, .input-group-sm > .input-group-text, .input-group-sm > .btn {
  font-size: 15px;
}
.btn {
  --bs-btn-font-size: 17px;
}
.btn-sm, .btn-group-sm > .btn {
  --bs-btn-font-size: 15px;
}
.dropdown-menu {
  --bs-dropdown-font-size: 17px;
  --bs-dropdown-border-color: #b4b2bb;
  --bs-dropdown-link-color: #000000;
  --bs-dropdown-link-hover-color: #5a4fd6;
  --bs-dropdown-link-hover-bg: rgba(90, 79, 214, 0.08);
  --bs-dropdown-link-active-bg: #5a4fd6;
  --bs-dropdown-header-color: #000000;
}
.dropdown-header {
  font-size: 14px;
}
.dropdown-menu-dark {
  --bs-dropdown-border-color: #b4b2bb;
  --bs-dropdown-link-active-bg: #5a4fd6;
}
.nav {
  --bs-nav-link-color: #000000;
}
.nav-tabs {
  --bs-nav-tabs-link-active-color: #5a4fd6;
}
.nav-pills {
  --bs-nav-pills-link-active-bg: #5a4fd6;
}
.navbar {
  --bs-navbar-color: #000000;
  --bs-navbar-hover-color: #000000;
  --bs-navbar-active-color: #000000;
  --bs-navbar-brand-color: #000000;
  --bs-navbar-brand-hover-color: #000000;
  --bs-navbar-toggler-font-size: 12px;
}
.card {
  --bs-card-title-color: #000000;
  --bs-card-border-color: #b4b2bb;
}
.accordion {
  --bs-accordion-btn-color: #000000;
  --bs-accordion-btn-focus-border-color: #5a4fd6;
  --bs-accordion-active-color: #000000;
}
.accordion-button {
  font-size: 17px;
}
.breadcrumb {
  --bs-breadcrumb-divider-color: #000000;
  --bs-breadcrumb-item-active-color: #000000;
}
.pagination {
  --bs-pagination-font-size: 17px;
  --bs-pagination-color: #000000;
  --bs-pagination-hover-color: #000000;
  --bs-pagination-active-bg: #5a4fd6;
  --bs-pagination-active-border-color: #5a4fd6;
}
.pagination-sm {
  --bs-pagination-font-size: 14px;
}
.progress, .progress-stacked {
  --bs-progress-font-size: 14px;
  --bs-progress-bar-bg: #5a4fd6;
}
.list-group {
  --bs-list-group-color: #000000;
  --bs-list-group-border-color: #b4b2bb;
  --bs-list-group-action-hover-color: #5a4fd6;
  --bs-list-group-action-active-color: #5a4fd6;
  --bs-list-group-active-bg: #5a4fd6;
  --bs-list-group-active-border-color: #5a4fd6;
}
.btn-close {
  --bs-btn-close-color: #000000;
}
.toast {
  --bs-toast-font-size: 17px;
  --bs-toast-color: #000000;
  --bs-toast-header-color: #000000;
}
.tooltip {
  --bs-tooltip-font-size: 17px;
}
.popover {
  --bs-popover-font-size: 17px;
  --bs-popover-header-font-size: 17px;
  --bs-popover-header-color: #000000;
  --bs-popover-body-color: #000000;
}
.text-bg-light {
  color: #000000 !important;
}
.row-bordered > .col::before, .row-bordered > [class^=col-]::before, .row-bordered > [class*=" col-"]::before, .row-bordered > [class^="col "]::before, .row-bordered > [class*=" col "]::before, .row-bordered > [class$=" col"]::before, .row-bordered > [class=col]::before {
  border-top: 1px solid #b4b2bb;
}
.row-bordered > .col::after, .row-bordered > [class^=col-]::after, .row-bordered > [class*=" col-"]::after, .row-bordered > [class^="col "]::after, .row-bordered > [class*=" col "]::after, .row-bordered > [class$=" col"]::after, .row-bordered > [class=col]::after {
  border-left: 1px solid #b4b2bb;
}
.bg-label-secondary {
  color: #000000 !important;
}
.bg-label-success {
  background-color: #c4efd6 !important;
  color: #1e9f57 !important;
}
.bg-label-info {
  color: #00a5bb !important;
}
.bg-label-warning {
  background-color: #ffdfbf !important;
  color: #f08a24 !important;
}
.bg-label-danger {
  background-color: #f8cdcf !important;
  color: #d42f30 !important;
}
.bg-label-gray {
  color: #000000 !important;
}
.bg-label-hover-secondary {
  color: #000000 !important;
}
.bg-label-hover-secondary:hover {
  background-color: #82868b !important;
}
.bg-label-hover-success {
  background-color: #c4efd6 !important;
  color: #1e9f57 !important;
}
.bg-label-hover-success:hover {
  background-color: #1e9f57 !important;
}
.bg-label-hover-info {
  color: #00a5bb !important;
}
.bg-label-hover-info:hover {
  background-color: #00a5bb !important;
}
.bg-label-hover-warning {
  background-color: #ffdfbf !important;
  color: #f08a24 !important;
}
.bg-label-hover-warning:hover {
  background-color: #f08a24 !important;
}
.bg-label-hover-danger {
  background-color: #f8cdcf !important;
  color: #d42f30 !important;
}
.bg-label-hover-danger:hover {
  background-color: #d42f30 !important;
}
.bg-label-hover-gray {
  color: #000000 !important;
}
.bg-gradient-secondary {
  background-image: linear-gradient(45deg, #82868b, #d4d5d7) !important;
}
.bg-gradient-success {
  background-image: linear-gradient(45deg, #1e9f57, #94e3b7) !important;
}
.bg-gradient-info {
  background-image: linear-gradient(45deg, #00a5bb, #80e7f4) !important;
}
.bg-gradient-warning {
  background-image: linear-gradient(45deg, #f08a24, #ffcfa1) !important;
}
.bg-gradient-danger {
  background-image: linear-gradient(45deg, #d42f30, #f5aaaa) !important;
}
.table-secondary {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-secondary .btn-icon {
  color: #000000;
}
.table-success {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-success .btn-icon {
  color: #000000;
}
.table-info {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-info .btn-icon {
  color: #000000;
}
.table-warning {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-warning .btn-icon {
  color: #000000;
}
.table-danger {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-danger .btn-icon {
  color: #000000;
}
.table-light {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-light .btn-icon {
  color: #000000;
}
.table th {
  font-size: 15px;
}
.btn-xs, .btn-group-xs > .btn {
  --bs-btn-font-size: 13.04px;
}
.btn-secondary {
  background-color: #82868b;
  border-color: #82868b;
}
.btn-secondary.disabled, .btn-secondary:disabled {
  background-color: #82868b !important;
  border-color: #82868b !important;
}
.btn-label-secondary {
  color: #000000;
}
.btn-label-secondary:hover {
  color: #000000 !important;
}
.btn-label-secondary:focus, .btn-label-secondary.focus {
  color: #000000;
}
.btn-label-secondary:active, .btn-label-secondary.active, .btn-label-secondary.show.dropdown-toggle, .show > .btn-label-secondary.dropdown-toggle {
  color: #000000 !important;
}
.btn-outline-secondary {
  color: #000000;
  border-color: #82868b;
}
.btn-outline-secondary:hover {
  color: #000000 !important;
  border-color: #82868b !important;
}
.btn-check:focus + .btn-outline-secondary, .btn-outline-secondary:focus {
  color: #000000;
  border-color: #82868b;
}
.btn-check:checked + .btn-outline-secondary, .btn-check:active + .btn-outline-secondary, .btn-outline-secondary:active, .btn-outline-secondary.active, .btn-outline-secondary.dropdown-toggle.show {
  color: #000000 !important;
  border-color: #82868b !important;
}
.btn-outline-secondary .badge {
  background: #82868b;
  border-color: #82868b;
}
.btn-outline-secondary:hover .badge, .btn-outline-secondary:focus:hover .badge, .btn-outline-secondary:active .badge, .btn-outline-secondary.active .badge, .show > .btn-outline-secondary.dropdown-toggle .badge {
  background: #82868b;
  border-color: #82868b;
}
.btn-success {
  background-color: #1e9f57;
  border-color: #1e9f57;
}
.btn-success.disabled, .btn-success:disabled {
  background-color: #1e9f57 !important;
  border-color: #1e9f57 !important;
}
.btn-label-success {
  color: #1e9f57;
}
.btn-label-success.waves-effect .waves-ripple {
  background: radial-gradient(rgba(30, 159, 87, 0.2) 0, rgba(30, 159, 87, 0.3) 40%, rgba(30, 159, 87, 0.4) 50%, rgba(30, 159, 87, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-label-success:hover {
  color: #1e9f57 !important;
}
.btn-label-success:focus, .btn-label-success.focus {
  color: #1e9f57;
}
.btn-label-success:active, .btn-label-success.active, .btn-label-success.show.dropdown-toggle, .show > .btn-label-success.dropdown-toggle {
  color: #1e9f57 !important;
}
.btn-label-success.disabled, .btn-label-success:disabled {
  color: #1e9f57 !important;
  background: #c4efd6 !important;
}
.btn-outline-success {
  color: #1e9f57;
  border-color: #1e9f57;
}
.btn-outline-success.waves-effect .waves-ripple {
  background: radial-gradient(rgba(30, 159, 87, 0.2) 0, rgba(30, 159, 87, 0.3) 40%, rgba(30, 159, 87, 0.4) 50%, rgba(30, 159, 87, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-outline-success:hover {
  color: #1e9f57 !important;
  border-color: #1e9f57 !important;
}
.btn-check:focus + .btn-outline-success, .btn-outline-success:focus {
  color: #1e9f57;
  border-color: #1e9f57;
}
.btn-check:checked + .btn-outline-success, .btn-check:active + .btn-outline-success, .btn-outline-success:active, .btn-outline-success.active, .btn-outline-success.dropdown-toggle.show {
  color: #1e9f57 !important;
  border-color: #1e9f57 !important;
}
.btn-outline-success.disabled, .btn-outline-success:disabled {
  color: #1e9f57 !important;
}
.btn-outline-success .badge {
  background: #1e9f57;
  border-color: #1e9f57;
}
.btn-outline-success:hover .badge, .btn-outline-success:focus:hover .badge, .btn-outline-success:active .badge, .btn-outline-success.active .badge, .show > .btn-outline-success.dropdown-toggle .badge {
  background: #1e9f57;
  border-color: #1e9f57;
}
.btn-info {
  background-color: #00a5bb;
  border-color: #00a5bb;
}
.btn-info.disabled, .btn-info:disabled {
  background-color: #00a5bb !important;
  border-color: #00a5bb !important;
}
.btn-label-info {
  color: #00a5bb;
  background: #b5eef5;
}
.btn-label-info.waves-effect .waves-ripple {
  background: radial-gradient(rgba(0, 165, 187, 0.2) 0, rgba(0, 165, 187, 0.3) 40%, rgba(0, 165, 187, 0.4) 50%, rgba(0, 165, 187, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-label-info:hover {
  color: #00a5bb !important;
}
.btn-label-info:focus, .btn-label-info.focus {
  color: #00a5bb;
}
.btn-label-info:active, .btn-label-info.active, .btn-label-info.show.dropdown-toggle, .show > .btn-label-info.dropdown-toggle {
  color: #00a5bb !important;
}
.btn-label-info.disabled, .btn-label-info:disabled {
  color: #00a5bb !important;
}
.btn-outline-info {
  color: #00a5bb;
  border-color: #00a5bb;
}
.btn-outline-info.waves-effect .waves-ripple {
  background: radial-gradient(rgba(0, 165, 187, 0.2) 0, rgba(0, 165, 187, 0.3) 40%, rgba(0, 165, 187, 0.4) 50%, rgba(0, 165, 187, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-outline-info:hover {
  color: #00a5bb !important;
  border-color: #00a5bb !important;
}
.btn-check:focus + .btn-outline-info, .btn-outline-info:focus {
  color: #00a5bb;
  border-color: #00a5bb;
}
.btn-check:checked + .btn-outline-info, .btn-check:active + .btn-outline-info, .btn-outline-info:active, .btn-outline-info.active, .btn-outline-info.dropdown-toggle.show {
  color: #00a5bb !important;
  background-color: #b5eef5 !important;
  border-color: #00a5bb !important;
}
.btn-outline-info.disabled, .btn-outline-info:disabled {
  color: #00a5bb !important;
}
.btn-outline-info .badge {
  background: #00a5bb;
  border-color: #00a5bb;
}
.btn-outline-info:hover .badge, .btn-outline-info:focus:hover .badge, .btn-outline-info:active .badge, .btn-outline-info.active .badge, .show > .btn-outline-info.dropdown-toggle .badge {
  background: #00a5bb;
  border-color: #00a5bb;
}
.btn-warning {
  background-color: #f08a24;
  border-color: #f08a24;
}
.btn-warning.disabled, .btn-warning:disabled {
  background-color: #f08a24 !important;
  border-color: #f08a24 !important;
}
.btn-label-warning {
  color: #f08a24;
}
.btn-label-warning.waves-effect .waves-ripple {
  background: radial-gradient(rgba(240, 138, 36, 0.2) 0, rgba(240, 138, 36, 0.3) 40%, rgba(240, 138, 36, 0.4) 50%, rgba(240, 138, 36, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-label-warning:hover {
  color: #f08a24 !important;
}
.btn-label-warning:focus, .btn-label-warning.focus {
  color: #f08a24;
}
.btn-label-warning:active, .btn-label-warning.active, .btn-label-warning.show.dropdown-toggle, .show > .btn-label-warning.dropdown-toggle {
  color: #f08a24 !important;
}
.btn-label-warning.disabled, .btn-label-warning:disabled {
  color: #f08a24 !important;
  background: #ffdfbf !important;
}
.btn-outline-warning {
  color: #f08a24;
  border-color: #f08a24;
}
.btn-outline-warning.waves-effect .waves-ripple {
  background: radial-gradient(rgba(240, 138, 36, 0.2) 0, rgba(240, 138, 36, 0.3) 40%, rgba(240, 138, 36, 0.4) 50%, rgba(240, 138, 36, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-outline-warning:hover {
  color: #f08a24 !important;
  border-color: #f08a24 !important;
}
.btn-check:focus + .btn-outline-warning, .btn-outline-warning:focus {
  color: #f08a24;
  border-color: #f08a24;
}
.btn-check:checked + .btn-outline-warning, .btn-check:active + .btn-outline-warning, .btn-outline-warning:active, .btn-outline-warning.active, .btn-outline-warning.dropdown-toggle.show {
  color: #f08a24 !important;
  border-color: #f08a24 !important;
}
.btn-outline-warning.disabled, .btn-outline-warning:disabled {
  color: #f08a24 !important;
}
.btn-outline-warning .badge {
  background: #f08a24;
  border-color: #f08a24;
}
.btn-outline-warning:hover .badge, .btn-outline-warning:focus:hover .badge, .btn-outline-warning:active .badge, .btn-outline-warning.active .badge, .show > .btn-outline-warning.dropdown-toggle .badge {
  background: #f08a24;
  border-color: #f08a24;
}
.btn-danger {
  background-color: #d42f30;
  border-color: #d42f30;
}
.btn-danger.disabled, .btn-danger:disabled {
  background-color: #d42f30 !important;
  border-color: #d42f30 !important;
}
.btn-label-danger {
  color: #d42f30;
}
.btn-label-danger.waves-effect .waves-ripple {
  background: radial-gradient(rgba(212, 47, 48, 0.2) 0, rgba(212, 47, 48, 0.3) 40%, rgba(212, 47, 48, 0.4) 50%, rgba(212, 47, 48, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-label-danger:hover {
  color: #d42f30 !important;
}
.btn-label-danger:focus, .btn-label-danger.focus {
  color: #d42f30;
}
.btn-label-danger:active, .btn-label-danger.active, .btn-label-danger.show.dropdown-toggle, .show > .btn-label-danger.dropdown-toggle {
  color: #d42f30 !important;
}
.btn-label-danger.disabled, .btn-label-danger:disabled {
  color: #d42f30 !important;
  background: #f8cdcf !important;
}
.btn-outline-danger {
  color: #d42f30;
  border-color: #d42f30;
}
.btn-outline-danger.waves-effect .waves-ripple {
  background: radial-gradient(rgba(212, 47, 48, 0.2) 0, rgba(212, 47, 48, 0.3) 40%, rgba(212, 47, 48, 0.4) 50%, rgba(212, 47, 48, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-outline-danger:hover {
  color: #d42f30 !important;
  border-color: #d42f30 !important;
}
.btn-check:focus + .btn-outline-danger, .btn-outline-danger:focus {
  color: #d42f30;
  border-color: #d42f30;
}
.btn-check:checked + .btn-outline-danger, .btn-check:active + .btn-outline-danger, .btn-outline-danger:active, .btn-outline-danger.active, .btn-outline-danger.dropdown-toggle.show {
  color: #d42f30 !important;
  border-color: #d42f30 !important;
}
.btn-outline-danger.disabled, .btn-outline-danger:disabled {
  color: #d42f30 !important;
}
.btn-outline-danger .badge {
  background: #d42f30;
  border-color: #d42f30;
}
.btn-outline-danger:hover .badge, .btn-outline-danger:focus:hover .badge, .btn-outline-danger:active .badge, .btn-outline-danger.active .badge, .show > .btn-outline-danger.dropdown-toggle .badge {
  background: #d42f30;
  border-color: #d42f30;
}
.btn-light {
  color: #000000;
}
.btn-light:hover {
  color: #000000 !important;
}
.btn-check:focus + .btn-light, .btn-light:focus, .btn-light.focus {
  color: #000000;
}
.btn-check:checked + .btn-light, .btn-check:active + .btn-light, .btn-light:active, .btn-light.active, .btn-light.show.dropdown-toggle, .show > .btn-light.dropdown-toggle {
  color: #000000 !important;
}
.btn-outline-light .badge {
  color: #000000;
}
.btn-label-gray {
  color: #000000;
}
.btn-label-gray:hover {
  color: #000000 !important;
}
.btn-label-gray:focus, .btn-label-gray.focus {
  color: #000000;
}
.btn-label-gray:active, .btn-label-gray.active, .btn-label-gray.show.dropdown-toggle, .show > .btn-label-gray.dropdown-toggle {
  color: #000000 !important;
}
.btn-outline-gray {
  color: #000000;
}
.btn-outline-gray:hover {
  color: #000000 !important;
}
.btn-check:focus + .btn-outline-gray, .btn-outline-gray:focus {
  color: #000000;
}
.btn-check:checked + .btn-outline-gray, .btn-check:active + .btn-outline-gray, .btn-outline-gray:active, .btn-outline-gray.active, .btn-outline-gray.dropdown-toggle.show {
  color: #000000 !important;
}
.btn-icon.btn-sm, .btn-group-sm > .btn-icon.btn {
  font-size: 15px;
}
.btn-icon.btn-xs, .btn-group-xs > .btn-icon.btn {
  font-size: 13.04px;
}
.bg-success.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(30, 159, 87, 0.3);
}
.bg-info.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(0, 165, 187, 0.3);
}
.bg-warning.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(240, 138, 36, 0.3);
}
.bg-danger.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(212, 47, 48, 0.3);
}
.badge-center {
  font-size: 14.99px;
}
.badge-center i {
  font-size: 16px;
}
.badge.badge-notifications:not(.badge-dot) {
  font-size: 14px;
}
.nav-tabs {
  border-bottom: var(--bs-border-width) solid #b4b2bb;
}
.nav-tabs .nav-link:not(.active):hover, .nav-tabs .nav-link:not(.active):focus, .nav-pills .nav-link:not(.active):hover, .nav-pills .nav-link:not(.active):focus {
  color: #5a4fd6;
}
.nav-tabs.widget-nav-tabs .nav-link {
  border: 1px dashed #b4b2bb;
}
.nav-tabs.widget-nav-tabs .nav-link.active {
  border-color: #5a4fd6;
}
.nav-tabs.widget-nav-tabs .nav-link.active .badge {
  background-color: rgba(90, 79, 214, 0.08) !important;
  color: #5a4fd6 !important;
}
.nav-sm > .nav .nav-link, .nav-sm.nav .nav-link {
  font-size: 14px;
}
html:not([dir=rtl]) .nav-align-right .nav-tabs {
  border-left: var(--bs-border-width) solid #b4b2bb;
}
.nav-align-bottom .nav-tabs {
  border-top: var(--bs-border-width) solid #b4b2bb;
}
html:not([dir=rtl]) .nav-align-left .nav-tabs {
  border-right: var(--bs-border-width) solid #b4b2bb;
}
[dir=rtl] .nav-align-left .nav-tabs {
  border-left: var(--bs-border-width) solid #b4b2bb;
}
[dir=rtl] .nav-align-right .nav-tabs {
  border-right: var(--bs-border-width) solid #b4b2bb;
}
.pagination-secondary .page-item.active .page-link, .pagination-secondary.pagination li.active > a:not(.page-link) {
  border-color: #82868b;
  background-color: #82868b;
}
.pagination-secondary .page-item > .page-link.active {
  border-color: #82868b;
  background-color: #82868b;
}
.pagination-secondary .page-item.first .page-link.active, .pagination-secondary .page-item.last .page-link.active, .pagination-secondary .page-item.next .page-link.active, .pagination-secondary .page-item.prev .page-link.active, .pagination-secondary .page-item.previous .page-link.active {
  border-color: #82868b;
  background-color: #82868b;
}
.pagination-success .page-item.active .page-link, .pagination-success.pagination li.active > a:not(.page-link) {
  border-color: #1e9f57;
  background-color: #1e9f57;
}
.pagination-success .page-item > .page-link.active {
  border-color: #1e9f57;
  background-color: #1e9f57;
}
.pagination-success .page-item.first .page-link.active, .pagination-success .page-item.last .page-link.active, .pagination-success .page-item.next .page-link.active, .pagination-success .page-item.prev .page-link.active, .pagination-success .page-item.previous .page-link.active {
  border-color: #1e9f57;
  background-color: #1e9f57;
}
.pagination-info .page-item.active .page-link, .pagination-info.pagination li.active > a:not(.page-link) {
  border-color: #00a5bb;
  background-color: #00a5bb;
}
.pagination-info .page-item > .page-link.active {
  border-color: #00a5bb;
  background-color: #00a5bb;
}
.pagination-info .page-item.first .page-link.active, .pagination-info .page-item.last .page-link.active, .pagination-info .page-item.next .page-link.active, .pagination-info .page-item.prev .page-link.active, .pagination-info .page-item.previous .page-link.active {
  border-color: #00a5bb;
  background-color: #00a5bb;
}
.pagination-warning .page-item.active .page-link, .pagination-warning.pagination li.active > a:not(.page-link) {
  border-color: #f08a24;
  background-color: #f08a24;
}
.pagination-warning .page-item > .page-link.active {
  border-color: #f08a24;
  background-color: #f08a24;
}
.pagination-warning .page-item.first .page-link.active, .pagination-warning .page-item.last .page-link.active, .pagination-warning .page-item.next .page-link.active, .pagination-warning .page-item.prev .page-link.active, .pagination-warning .page-item.previous .page-link.active {
  border-color: #f08a24;
  background-color: #f08a24;
}
.pagination-danger .page-item.active .page-link, .pagination-danger.pagination li.active > a:not(.page-link) {
  border-color: #d42f30;
  background-color: #d42f30;
}
.pagination-danger .page-item > .page-link.active {
  border-color: #d42f30;
  background-color: #d42f30;
}
.pagination-danger .page-item.first .page-link.active, .pagination-danger .page-item.last .page-link.active, .pagination-danger .page-item.next .page-link.active, .pagination-danger .page-item.prev .page-link.active, .pagination-danger .page-item.previous .page-link.active {
  border-color: #d42f30;
  background-color: #d42f30;
}
.page-link:focus, .page-link > a:focus {
  color: #000000;
}
.alert-secondary {
  color: #000000;
}
.alert-secondary .alert-link {
  color: #000000;
}
.alert-secondary hr {
  background-color: #82868b !important;
}
.alert-success {
  color: #1e9f57;
}
.alert-success .alert-link {
  color: #1e9f57;
}
.alert-success hr {
  background-color: #1e9f57 !important;
}
.alert-info {
  background-color: #b5eef5;
  border-color: #b5eef5;
  color: #00a5bb;
}
.alert-info .alert-link {
  color: #00a5bb;
}
.alert-info hr {
  background-color: #00a5bb !important;
}
.alert-warning {
  color: #f08a24;
}
.alert-warning .alert-link {
  color: #f08a24;
}
.alert-warning hr {
  background-color: #f08a24 !important;
}
.alert-danger {
  color: #d42f30;
}
.alert-danger .alert-link {
  color: #d42f30;
}
.alert-danger hr {
  background-color: #d42f30 !important;
}
.alert-gray {
  color: #000000;
}
.alert-gray .alert-link {
  color: #000000;
}
.tooltip-secondary .tooltip-inner, .tooltip-secondary > .tooltip .tooltip-inner, .ngb-tooltip-secondary + ngb-tooltip-window .tooltip-inner {
  background: #82868b;
}
.tooltip-secondary.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #82868b;
}
.tooltip-secondary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #82868b;
}
[dir=rtl] .tooltip-secondary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #82868b;
}
.tooltip-secondary.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #82868b;
}
.tooltip-secondary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #82868b;
}
[dir=rtl] .tooltip-secondary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #82868b;
}
.tooltip-success .tooltip-inner, .tooltip-success > .tooltip .tooltip-inner, .ngb-tooltip-success + ngb-tooltip-window .tooltip-inner {
  background: #1e9f57;
}
.tooltip-success.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #1e9f57;
}
.tooltip-success.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #1e9f57;
}
[dir=rtl] .tooltip-success.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #1e9f57;
}
.tooltip-success.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #1e9f57;
}
.tooltip-success.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #1e9f57;
}
[dir=rtl] .tooltip-success.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #1e9f57;
}
.tooltip-info .tooltip-inner, .tooltip-info > .tooltip .tooltip-inner, .ngb-tooltip-info + ngb-tooltip-window .tooltip-inner {
  background: #00a5bb;
}
.tooltip-info.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #00a5bb;
}
.tooltip-info.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #00a5bb;
}
[dir=rtl] .tooltip-info.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #00a5bb;
}
.tooltip-info.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #00a5bb;
}
.tooltip-info.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #00a5bb;
}
[dir=rtl] .tooltip-info.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #00a5bb;
}
.tooltip-warning .tooltip-inner, .tooltip-warning > .tooltip .tooltip-inner, .ngb-tooltip-warning + ngb-tooltip-window .tooltip-inner {
  background: #f08a24;
}
.tooltip-warning.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #f08a24;
}
.tooltip-warning.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #f08a24;
}
[dir=rtl] .tooltip-warning.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #f08a24;
}
.tooltip-warning.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #f08a24;
}
.tooltip-warning.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #f08a24;
}
[dir=rtl] .tooltip-warning.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #f08a24;
}
.tooltip-danger .tooltip-inner, .tooltip-danger > .tooltip .tooltip-inner, .ngb-tooltip-danger + ngb-tooltip-window .tooltip-inner {
  background: #d42f30;
}
.tooltip-danger.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #d42f30;
}
.tooltip-danger.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #d42f30;
}
[dir=rtl] .tooltip-danger.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #d42f30;
}
.tooltip-danger.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #d42f30;
}
.tooltip-danger.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #d42f30;
}
[dir=rtl] .tooltip-danger.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #d42f30;
}
.tooltip-gray .tooltip-inner, .tooltip-gray > .tooltip .tooltip-inner, .ngb-tooltip-gray + ngb-tooltip-window .tooltip-inner {
  color: #000000;
}
.popover-secondary, .popover-secondary > .popover, .ngb-popover-secondary + ngb-popover-window {
  background: #82868b;
}
.popover-secondary .popover-header, .popover-secondary > .popover .popover-header, .ngb-popover-secondary + ngb-popover-window .popover-header {
  border-color: #82868b;
}
.popover-secondary.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-secondary > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #82868b !important;
}
.popover-secondary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-secondary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #82868b !important;
}
[dir=rtl] .popover-secondary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-secondary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #82868b !important;
}
.popover-secondary.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-secondary > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #82868b !important;
}
.popover-secondary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-secondary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #82868b !important;
}
[dir=rtl] .popover-secondary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-secondary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #82868b !important;
}
.popover-success, .popover-success > .popover, .ngb-popover-success + ngb-popover-window {
  background: #1e9f57;
}
.popover-success .popover-header, .popover-success > .popover .popover-header, .ngb-popover-success + ngb-popover-window .popover-header {
  border-color: #1e9f57;
}
.popover-success.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-success > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #1e9f57 !important;
}
.popover-success.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-success > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #1e9f57 !important;
}
[dir=rtl] .popover-success.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-success > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #1e9f57 !important;
}
.popover-success.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-success > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #1e9f57 !important;
}
.popover-success.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-success > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #1e9f57 !important;
}
[dir=rtl] .popover-success.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-success > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #1e9f57 !important;
}
.popover-info, .popover-info > .popover, .ngb-popover-info + ngb-popover-window {
  background: #00a5bb;
}
.popover-info .popover-header, .popover-info > .popover .popover-header, .ngb-popover-info + ngb-popover-window .popover-header {
  border-color: #00a5bb;
}
.popover-info.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-info > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #00a5bb !important;
}
.popover-info.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-info > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #00a5bb !important;
}
[dir=rtl] .popover-info.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-info > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #00a5bb !important;
}
.popover-info.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-info > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #00a5bb !important;
}
.popover-info.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-info > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #00a5bb !important;
}
[dir=rtl] .popover-info.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-info > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #00a5bb !important;
}
.popover-warning, .popover-warning > .popover, .ngb-popover-warning + ngb-popover-window {
  background: #f08a24;
}
.popover-warning .popover-header, .popover-warning > .popover .popover-header, .ngb-popover-warning + ngb-popover-window .popover-header {
  border-color: #f08a24;
}
.popover-warning.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-warning > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #f08a24 !important;
}
.popover-warning.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-warning > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #f08a24 !important;
}
[dir=rtl] .popover-warning.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-warning > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #f08a24 !important;
}
.popover-warning.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-warning > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #f08a24 !important;
}
.popover-warning.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-warning > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #f08a24 !important;
}
[dir=rtl] .popover-warning.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-warning > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #f08a24 !important;
}
.popover-danger, .popover-danger > .popover, .ngb-popover-danger + ngb-popover-window {
  background: #d42f30;
}
.popover-danger .popover-header, .popover-danger > .popover .popover-header, .ngb-popover-danger + ngb-popover-window .popover-header {
  border-color: #d42f30;
}
.popover-danger.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-danger > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #d42f30 !important;
}
.popover-danger.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-danger > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #d42f30 !important;
}
[dir=rtl] .popover-danger.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-danger > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #d42f30 !important;
}
.popover-danger.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-danger > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #d42f30 !important;
}
.popover-danger.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-danger > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #d42f30 !important;
}
[dir=rtl] .popover-danger.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-danger > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #d42f30 !important;
}
.popover-gray .popover-header, .popover-gray > .popover .popover-header, .ngb-popover-gray + ngb-popover-window .popover-header {
  color: #000000;
}
.popover-gray .popover-body, .popover-gray > .popover .popover-body, .ngb-popover-gray + ngb-popover-window .popover-body {
  color: #000000;
}
.form-label-sm {
  font-size: 15px;
}
.form-check-secondary .form-check-input:focus {
  border-color: #82868b;
}
.form-check-secondary .form-check-input:checked, .form-check-secondary .form-check-input[type=checkbox]:indeterminate {
  background-color: #82868b;
  border-color: #82868b;
}
.form-check-secondary.custom-option.checked {
  border: 1px solid #82868b;
}
.form-check-success .form-check-input:focus {
  border-color: #1e9f57;
}
.form-check-success .form-check-input:checked, .form-check-success .form-check-input[type=checkbox]:indeterminate {
  background-color: #1e9f57;
  border-color: #1e9f57;
}
.form-check-success.custom-option.checked {
  border: 1px solid #1e9f57;
}
.form-check-info .form-check-input:focus {
  border-color: #00a5bb;
}
.form-check-info .form-check-input:checked, .form-check-info .form-check-input[type=checkbox]:indeterminate {
  background-color: #00a5bb;
  border-color: #00a5bb;
}
.form-check-info.custom-option.checked {
  border: 1px solid #00a5bb;
}
.form-check-warning .form-check-input:focus {
  border-color: #f08a24;
}
.form-check-warning .form-check-input:checked, .form-check-warning .form-check-input[type=checkbox]:indeterminate {
  background-color: #f08a24;
  border-color: #f08a24;
}
.form-check-warning.custom-option.checked {
  border: 1px solid #f08a24;
}
.form-check-danger .form-check-input:focus {
  border-color: #d42f30;
}
.form-check-danger .form-check-input:checked, .form-check-danger .form-check-input[type=checkbox]:indeterminate {
  background-color: #d42f30;
  border-color: #d42f30;
}
.form-check-danger.custom-option.checked {
  border: 1px solid #d42f30;
}
.fv-plugins-bootstrap5-row-invalid .input-group.has-validation .input-group-text, .fv-plugins-bootstrap5-row-invalid .input-group.has-validation:focus-within .input-group-text {
  border-color: #d42f30 !important;
}
.valid-feedback {
  font-size: 15px;
}
.valid-tooltip {
  font-size: 17px;
}
.invalid-feedback {
  font-size: 15px;
}
.invalid-tooltip {
  font-size: 17px;
}
form .error:not(li):not(input) {
  color: #d42f30;
}
form .invalid, form .is-invalid .invalid:before, form .is-invalid::before {
  border-color: #d42f30 !important;
}
form .form-label.invalid, form .form-label.is-invalid {
  border-color: #d42f30;
  box-shadow: 0 0 0 2px rgba(212, 47, 48, 0.4) !important;
}
form select.invalid ~ .select2 .select2-selection {
  border-color: #d42f30;
}
form select.is-invalid ~ .select2 .select2-selection {
  border-color: #d42f30 !important;
}
form select.selectpicker.is-invalid ~ .btn {
  border-color: #d42f30 !important;
}
@media (hover: none) {
.fv-plugins-bootstrap5-row-invalid .form-control.flatpickr-mobile {
  border-color: #d42f30;
}
}
.fv-plugins-bootstrap5-row-invalid .tagify.tagify--empty {
  border-color: #d42f30 !important;
}
.modal-onboarding .close-label {
  font-size: 14.8px;
}
.breadcrumb-item, .breadcrumb-item a {
  color: #5a4fd6;
}
.breadcrumb-item.active a:hover, .breadcrumb-item.active a:focus {
  color: #5a4fd6;
}
.breadcrumb-item.active a:not(:hover, :focus) {
  color: #000000;
}
.breadcrumb-style1 .breadcrumb-item + .breadcrumb-item::before {
  color: #000000;
}
.list-group-item-secondary {
  border-color: #82868b;
  border-color: #82868b;
  color: #000000 !important;
}
a.list-group-item-secondary, button.list-group-item-secondary {
  color: #000000;
}
a.list-group-item-secondary:hover, a.list-group-item-secondary:focus, button.list-group-item-secondary:hover, button.list-group-item-secondary:focus {
  border-color: #82868b;
  color: #000000;
}
a.list-group-item-secondary.active, button.list-group-item-secondary.active {
  border-color: #82868b !important;
  background-color: #82868b !important;
}
.list-group.list-group-timeline .list-group-timeline-secondary:before {
  border-color: #82868b;
  background-color: #82868b;
}
.list-group-item-success {
  border-color: #1e9f57;
  border-color: #1e9f57;
  color: #1e9f57 !important;
}
a.list-group-item-success, button.list-group-item-success {
  color: #1e9f57;
}
a.list-group-item-success:hover, a.list-group-item-success:focus, button.list-group-item-success:hover, button.list-group-item-success:focus {
  border-color: #1e9f57;
  color: #1e9f57;
}
a.list-group-item-success.active, button.list-group-item-success.active {
  border-color: #1e9f57 !important;
  background-color: #1e9f57 !important;
}
.list-group.list-group-timeline .list-group-timeline-success:before {
  border-color: #1e9f57;
  background-color: #1e9f57;
}
.list-group-item-info {
  border-color: #00a5bb;
  background-color: #b5eef5;
  border-color: #00a5bb;
  color: #00a5bb !important;
}
a.list-group-item-info, button.list-group-item-info {
  color: #00a5bb;
}
a.list-group-item-info:hover, a.list-group-item-info:focus, button.list-group-item-info:hover, button.list-group-item-info:focus {
  border-color: #00a5bb;
  background-color: #b5eef5;
  color: #00a5bb;
}
a.list-group-item-info.active, button.list-group-item-info.active {
  border-color: #00a5bb !important;
  background-color: #00a5bb !important;
}
.list-group.list-group-timeline .list-group-timeline-info:before {
  border-color: #00a5bb;
  background-color: #00a5bb;
}
.list-group-item-warning {
  border-color: #f08a24;
  border-color: #f08a24;
  color: #f08a24 !important;
}
a.list-group-item-warning, button.list-group-item-warning {
  color: #f08a24;
}
a.list-group-item-warning:hover, a.list-group-item-warning:focus, button.list-group-item-warning:hover, button.list-group-item-warning:focus {
  border-color: #f08a24;
  color: #f08a24;
}
a.list-group-item-warning.active, button.list-group-item-warning.active {
  border-color: #f08a24 !important;
  background-color: #f08a24 !important;
}
.list-group.list-group-timeline .list-group-timeline-warning:before {
  border-color: #f08a24;
  background-color: #f08a24;
}
.list-group-item-danger {
  border-color: #d42f30;
  border-color: #d42f30;
  color: #d42f30 !important;
}
a.list-group-item-danger, button.list-group-item-danger {
  color: #d42f30;
}
a.list-group-item-danger:hover, a.list-group-item-danger:focus, button.list-group-item-danger:hover, button.list-group-item-danger:focus {
  border-color: #d42f30;
  color: #d42f30;
}
a.list-group-item-danger.active, button.list-group-item-danger.active {
  border-color: #d42f30 !important;
  background-color: #d42f30 !important;
}
.list-group.list-group-timeline .list-group-timeline-danger:before {
  border-color: #d42f30;
  background-color: #d42f30;
}
.list-group-item-gray {
  color: #000000 !important;
}
a.list-group-item-gray, button.list-group-item-gray {
  color: #000000;
}
a.list-group-item-gray:hover, a.list-group-item-gray:focus, button.list-group-item-gray:hover, button.list-group-item-gray:focus {
  color: #000000;
}
.navbar.navbar-light {
  color: #000000;
}
.card.card-border-shadow-secondary:hover::after {
  border-bottom-color: #82868b;
}
.card.card-border-shadow-success:hover::after {
  border-bottom-color: #1e9f57;
}
.card.card-border-shadow-info:hover::after {
  border-bottom-color: #00a5bb;
}
.card.card-border-shadow-warning:hover::after {
  border-bottom-color: #f08a24;
}
.card.card-border-shadow-danger:hover::after {
  border-bottom-color: #d42f30;
}
.card-action .card-header .card-action-element {
  color: #000000;
}
.card-action .card-header .card-action-element a {
  color: #000000;
}
.card-action .blockUI h5, .card-action .blockUI .h5 {
  color: #000000;
}
.card-title:not(h1):not(.h1):not(h2):not(.h2):not(h3):not(.h3):not(h4):not(.h4):not(h5):not(.h5):not(h6):not(.h6) {
  color: #000000;
}
html:not([dir=rtl]) .card .card-separator {
  border-right: 1px solid #b4b2bb;
}
[dir=rtl] .card .card-separator {
  border-left: 1px solid #b4b2bb;
}
@media (max-width: 575.98px) {
.card .card-widget-separator-wrapper .card-widget-separator .card-widget-1.border-end, .card .card-widget-separator-wrapper .card-widget-separator .card-widget-2.border-end, .card .card-widget-separator-wrapper .card-widget-separator .card-widget-3.border-end {
  border-bottom: 1px solid #b4b2bb;
}
}
@media (max-width: 767.98px) {
.card .card-separator {
  border-bottom: 1px solid #b4b2bb;
}
}
@media (min-width: 576px) {
[dir=rtl] .card-group > .card {
  border: 0 solid #b4b2bb;
}
}
.accordion.accordion-bordered .accordion-item {
  border-color: #b4b2bb !important;
}
.toast-body {
  font-size: 15px;
}
.border {
  border: 1px solid #b4b2bb !important;
}
.border-top {
  border-top: 1px solid #b4b2bb !important;
}
.border-bottom {
  border-bottom: 1px solid #b4b2bb !important;
}
.border-primary {
  border-color: #5a4fd6 !important;
}
.border-secondary {
  border-color: #82868b !important;
}
.border-success {
  border-color: #1e9f57 !important;
}
.border-info {
  border-color: #00a5bb !important;
}
.border-warning {
  border-color: #f08a24 !important;
}
.border-danger {
  border-color: #d42f30 !important;
}
.fs-6 {
  font-size: 17px !important;
}
.text-body {
  color: #000000 !important;
}
.text-muted {
  color: #000000 !important;
}
.text-black-50 {
  color: #000000 !important;
}
.text-heading {
  color: #000000 !important;
}
html:not([dir=rtl]) .border-end {
  border-right: 1px solid #b4b2bb !important;
}
html:not([dir=rtl]) .border-start {
  border-left: 1px solid #b4b2bb !important;
}
[dir=rtl] .border-end {
  border-left: 1px solid #b4b2bb !important;
}
[dir=rtl] .border-start {
  border-right: 1px solid #b4b2bb !important;
}
.buy-now .btn-buy-now {
  box-shadow: 0 1px 20px 1px #d42f30 !important;
}
.ui-star > *:first-child {
  color: #f08a24;
}
.light-style .ui-bordered {
  border: 1px solid #b4b2bb;
}
.light-style .ui-star > *:last-child {
  color: #000000;
}
.menu-vertical .menu-item .menu-link {
  font-size: 17px;
}
.menu-vertical .menu-icon {
  color: #3d9f9e;
}
.menu-collapsed:not(:hover) .menu-inner > .menu-header::before, .menu-collapsed:not(:hover) .menu-block::before {
  color: #000000;
}
.menu-light {
  color: #000000;
}
.menu-light .menu-link, .menu-light .menu-horizontal-prev, .menu-light .menu-horizontal-next {
  color: #000000;
}
.menu-light .menu-link:hover, .menu-light .menu-link:focus, .menu-light .menu-horizontal-prev:hover, .menu-light .menu-horizontal-prev:focus, .menu-light .menu-horizontal-next:hover, .menu-light .menu-horizontal-next:focus {
  color: #000000;
}
.menu-light .menu-link.active, .menu-light .menu-horizontal-prev.active, .menu-light .menu-horizontal-next.active {
  color: #000000;
}
.menu-light .menu-item.open:not(.menu-item-closing) > .menu-toggle, .menu-light .menu-item.active > .menu-link {
  color: #000000;
}
.menu-light .menu-inner > .menu-item.menu-item-closing .menu-item.open .menu-sub, .menu-light .menu-inner > .menu-item.menu-item-closing .menu-item.open .menu-toggle {
  color: #000000;
}
.menu-light .menu-text {
  color: #000000;
}
.menu-light .menu-header {
  color: #000000;
}
.layout-navbar {
  color: #000000;
}
.layout-navbar .navbar-search-wrapper .navbar-search-suggestion .suggestion {
  color: #000000;
}
.layout-navbar .navbar-search-wrapper .navbar-search-suggestion .suggestion:hover, .layout-navbar .navbar-search-wrapper .navbar-search-suggestion .suggestion.active {
  color: #000000;
}
.layout-navbar .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item .dropdown-notifications-archive i, .layout-navbar .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item .dropdown-notifications-archive span {
  color: #000000;
}
.layout-navbar .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item.marked-as-read .dropdown-notifications-read span {
  background-color: #82868b;
}
.layout-navbar .navbar-dropdown.dropdown-shortcuts .dropdown-shortcuts-item a, .layout-navbar .navbar-dropdown.dropdown-shortcuts .dropdown-shortcuts-item a:hover {
  color: #000000 !important;
}
@media (min-width: 1200px) {
.layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .menu-vertical .menu-inner > .menu-header::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu .menu-vertical .menu-block::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu.menu-vertical .menu-inner > .menu-header::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .layout-menu.menu-vertical .menu-block::before {
  color: #000000;
}
}
.custom-option {
  border: 1px solid #b4b2bb;
}
.custom-option-icon.checked i, .custom-option-icon.checked svg {
  color: #3d9f9e;
}
.custom-option-icon .custom-option-body .custom-option-title {
  font-size: 17px;
  color: #000000;
}
.switch {
  font-size: 17px;
}
.switch .switch-toggle-slider {
  font-size: 12px;
}
.switch .switch-toggle-slider i {
  font-size: 17px;
}
.switch-toggle-slider {
  color: #000000;
}
.switch-label {
  color: #000000;
}
.switch-input:checked ~ .switch-toggle-slider {
  border-color: #5a4fd6;
}
.switch-sm {
  font-size: 14px;
}
.switch-sm .switch-toggle-slider {
  font-size: 12px;
}
.switch-sm .switch-toggle-slider i {
  font-size: 14px;
}
.switch-lg .switch-toggle-slider {
  font-size: 12px;
}
.switch-secondary.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #82868b;
  border-color: #82868b !important;
}
.switch-secondary.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #82868b;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-success.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #1e9f57;
  border-color: #1e9f57 !important;
}
.switch-success.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #1e9f57;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-info.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #00a5bb;
  border-color: #00a5bb !important;
}
.switch-info.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #00a5bb;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-warning.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #f08a24;
  border-color: #f08a24 !important;
}
.switch-warning.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #f08a24;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-danger.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #d42f30;
  border-color: #d42f30 !important;
}
.switch-danger.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #d42f30;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-dark.switch .switch-input:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-gray.switch .switch-input:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.was-validated .switch-input:valid ~ .switch-label, .switch-input.invalid ~ .switch-label, .switch-input.is-valid ~ .switch-label {
  color: #1e9f57;
}
.was-validated .switch-input:valid ~ .switch-toggle-slider, .switch-input.invalid ~ .switch-toggle-slider, .switch-input.is-valid ~ .switch-toggle-slider {
  border: 1px solid #1e9f57 !important;
}
.was-validated .switch-input:valid:checked ~ .switch-toggle-slider, .switch-input.invalid:checked ~ .switch-toggle-slider, .switch-input.is-valid:checked ~ .switch-toggle-slider {
  background: #1e9f57;
  border-color: #1e9f57 !important;
}
.was-validated .switch-input:valid:focus ~ .switch-toggle-slider, .switch-input.invalid:focus ~ .switch-toggle-slider, .switch-input.is-valid:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(30, 159, 87, 0.4);
}
.was-validated .switch-input:invalid ~ .switch-label, .switch-input.invalid ~ .switch-label, .switch-input.is-invalid ~ .switch-label {
  color: #d42f30;
}
.was-validated .switch-input:invalid ~ .switch-toggle-slider, .switch-input.invalid ~ .switch-toggle-slider, .switch-input.is-invalid ~ .switch-toggle-slider {
  border: 1px solid #d42f30 !important;
}
.was-validated .switch-input:invalid:checked ~ .switch-toggle-slider, .switch-input.invalid:checked ~ .switch-toggle-slider, .switch-input.is-invalid:checked ~ .switch-toggle-slider {
  background: #d42f30;
  border-color: #d42f30 !important;
}
.was-validated .switch-input:invalid:focus ~ .switch-toggle-slider, .switch-input.invalid:focus ~ .switch-toggle-slider, .switch-input.is-invalid:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(212, 47, 48, 0.4);
}
.avatar.avatar-online:after {
  background-color: #1e9f57;
}
.avatar.avatar-offline:after {
  background-color: #82868b;
}
.avatar.avatar-away:after {
  background-color: #f08a24;
}
.avatar.avatar-busy:after {
  background-color: #d42f30;
}
.avatar-xs .avatar-initial {
  font-size: 12px;
}
.avatar-sm .avatar-initial {
  font-size: 14px;
}
.avatar-group .avatar .avatar-initial {
  color: #000000;
}
.timeline .timeline-item .timeline-event .timeline-event-time {
  font-size: 15.6px;
  color: #000000;
}
.timeline .timeline-item .timeline-indicator i, .timeline .timeline-item .timeline-indicator-advanced i {
  color: #5a4fd6;
}
.timeline .timeline-item .timeline-point {
  background-color: #5a4fd6;
}
.timeline.timeline-center .timeline-item.timeline-item-left, .timeline.timeline-center .timeline-item:nth-of-type(odd):not(.timeline-item-left):not(.timeline-item-right) {
  border-right: 1px solid #b4b2bb;
}
.timeline.timeline-center .timeline-item.timeline-item-right, .timeline.timeline-center .timeline-item:nth-of-type(even):not(.timeline-item-left):not(.timeline-item-right) {
  border-left: 1px solid #b4b2bb;
}
html:not([dir=rtl]) .timeline-item {
  border-left: 1px solid #b4b2bb;
}
[dir=rtl] .timeline:not(.timeline-center) .timeline-item {
  border-right: 1px solid #b4b2bb;
}
[dir=rtl] .timeline:not(.timeline-center) .timeline-item {
  border-right: 1px solid #b4b2bb;
}
@media (max-width: 767.98px) {
.timeline.timeline-center .timeline-item:not(:last-child) {
  border-left: 1px solid #b4b2bb !important;
}
.timeline.timeline-center .timeline-item:not(:last-child) {
  border-left: 1px solid #b4b2bb !important;
}
[dir=rtl] .timeline.timeline-center .timeline-item:not(:last-child) {
  border-right: 1px solid #b4b2bb !important;
}
}
@media (max-width: 767.98px) {
[dir=rtl] .timeline-center .timeline-item .timeline-event:after {
  border-left-color: #b4b2bb;
}
}
.timeline .timeline-point-secondary {
  background-color: #82868b !important;
}
.timeline .timeline-indicator-secondary i {
  color: #000000 !important;
}
.timeline .timeline-item-success .timeline-event {
  background-color: rgba(30, 159, 87, 0.1);
}
.timeline .timeline-item-success .timeline-event:before {
  border-left-color: rgba(30, 159, 87, 0.1) !important;
  border-right-color: rgba(30, 159, 87, 0.1) !important;
}
.timeline .timeline-point-success {
  background-color: #1e9f57 !important;
  box-shadow: 0 0 0 0.1875rem rgba(30, 159, 87, 0.16);
}
.timeline .timeline-indicator-success i {
  color: #1e9f57 !important;
}
.timeline .timeline-item-info .timeline-event {
  background-color: rgba(0, 165, 187, 0.1);
}
.timeline .timeline-item-info .timeline-event:before {
  border-left-color: rgba(0, 165, 187, 0.1) !important;
  border-right-color: rgba(0, 165, 187, 0.1) !important;
}
.timeline .timeline-point-info {
  background-color: #00a5bb !important;
  box-shadow: 0 0 0 0.1875rem rgba(0, 165, 187, 0.16);
}
.timeline .timeline-indicator-info i {
  color: #00a5bb !important;
}
.timeline .timeline-item-warning .timeline-event {
  background-color: rgba(240, 138, 36, 0.1);
}
.timeline .timeline-item-warning .timeline-event:before {
  border-left-color: rgba(240, 138, 36, 0.1) !important;
  border-right-color: rgba(240, 138, 36, 0.1) !important;
}
.timeline .timeline-point-warning {
  background-color: #f08a24 !important;
  box-shadow: 0 0 0 0.1875rem rgba(240, 138, 36, 0.16);
}
.timeline .timeline-indicator-warning i {
  color: #f08a24 !important;
}
.timeline .timeline-item-danger .timeline-event {
  background-color: rgba(212, 47, 48, 0.1);
}
.timeline .timeline-item-danger .timeline-event:before {
  border-left-color: rgba(212, 47, 48, 0.1) !important;
  border-right-color: rgba(212, 47, 48, 0.1) !important;
}
.timeline .timeline-point-danger {
  background-color: #d42f30 !important;
  box-shadow: 0 0 0 0.1875rem rgba(212, 47, 48, 0.16);
}
.timeline .timeline-indicator-danger i {
  color: #d42f30 !important;
}
.timeline .timeline-indicator-gray i {
  color: #000000 !important;
}
.divider .divider-text {
  font-size: 14.8px;
}
.divider.divider-vertical .divider-text .badge-divider-bg {
  font-size: 13px;
}
.divider.divider-secondary.divider-vertical:before, .divider.divider-secondary.divider-vertical:after, .divider.divider-secondary .divider-text:before, .divider.divider-secondary .divider-text:after {
  border-color: #82868b;
}
.divider.divider-success.divider-vertical:before, .divider.divider-success.divider-vertical:after, .divider.divider-success .divider-text:before, .divider.divider-success .divider-text:after {
  border-color: #1e9f57;
}
.divider.divider-info.divider-vertical:before, .divider.divider-info.divider-vertical:after, .divider.divider-info .divider-text:before, .divider.divider-info .divider-text:after {
  border-color: #00a5bb;
}
.divider.divider-warning.divider-vertical:before, .divider.divider-warning.divider-vertical:after, .divider.divider-warning .divider-text:before, .divider.divider-warning .divider-text:after {
  border-color: #f08a24;
}
.divider.divider-danger.divider-vertical:before, .divider.divider-danger.divider-vertical:after, .divider.divider-danger .divider-text:before, .divider.divider-danger .divider-text:after {
  border-color: #d42f30;
}
.footer-light {
  color: #000000;
}
.footer-light .footer-text {
  color: #000000;
}
.footer-light .footer-link {
  color: #000000;
}
.footer-light .footer-link:hover, .footer-light .footer-link:focus {
  color: #000000;
}
.footer-light .show > .footer-link, .footer-light .active > .footer-link, .footer-light .footer-link.show, .footer-light .footer-link.active {
  color: #000000;
}
.btn-white {
  color: #000000;
}
.btn-white:hover {
  color: #000000 !important;
}
.btn-check:focus + .btn-white, .btn-white:focus, .btn-white.focus {
  color: #000000;
}
.btn-check:checked + .btn-white, .btn-check:active + .btn-white, .btn-white:active, .btn-white.active, .btn-white.show.dropdown-toggle, .show > .btn-white.dropdown-toggle {
  color: #000000 !important;
}
.btn-label-white {
  color: #000000;
}
.btn-outline-white .badge {
  color: #000000;
}
.navbar.bg-secondary .search-input-wrapper .search-input, .navbar.bg-secondary .search-input-wrapper .search-toggler {
  background-color: #82868b !important;
}
.navbar.bg-success {
  background-color: rgba(30, 159, 87, 0.95) !important;
}
.navbar.bg-success .search-input-wrapper .search-input, .navbar.bg-success .search-input-wrapper .search-toggler {
  background-color: #1e9f57 !important;
}
.navbar.bg-info {
  background-color: rgba(0, 165, 187, 0.95) !important;
}
.navbar.bg-info .search-input-wrapper .search-input, .navbar.bg-info .search-input-wrapper .search-toggler {
  background-color: #00a5bb !important;
}
.navbar.bg-warning {
  background-color: rgba(240, 138, 36, 0.95) !important;
}
.navbar.bg-warning .search-input-wrapper .search-input, .navbar.bg-warning .search-input-wrapper .search-toggler {
  background-color: #f08a24 !important;
}
.navbar.bg-danger {
  background-color: rgba(212, 47, 48, 0.95) !important;
}
.navbar.bg-danger .search-input-wrapper .search-input, .navbar.bg-danger .search-input-wrapper .search-toggler {
  background-color: #d42f30 !important;
}
.navbar.bg-gray .navbar-brand, .navbar.bg-gray .navbar-brand a {
  color: #000000;
}
.navbar.bg-gray .navbar-brand:hover, .navbar.bg-gray .navbar-brand:focus, .navbar.bg-gray .navbar-brand a:hover, .navbar.bg-gray .navbar-brand a:focus {
  color: #000000;
}
.navbar.bg-gray .navbar-nav > .nav-link:hover, .navbar.bg-gray .navbar-nav > .nav-link:focus, .navbar.bg-gray .navbar-nav > .nav-item > .nav-link:hover, .navbar.bg-gray .navbar-nav > .nav-item > .nav-link:focus, .navbar.bg-gray .navbar-nav > .nav > .nav-item > .nav-link:hover, .navbar.bg-gray .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #000000;
}
.navbar.bg-gray .navbar-nav .show > .nav-link, .navbar.bg-gray .navbar-nav .active > .nav-link, .navbar.bg-gray .navbar-nav .nav-link.show, .navbar.bg-gray .navbar-nav .nav-link.active {
  color: #000000;
}
.navbar.bg-gray .navbar-text a {
  color: #000000;
}
.navbar.bg-gray .navbar-text a:hover, .navbar.bg-gray .navbar-text a:focus {
  color: #000000;
}
.navbar.bg-white {
  color: #000000;
}
.navbar.bg-white .navbar-brand, .navbar.bg-white .navbar-brand a {
  color: #000000;
}
.navbar.bg-white .navbar-brand:hover, .navbar.bg-white .navbar-brand:focus, .navbar.bg-white .navbar-brand a:hover, .navbar.bg-white .navbar-brand a:focus {
  color: #000000;
}
.navbar.bg-white .navbar-search-wrapper .navbar-search-icon, .navbar.bg-white .navbar-search-wrapper .search-input {
  color: #000000;
}
.navbar.bg-white .search-input-wrapper .search-input, .navbar.bg-white .search-input-wrapper .search-toggler {
  color: #000000;
}
.navbar.bg-white .navbar-nav > .nav-link, .navbar.bg-white .navbar-nav > .nav-item > .nav-link, .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link {
  color: #000000;
}
.navbar.bg-white .navbar-nav > .nav-link:hover, .navbar.bg-white .navbar-nav > .nav-link:focus, .navbar.bg-white .navbar-nav > .nav-item > .nav-link:hover, .navbar.bg-white .navbar-nav > .nav-item > .nav-link:focus, .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link:hover, .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #000000;
}
.navbar.bg-white .navbar-nav .show > .nav-link, .navbar.bg-white .navbar-nav .active > .nav-link, .navbar.bg-white .navbar-nav .nav-link.show, .navbar.bg-white .navbar-nav .nav-link.active {
  color: #000000;
}
.navbar.bg-white .navbar-toggler {
  color: #000000;
}
.navbar.bg-white .navbar-text {
  color: #000000;
}
.navbar.bg-white .navbar-text a {
  color: #000000;
}
.navbar.bg-white .navbar-text a:hover, .navbar.bg-white .navbar-text a:focus {
  color: #000000;
}
.navbar.bg-light {
  color: #000000;
}
.navbar.bg-light .navbar-brand, .navbar.bg-light .navbar-brand a {
  color: #000000;
}
.navbar.bg-light .navbar-brand:hover, .navbar.bg-light .navbar-brand:focus, .navbar.bg-light .navbar-brand a:hover, .navbar.bg-light .navbar-brand a:focus {
  color: #000000;
}
.navbar.bg-light .navbar-search-wrapper .navbar-search-icon, .navbar.bg-light .navbar-search-wrapper .search-input {
  color: #000000;
}
.navbar.bg-light .search-input-wrapper .search-input, .navbar.bg-light .search-input-wrapper .search-toggler {
  color: #000000;
}
.navbar.bg-light .navbar-nav > .nav-link, .navbar.bg-light .navbar-nav > .nav-item > .nav-link, .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link {
  color: #000000;
}
.navbar.bg-light .navbar-nav > .nav-link:hover, .navbar.bg-light .navbar-nav > .nav-link:focus, .navbar.bg-light .navbar-nav > .nav-item > .nav-link:hover, .navbar.bg-light .navbar-nav > .nav-item > .nav-link:focus, .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link:hover, .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #000000;
}
.navbar.bg-light .navbar-nav .show > .nav-link, .navbar.bg-light .navbar-nav .active > .nav-link, .navbar.bg-light .navbar-nav .nav-link.show, .navbar.bg-light .navbar-nav .nav-link.active {
  color: #000000;
}
.navbar.bg-light .navbar-toggler {
  color: #000000;
}
.navbar.bg-light .navbar-text {
  color: #000000;
}
.navbar.bg-light .navbar-text a {
  color: #000000;
}
.navbar.bg-light .navbar-text a:hover, .navbar.bg-light .navbar-text a:focus {
  color: #000000;
}
.navbar.bg-lighter {
  color: #000000;
}
.navbar.bg-lighter .navbar-brand, .navbar.bg-lighter .navbar-brand a {
  color: #000000;
}
.navbar.bg-lighter .navbar-brand:hover, .navbar.bg-lighter .navbar-brand:focus, .navbar.bg-lighter .navbar-brand a:hover, .navbar.bg-lighter .navbar-brand a:focus {
  color: #000000;
}
.navbar.bg-lighter .navbar-search-wrapper .navbar-search-icon, .navbar.bg-lighter .navbar-search-wrapper .search-input {
  color: #000000;
}
.navbar.bg-lighter .search-input-wrapper .search-input, .navbar.bg-lighter .search-input-wrapper .search-toggler {
  color: #000000;
}
.navbar.bg-lighter .navbar-nav > .nav-link, .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link, .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link {
  color: #000000;
}
.navbar.bg-lighter .navbar-nav > .nav-link:hover, .navbar.bg-lighter .navbar-nav > .nav-link:focus, .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link:hover, .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link:focus, .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link:hover, .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #000000;
}
.navbar.bg-lighter .navbar-nav .show > .nav-link, .navbar.bg-lighter .navbar-nav .active > .nav-link, .navbar.bg-lighter .navbar-nav .nav-link.show, .navbar.bg-lighter .navbar-nav .nav-link.active {
  color: #000000;
}
.navbar.bg-lighter .navbar-toggler {
  color: #000000;
}
.navbar.bg-lighter .navbar-text {
  color: #000000;
}
.navbar.bg-lighter .navbar-text a {
  color: #000000;
}
.navbar.bg-lighter .navbar-text a:hover, .navbar.bg-lighter .navbar-text a:focus {
  color: #000000;
}
.layout-footer-fixed .layout-horizontal .footer.bg-secondary {
  background-color: #82868b !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-secondary .footer-container {
  background-color: #82868b !important;
}
.layout-footer-fixed .layout-horizontal .footer.bg-success {
  background-color: #1e9f57 !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-success .footer-container {
  background-color: #1e9f57 !important;
}
.layout-footer-fixed .layout-horizontal .footer.bg-info {
  background-color: #00a5bb !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-info .footer-container {
  background-color: #00a5bb !important;
}
.layout-footer-fixed .layout-horizontal .footer.bg-warning {
  background-color: #f08a24 !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-warning .footer-container {
  background-color: #f08a24 !important;
}
.layout-footer-fixed .layout-horizontal .footer.bg-danger {
  background-color: #d42f30 !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-danger .footer-container {
  background-color: #d42f30 !important;
}
.footer.bg-gray .footer-link:hover, .footer.bg-gray .footer-link:focus {
  color: #000000;
}
.footer.bg-gray .footer-text {
  color: #000000;
}
.footer.bg-gray .show > .footer-link, .footer.bg-gray .active > .footer-link, .footer.bg-gray .footer-link.show, .footer.bg-gray .footer-link.active {
  color: #000000;
}
.layout-footer-fixed .layout-horizontal .footer.bg-white {
  color: #000000;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-white .footer-container {
  color: #000000;
}
.footer.bg-white .footer-link {
  color: #000000;
}
.footer.bg-white .footer-link:hover, .footer.bg-white .footer-link:focus {
  color: #000000;
}
.footer.bg-white .footer-text {
  color: #000000;
}
.footer.bg-white .show > .footer-link, .footer.bg-white .active > .footer-link, .footer.bg-white .footer-link.show, .footer.bg-white .footer-link.active {
  color: #000000;
}
.layout-footer-fixed .layout-horizontal .footer.bg-light {
  color: #000000;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-light .footer-container {
  color: #000000;
}
.footer.bg-light .footer-link {
  color: #000000;
}
.footer.bg-light .footer-link:hover, .footer.bg-light .footer-link:focus {
  color: #000000;
}
.footer.bg-light .footer-text {
  color: #000000;
}
.footer.bg-light .show > .footer-link, .footer.bg-light .active > .footer-link, .footer.bg-light .footer-link.show, .footer.bg-light .footer-link.active {
  color: #000000;
}
.layout-footer-fixed .layout-horizontal .footer.bg-lighter {
  color: #000000;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-lighter .footer-container {
  color: #000000;
}
.footer.bg-lighter .footer-link {
  color: #000000;
}
.footer.bg-lighter .footer-link:hover, .footer.bg-lighter .footer-link:focus {
  color: #000000;
}
.footer.bg-lighter .footer-text {
  color: #000000;
}
.footer.bg-lighter .show > .footer-link, .footer.bg-lighter .active > .footer-link, .footer.bg-lighter .footer-link.show, .footer.bg-lighter .footer-link.active {
  color: #000000;
}
/* ---- theme-default.css ---- */
.bg-menu-theme .menu-sub > .menu-item > .menu-link:before {
  font-size: 12.4px;
}
.text-main {
  color: #3d9f9e!important;
}
.text-primary {
  color: #5a4fd6 !important;
}
.bg-label-main {
  color: #3d9f9e !important;
}
.btn-main {
  background-color: #3d9f9e;
  border-color: #3d9f9e;
}
.btn-main:hover {
  background-color: #2e8584 !important;
  border-color: #2e8584 !important;
}
.btn-light-main:hover {
  background-color: #2e8584 !important;
  border-color: #2e8584 !important;
}
.text-body[href]:hover {
  color: #4a40bf !important;
}
.bg-primary {
  background-color: #5a4fd6 !important;
}
.dropdown-notifications-item:not(.mark-as-read) .dropdown-notifications-read span {
  background-color: #5a4fd6;
}
.bg-label-primary {
  background-color: #d9d5fb !important;
  color: #5a4fd6 !important;
}
.bg-label-hover-primary {
  background-color: #d9d5fb !important;
  color: #5a4fd6 !important;
}
.bg-label-hover-primary:hover {
  background-color: #5a4fd6 !important;
}
.bg-gradient-primary {
  background-image: linear-gradient(45deg, #5a4fd6, #b9b3f8) !important;
}
.bg-primary.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(90, 79, 214, 0.3);
}
.page-item.active .page-link, .pagination li.active > a:not(.page-link) {
  border-color: #3d9f9e;
  background-color: #3d9f9e;
}
.page-item > .page-link.active {
  border-color: #5a4fd6;
  background-color: #5a4fd6;
}
.page-item.first .page-link.active, .page-item.last .page-link.active, .page-item.next .page-link.active, .page-item.prev .page-link.active, .page-item.previous .page-link.active {
  border-color: #5a4fd6;
  background-color: #5a4fd6;
}
.progress-bar {
  background-color: #5a4fd6;
}
.modal-onboarding .carousel-indicators [data-bs-target] {
  background-color: #5a4fd6;
}
.carousel-control-prev, .carousel-control-next {
  color: #5a4fd6;
}
.carousel-control-prev:hover, .carousel-control-prev:focus, .carousel-control-next:hover, .carousel-control-next:focus {
  color: #5a4fd6;
}
.list-group-item-primary {
  border-color: #5a4fd6;
  border-color: #5a4fd6;
  color: #5a4fd6 !important;
}
a.list-group-item-primary, button.list-group-item-primary {
  color: #5a4fd6;
}
a.list-group-item-primary:hover, a.list-group-item-primary:focus, button.list-group-item-primary:hover, button.list-group-item-primary:focus {
  border-color: #5a4fd6;
  color: #5a4fd6;
}
a.list-group-item-primary.active, button.list-group-item-primary.active {
  border-color: #5a4fd6 !important;
  background-color: #5a4fd6 !important;
}
.list-group-item-action.active, .list-group-item-action.active:hover, .list-group-item-action.active:focus {
  border-color: #5a4fd6;
  background-color: #5a4fd6;
}
.list-group.list-group-timeline .list-group-timeline-primary:before {
  border-color: #5a4fd6;
  background-color: #5a4fd6;
}
.alert-primary {
  color: #5a4fd6;
}
.alert-primary .alert-link {
  color: #5a4fd6;
}
.alert-primary hr {
  background-color: #5a4fd6 !important;
}
.tooltip-primary .tooltip-inner, .tooltip-primary > .tooltip .tooltip-inner, .ngb-tooltip-primary + ngb-tooltip-window .tooltip-inner {
  background: #5a4fd6;
}
.tooltip-primary.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #5a4fd6;
}
.tooltip-primary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #5a4fd6;
}
[dir=rtl] .tooltip-primary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #5a4fd6;
}
.tooltip-primary.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #5a4fd6;
}
.tooltip-primary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #5a4fd6;
}
[dir=rtl] .tooltip-primary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #5a4fd6;
}
.popover-primary, .popover-primary > .popover, .ngb-popover-primary + ngb-popover-window {
  background: #5a4fd6;
}
.popover-primary .popover-header, .popover-primary > .popover .popover-header, .ngb-popover-primary + ngb-popover-window .popover-header {
  border-color: #5a4fd6;
}
.popover-primary.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .popover-primary > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #5a4fd6 !important;
}
.popover-primary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .popover-primary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #5a4fd6 !important;
}
[dir=rtl] .popover-primary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .popover-primary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #5a4fd6 !important;
}
.popover-primary.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .popover-primary > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #5a4fd6 !important;
}
.popover-primary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .popover-primary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #5a4fd6 !important;
}
[dir=rtl] .popover-primary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .popover-primary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #5a4fd6 !important;
}
.table-primary {
  --bs-table-striped-color: #000000;
  --bs-table-active-color: #000000;
  --bs-table-hover-color: #000000;
  color: #000000;
}
.table-primary .btn-icon {
  color: #000000;
}
.btn-primary {
  background-color: #5a4fd6;
  border-color: #5a4fd6;
}
.btn-primary:hover {
  background-color: #4a40bf !important;
  border-color: #4a40bf !important;
}
.btn-check:focus + .btn-primary, .btn-primary:focus, .btn-primary.focus {
  background-color: #4a40bf;
  border-color: #4a40bf;
}
.btn-check:checked + .btn-primary, .btn-check:active + .btn-primary, .btn-primary:active, .btn-primary.active, .btn-primary.show.dropdown-toggle, .show > .btn-primary.dropdown-toggle {
  background-color: #4a40bf !important;
  border-color: #4a40bf !important;
}
.btn-primary.disabled, .btn-primary:disabled {
  background-color: #5a4fd6 !important;
  border-color: #5a4fd6 !important;
}
.btn-group .btn-primary, .input-group .btn-primary {
  border-right: var(--bs-border-width) solid #4a40bf;
  border-left: var(--bs-border-width) solid #4a40bf;
}
.btn-group-vertical .btn-primary {
  border-top-color: #4a40bf;
  border-bottom-color: #4a40bf;
}
.btn-label-primary {
  color: #5a4fd6;
}
.btn-label-primary.waves-effect .waves-ripple {
  background: radial-gradient(rgba(90, 79, 214, 0.2) 0, rgba(90, 79, 214, 0.3) 40%, rgba(90, 79, 214, 0.4) 50%, rgba(90, 79, 214, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-label-primary:hover {
  color: #5a4fd6 !important;
}
.btn-label-primary:focus, .btn-label-primary.focus {
  color: #5a4fd6;
}
.btn-label-primary:active, .btn-label-primary.active, .btn-label-primary.show.dropdown-toggle, .show > .btn-label-primary.dropdown-toggle {
  color: #5a4fd6 !important;
}
.btn-label-primary.disabled, .btn-label-primary:disabled {
  color: #5a4fd6 !important;
  background: #d9d5fb !important;
}
.btn-outline-primary {
  color: #5a4fd6;
  border-color: #5a4fd6;
}
.btn-outline-primary.waves-effect .waves-ripple {
  background: radial-gradient(rgba(90, 79, 214, 0.2) 0, rgba(90, 79, 214, 0.3) 40%, rgba(90, 79, 214, 0.4) 50%, rgba(90, 79, 214, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.btn-outline-primary:hover {
  color: #5a4fd6 !important;
  border-color: #5a4fd6 !important;
}
.btn-check:focus + .btn-outline-primary, .btn-outline-primary:focus {
  color: #5a4fd6;
  border-color: #5a4fd6;
}
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #5a4fd6 !important;
  border-color: #5a4fd6 !important;
}
.btn-outline-primary.disabled, .btn-outline-primary:disabled {
  color: #5a4fd6 !important;
}
.btn-outline-primary .badge {
  background: #5a4fd6;
  border-color: #5a4fd6;
}
.btn-outline-primary:hover .badge, .btn-outline-primary:focus:hover .badge, .btn-outline-primary:active .badge, .btn-outline-primary.active .badge, .show > .btn-outline-primary.dropdown-toggle .badge {
  background: #5a4fd6;
  border-color: #5a4fd6;
}
.dropdown-item:not(.disabled).active, .dropdown-item:not(.disabled):active {
  background-color: #5a4fd6;
}
.dropdown-menu > li:not(.disabled) > a:not(.dropdown-item):active, .dropdown-menu > li.active:not(.disabled) > a:not(.dropdown-item) {
  background-color: #5a4fd6;
}
.nav-pills .nav-link.active, .nav-pills .nav-link.active:hover, .nav-pills .nav-link.active:focus {
  background-color: #5a4fd6;
}
.nav-tabs .nav-link.active, .nav-tabs .nav-link.active:hover, .nav-tabs .nav-link.active:focus, .nav-tabs .nav-link.active, .nav-tabs .nav-link.active:hover, .nav-tabs .nav-link.active:focus {
  box-shadow: 0 -2px 0 #5a4fd6 inset;
}
.nav-align-bottom .nav-tabs .nav-link.active, .nav-align-bottom .nav-tabs .nav-link.active:hover, .nav-align-bottom .nav-tabs .nav-link.active:focus, .nav-align-bottom .nav-tabs .nav-link.active, .nav-align-bottom .nav-tabs .nav-link.active:hover, .nav-align-bottom .nav-tabs .nav-link.active:focus {
  box-shadow: 0 2px 0 #5a4fd6 inset;
}
.nav-align-left .nav-tabs .nav-link.active, .nav-align-left .nav-tabs .nav-link.active:hover, .nav-align-left .nav-tabs .nav-link.active:focus, .nav-align-left .nav-tabs .nav-link.active, .nav-align-left .nav-tabs .nav-link.active:hover, .nav-align-left .nav-tabs .nav-link.active:focus {
  box-shadow: -2px 0px 0 #5a4fd6 inset;
}
.nav-align-right .nav-tabs .nav-link.active, .nav-align-right .nav-tabs .nav-link.active:hover, .nav-align-right .nav-tabs .nav-link.active:focus, .nav-align-right .nav-tabs .nav-link.active, .nav-align-right .nav-tabs .nav-link.active:hover, .nav-align-right .nav-tabs .nav-link.active:focus {
  box-shadow: 2px 0px 0 #5a4fd6 inset;
}
[dir=rtl] .nav-align-left .nav-tabs .nav-link.active, [dir=rtl] .nav-align-left .nav-tabs .nav-link.active:hover, [dir=rtl] .nav-align-left .nav-tabs .nav-link.active:focus, [dir=rtl] .nav-align-left .nav-tabs .nav-link.active, [dir=rtl] .nav-align-left .nav-tabs .nav-link.active:hover, [dir=rtl] .nav-align-left .nav-tabs .nav-link.active:focus {
  box-shadow: 2px 0px 0 #5a4fd6 inset;
}
[dir=rtl] .nav-align-right .nav-tabs .nav-link.active, [dir=rtl] .nav-align-right .nav-tabs .nav-link.active:hover, [dir=rtl] .nav-align-right .nav-tabs .nav-link.active:focus, [dir=rtl] .nav-align-right .nav-tabs .nav-link.active, [dir=rtl] .nav-align-right .nav-tabs .nav-link.active:hover, [dir=rtl] .nav-align-right .nav-tabs .nav-link.active:focus {
  box-shadow: -2px 0px 0 #5a4fd6 inset;
}
.form-control:focus, .form-select:focus {
  border-color: #3d9f9e !important;
}
.input-group:focus-within .form-control, .input-group:focus-within .input-group-text {
  border-color: #5a4fd6 !important;
}
.form-check-input:focus {
  border-color: #5a4fd6;
}
.form-check-input:checked, .form-check-input[type=checkbox]:indeterminate {
  background-color: #3d9f9e;
  border-color: #3d9f9e;
}
.custom-option.checked {
  border: 2px solid #3d9f9e;
}
.form-control:focus ~ .form-label {
  border-color: #3d9f9e;
}
.switch-input:checked ~ .switch-toggle-slider {
  background: #3d9f9e;
  border-color: #3d9f9e !important;
}
.switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #3d9f9e;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.switch-primary.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #5a4fd6;
  border-color: #5a4fd6 !important;
}
.switch-primary.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #5a4fd6;
  box-shadow: 0 0 0.25rem 0.05rem rgba(90, 79, 214, 0.1);
}
.timeline .timeline-item-primary .timeline-event {
  background-color: rgba(90, 79, 214, 0.1);
}
.timeline .timeline-item-primary .timeline-event:before {
  border-left-color: rgba(90, 79, 214, 0.1) !important;
  border-right-color: rgba(90, 79, 214, 0.1) !important;
}
.timeline .timeline-point-primary {
  background-color: #5a4fd6 !important;
  box-shadow: 0 0 0 0.1875rem rgba(90, 79, 214, 0.16);
}
.timeline .timeline-indicator-primary i {
  color: #5a4fd6 !important;
}
.divider.divider-primary.divider-vertical:before, .divider.divider-primary.divider-vertical:after, .divider.divider-primary .divider-text:before, .divider.divider-primary .divider-text:after {
  border-color: #5a4fd6;
}
.navbar.bg-primary {
  background-color: rgba(90, 79, 214, 0.95) !important;
}
.navbar.bg-primary .search-input-wrapper .search-input, .navbar.bg-primary .search-input-wrapper .search-toggler {
  background-color: #5a4fd6 !important;
}
.menu.bg-primary {
  background-color: #5a4fd6 !important;
}
.menu.bg-primary.menu-horizontal {
  background-color: rgba(90, 79, 214, 0.95) !important;
}
.menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, #5a4fd6 22.16%, rgba(119, 107, 240, 0.7) 76.47%);
}
[dir=rtl] .menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, rgba(119, 107, 240, 0.7) 22.16%, #5a4fd6 76.47%) !important;
}
.menu.bg-primary.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, #5a4fd6 22.16%, rgba(119, 107, 240, 0.7) 76.47%);
}
[dir=rtl] .menu.bg-primary.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, rgba(119, 107, 240, 0.7) 22.16%, #5a4fd6 76.47%);
}
.menu.bg-primary.menu-horizontal .menu-inner .menu-item:not(.menu-item-closing) > .menu-sub, .menu.bg-primary.menu-horizontal .menu-inner .menu-item.open > .menu-toggle {
  background: #5a4fd6;
}
.menu.bg-primary.menu-horizontal .menu-item.active > .menu-link:not(.menu-toggle) {
  background: #5a4fd6;
  color: #5a4fd6 !important;
}
.menu.bg-primary .menu-inner-shadow {
  background: linear-gradient(#5a4fd6 41%, rgba(90, 79, 214, 0.11) 95%, rgba(90, 79, 214, 0));
}
.layout-footer-fixed .layout-horizontal .footer.bg-primary {
  background-color: #5a4fd6 !important;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .footer.bg-primary .footer-container {
  background-color: #5a4fd6 !important;
}
.form-floating > .form-control:focus ~ label, .form-floating > .form-control:not(:placeholder-shown) ~ label, .form-floating > .form-select ~ label {
  color: #5a4fd6;
}
.form-floating > .form-control:-webkit-autofill ~ label {
  color: #5a4fd6;
}
.svg-illustration svg {
  fill: #5a4fd6;
}
.jstree-default .jstree-wholerow-hovered, .jstree-default .jstree-hovered {
  background: rgba(90, 79, 214, 0.08);
  color: #5a4fd6;
}
.jstree-default .jstree-wholerow-clicked, .jstree-default .jstree-clicked {
  background: #5a4fd6;
}
.jstree-default-dark .jstree-wholerow-hovered, .jstree-default-dark .jstree-hovered {
  background: rgba(90, 79, 214, 0.08);
  color: #5a4fd6;
}
.jstree-default-dark .jstree-wholerow-clicked, .jstree-default-dark .jstree-clicked {
  background: #5a4fd6;
}
.card.card-border-shadow-primary:hover::after {
  border-bottom-color: #5a4fd6;
}
html:not([dir=rtl]) .border-primary, html[dir=rtl] .border-primary {
  border-color: #5a4fd6 !important;
}
a {
  color: #5a4fd6;
}
.fill-primary {
  fill: #5a4fd6;
}
.noUi-primary .noUi-base .noUi-connect {
  background: #5a4fd6 !important;
}
.select2-container--default.select2-container--focus .select2-selection, .select2-container--default.select2-container--open .select2-selection {
  border-color: #5a4fd6 !important;
}
.select2-primary .select2-container--default .select2-selection--multiple .select2-selection__choice {
  background: rgba(90, 79, 214, 0.16) !important;
  color: #5a4fd6 !important;
}
.tagify--focus {
  border-color: #5a4fd6 !important;
}
.tagify__dropdown__item--active {
  background: #5a4fd6 !important;
}
table.dataTable.dtr-column > tbody > tr > td.control:before, table.dataTable.dtr-column > tbody > tr > th.control:before {
  background-color: #5a4fd6;
}
.bootstrap-select .dropdown-menu.inner a[aria-selected=true] {
  background: #5a4fd6 !important;
}
.bootstrap-select .dropdown-toggle.show {
  border-color: #5a4fd6;
}
.datepicker table tr td.active, .datepicker table tr td.active.highlighted, .datepicker table tr td .focused, .datepicker table tr td span.active, .datepicker table tr td span.active.disabled, .datepicker table tr td.range-start, .datepicker table tr td.range-end {
  background: #5a4fd6 !important;
}
.datepicker table tr td.range, .datepicker table tr td.range.highlighted, .datepicker table tr td.range.today {
  color: #5a4fd6 !important;
}
.datepicker table tr td.range.disabled, .datepicker table tr td.range.highlighted.disabled, .datepicker table tr td.range.today.disabled {
  color: rgba(90, 79, 214, 0.5) !important;
}
.datepicker table tr td.today:not(.active) {
  box-shadow: 0 0 0 1px #5a4fd6 inset;
}
.flatpickr-day.today {
  border-color: #5a4fd6;
}
.flatpickr-day.inRange, .flatpickr-day.nextMonthDay.inRange, .flatpickr-day.prevMonthDay.inRange, .flatpickr-day.today.inRange, .flatpickr-day.prevMonthDay.today.inRange, .flatpickr-day.nextMonthDay.today.inRange {
  color: #5a4fd6 !important;
}
.flatpickr-day.selected, .flatpickr-day.selected.inRange, .flatpickr-day.selected:focus, .flatpickr-day.selected:hover, .flatpickr-day.selected.nextMonthDay, .flatpickr-day.selected.prevMonthDay, .flatpickr-day.startRange, .flatpickr-day.startRange.inRange, .flatpickr-day.startRange:focus, .flatpickr-day.startRange:hover, .flatpickr-day.startRange.nextMonthDay, .flatpickr-day.startRange.prevMonthDay, .flatpickr-day.endRange, .flatpickr-day.endRange.inRange, .flatpickr-day.endRange:focus, .flatpickr-day.endRange:hover, .flatpickr-day.endRange.nextMonthDay, .flatpickr-day.endRange.prevMonthDay, .flatpickr-day.week.selected {
  background: #5a4fd6 !important;
  border-color: #5a4fd6 !important;
}
.daterangepicker td.active:not(.off) {
  background: #5a4fd6 !important;
}
.daterangepicker .start-date:not(.end-date):not(.off), .daterangepicker .end-date:not(.start-date):not(.off) {
  background-color: #5a4fd6;
}
.daterangepicker .start-date:not(.end-date):not(.off):hover, .daterangepicker .end-date:not(.start-date):not(.off):hover {
  background-color: #5a4fd6 !important;
}
.daterangepicker .input-mini.active {
  border-color: #5a4fd6 !important;
}
.daterangepicker td.in-range:not(.start-date):not(.end-date):not(.off) {
  color: #5a4fd6 !important;
}
.ranges li.active {
  background-color: #5a4fd6 !important;
}
li.ui-timepicker-selected, .ui-timepicker-list .ui-timepicker-selected:hover {
  background: #5a4fd6 !important;
}
.ql-snow.ql-toolbar button:hover, .ql-snow.ql-toolbar button:focus, .ql-snow.ql-toolbar button.ql-active, .ql-snow.ql-toolbar .ql-picker-label:hover, .ql-snow.ql-toolbar .ql-picker-label.ql-active, .ql-snow.ql-toolbar .ql-picker-item:hover, .ql-snow.ql-toolbar .ql-picker-item.ql-selected, .ql-snow .ql-toolbar button:hover, .ql-snow .ql-toolbar button:focus, .ql-snow .ql-toolbar button.ql-active, .ql-snow .ql-toolbar .ql-picker-label:hover, .ql-snow .ql-toolbar .ql-picker-label.ql-active, .ql-snow .ql-toolbar .ql-picker-item:hover, .ql-snow .ql-toolbar .ql-picker-item.ql-selected {
  color: #5a4fd6 !important;
}
.ql-snow.ql-toolbar button:hover .ql-fill, .ql-snow.ql-toolbar button:focus .ql-fill, .ql-snow.ql-toolbar button.ql-active .ql-fill, .ql-snow.ql-toolbar .ql-picker-label:hover .ql-fill, .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-fill, .ql-snow.ql-toolbar .ql-picker-item:hover .ql-fill, .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-fill, .ql-snow.ql-toolbar button:hover .ql-stroke.ql-fill, .ql-snow.ql-toolbar button:focus .ql-stroke.ql-fill, .ql-snow.ql-toolbar button.ql-active .ql-stroke.ql-fill, .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke.ql-fill, .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke.ql-fill, .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke.ql-fill, .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke.ql-fill, .ql-snow .ql-toolbar button:hover .ql-fill, .ql-snow .ql-toolbar button:focus .ql-fill, .ql-snow .ql-toolbar button.ql-active .ql-fill, .ql-snow .ql-toolbar .ql-picker-label:hover .ql-fill, .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-fill, .ql-snow .ql-toolbar .ql-picker-item:hover .ql-fill, .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-fill, .ql-snow .ql-toolbar button:hover .ql-stroke.ql-fill, .ql-snow .ql-toolbar button:focus .ql-stroke.ql-fill, .ql-snow .ql-toolbar button.ql-active .ql-stroke.ql-fill, .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke.ql-fill, .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke.ql-fill, .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke.ql-fill, .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke.ql-fill {
  fill: #5a4fd6 !important;
}
.ql-snow.ql-toolbar button:hover .ql-stroke, .ql-snow.ql-toolbar button:focus .ql-stroke, .ql-snow.ql-toolbar button.ql-active .ql-stroke, .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke, .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke, .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke, .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke, .ql-snow.ql-toolbar button:hover .ql-stroke-miter, .ql-snow.ql-toolbar button:focus .ql-stroke-miter, .ql-snow.ql-toolbar button.ql-active .ql-stroke-miter, .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke-miter, .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke-miter, .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke-miter, .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke-miter, .ql-snow .ql-toolbar button:hover .ql-stroke, .ql-snow .ql-toolbar button:focus .ql-stroke, .ql-snow .ql-toolbar button.ql-active .ql-stroke, .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke, .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke, .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke, .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke, .ql-snow .ql-toolbar button:hover .ql-stroke-miter, .ql-snow .ql-toolbar button:focus .ql-stroke-miter, .ql-snow .ql-toolbar button.ql-active .ql-stroke-miter, .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke-miter, .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke-miter, .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke-miter, .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke-miter {
  stroke: #5a4fd6 !important;
}
.tt-suggestion:active, .tt-cursor {
  background: #5a4fd6 !important;
}
.dropzone.dz-drag-hover {
  border-color: #5a4fd6 !important;
}
.swiper-pagination-bullet.swiper-pagination-bullet-active, .swiper-pagination.swiper-pagination-progressbar .swiper-pagination-progressbar-fill {
  background: #5a4fd6 !important;
}
.sk-primary.sk-plane, .sk-primary .sk-chase-dot:before, .sk-primary .sk-bounce-dot, .sk-primary .sk-wave-rect, .sk-primary.sk-pulse, .sk-primary .sk-swing-dot, .sk-primary .sk-circle-dot:before, .sk-primary .sk-circle-fade-dot:before, .sk-primary .sk-grid-cube, .sk-primary .sk-fold-cube:before {
  background-color: #5a4fd6;
}
.plyr input[type=range]::-ms-fill-lower {
  background: #5a4fd6 !important;
}
.plyr input[type=range]:active::-webkit-slider-thumb {
  background: #5a4fd6 !important;
}
.plyr input[type=range]:active::-moz-range-thumb {
  background: #5a4fd6 !important;
}
.plyr input[type=range]:active::-ms-thumb {
  background: #5a4fd6 !important;
}
.plyr--video .plyr__control.plyr__control--overlaid, .plyr--video .plyr__controls button.tab-focus:focus, .plyr--video .plyr__control[aria-expanded=true], .plyr--video .plyr__controls button:hover {
  background: #5a4fd6 !important;
}
.plyr--audio .plyr__controls button.tab-focus:focus, .plyr--audio .plyr__control[aria-expanded=true], .plyr--audio .plyr__controls button:hover {
  background: #5a4fd6 !important;
}
.plyr__play-large {
  background: #5a4fd6 !important;
}
.plyr__progress--played, .plyr__volume--display {
  color: #5a4fd6 !important;
}
.plyr--full-ui input[type=range] {
  color: #5a4fd6 !important;
}
.plyr__menu__container .plyr__control[role=menuitemradio][aria-checked=true]::before {
  background: #5a4fd6 !important;
}
.fc .fc-event-primary:not(.fc-list-event) {
  background-color: #d9d5fb !important;
  color: #5a4fd6 !important;
}
.fc .fc-event-primary.fc-list-event .fc-list-event-dot {
  border-color: #5a4fd6 !important;
}
.fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button) {
  background-color: rgba(90, 79, 214, 0.16) !important;
  color: #5a4fd6;
}
.fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button).fc-button-active, .fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button):hover {
  background-color: rgba(90, 79, 214, 0.24) !important;
  color: #5a4fd6;
}
.swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step, .swal2-progress-steps[class] .swal2-progress-step-line, .swal2-progress-steps[class] .swal2-active-progress-step, .swal2-progress-steps[class] .swal2-progress-step {
  background: #5a4fd6;
}
.swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step ~ .swal2-progress-step, .swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step ~ .swal2-progress-step-line {
  background: #d9d5fb;
}
.pcr-app .pcr-type.active, .pcr-app .pcr-save {
  background: #5a4fd6 !important;
}
.icon-card.active {
  outline: 1px solid #5a4fd6;
}
.icon-card.active i, .icon-card.active svg {
  color: #5a4fd6;
}
.shepherd-element .shepherd-button:not(:disabled).btn-primary {
  background-color: #5a4fd6;
  border-color: #5a4fd6;
}
.shepherd-element .shepherd-button:not(:disabled).btn-primary:hover {
  background-color: #4a40bf !important;
  border-color: #4a40bf !important;
}
.btn-check:focus + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .shepherd-element .shepherd-button:not(:disabled).btn-primary:focus, .shepherd-element .shepherd-button:not(:disabled).btn-primary.focus {
  background-color: #4a40bf;
  border-color: #4a40bf;
}
.btn-check:checked + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .btn-check:active + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .shepherd-element .shepherd-button:not(:disabled).btn-primary:active, .shepherd-element .shepherd-button:not(:disabled).btn-primary.active, .shepherd-element .shepherd-button:not(:disabled).btn-primary.show.dropdown-toggle, .show > .shepherd-element .shepherd-button:not(:disabled).btn-primary.dropdown-toggle {
  background-color: #4a40bf !important;
  border-color: #4a40bf !important;
}
.shepherd-element .shepherd-button:not(:disabled).btn-primary.disabled, .shepherd-element .shepherd-button:not(:disabled).btn-primary:disabled {
  background-color: #5a4fd6 !important;
  border-color: #5a4fd6 !important;
}
.shepherd-element .btn-group .shepherd-button:not(:disabled).btn-primary, .shepherd-element .input-group .shepherd-button:not(:disabled).btn-primary {
  border-right: var(--bs-border-width) solid #4a40bf;
  border-left: var(--bs-border-width) solid #4a40bf;
}
.shepherd-element .btn-group-vertical .shepherd-button:not(:disabled).btn-primary {
  border-top-color: #4a40bf;
  border-bottom-color: #4a40bf;
}
.bs-stepper .step.active .bs-stepper-circle {
  background-color: #5a4fd6;
}
.bs-stepper .step.active .bs-stepper-icon svg {
  fill: #5a4fd6 !important;
}
.bs-stepper .step.active .bs-stepper-icon i, .bs-stepper .step.active .bs-stepper-label {
  color: #5a4fd6 !important;
}
.bs-stepper .step.crossed .step-trigger .bs-stepper-icon svg {
  fill: #5a4fd6 !important;
}
.bs-stepper .step.crossed .step-trigger .bs-stepper-icon i {
  color: #5a4fd6 !important;
}
.bs-stepper.wizard-icons .step.crossed .bs-stepper-label {
  color: #5a4fd6 !important;
}
.bs-stepper.wizard-icons .step.crossed + .line i {
  color: #5a4fd6;
}
.app-chat .sidebar-body .chat-contact-list li.active {
  background: linear-gradient(72.47deg, #5a4fd6 22.16%, rgba(90, 79, 214, 0.7) 76.47%);
}
[dir=rtl] .app-chat .sidebar-body .chat-contact-list li.active {
  background: linear-gradient(72.47deg, rgba(90, 79, 214, 0.7) 22.16%, #5a4fd6 76.47%) !important;
}
.app-chat .app-chat-history .chat-history .chat-message.chat-message-right .chat-message-text {
  background-color: #5a4fd6 !important;
}
.navbar.landing-navbar .navbar-nav .show > .nav-link, .navbar.landing-navbar .navbar-nav .active > .nav-link, .navbar.landing-navbar .navbar-nav .nav-link.show, .navbar.landing-navbar .navbar-nav .nav-link.active, .navbar.landing-navbar .navbar-nav .nav-link:hover {
  color: #5a4fd6 !important;
}
.landing-features .features-icon-wrapper .features-icon-box .features-icon {
  border: 2px solid rgba(90, 79, 214, 0.2);
}
.landing-features .features-icon-wrapper .features-icon-box:hover .features-icon {
  background-color: rgba(90, 79, 214, 0.05);
}
.bg-navbar-theme {
  color: #000000;
}
.bg-navbar-theme .navbar-brand, .bg-navbar-theme .navbar-brand a {
  color: #000000;
}
.bg-navbar-theme .navbar-brand:hover, .bg-navbar-theme .navbar-brand:focus, .bg-navbar-theme .navbar-brand a:hover, .bg-navbar-theme .navbar-brand a:focus {
  color: #000000;
}
.bg-navbar-theme .navbar-search-wrapper .navbar-search-icon, .bg-navbar-theme .navbar-search-wrapper .search-input {
  color: #000000;
}
.bg-navbar-theme .search-input-wrapper .search-input, .bg-navbar-theme .search-input-wrapper .search-toggler {
  color: #000000;
}
.bg-navbar-theme .navbar-nav > .nav-link, .bg-navbar-theme .navbar-nav > .nav-item > .nav-link, .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link {
  color: #000000;
}
.bg-navbar-theme .navbar-nav > .nav-link:hover, .bg-navbar-theme .navbar-nav > .nav-link:focus, .bg-navbar-theme .navbar-nav > .nav-item > .nav-link:hover, .bg-navbar-theme .navbar-nav > .nav-item > .nav-link:focus, .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link:hover, .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #000000;
}
.bg-navbar-theme .navbar-nav .show > .nav-link, .bg-navbar-theme .navbar-nav .active > .nav-link, .bg-navbar-theme .navbar-nav .nav-link.show, .bg-navbar-theme .navbar-nav .nav-link.active {
  color: #000000;
}
.bg-navbar-theme .navbar-toggler {
  color: #000000;
}
.bg-navbar-theme .navbar-text {
  color: #000000;
}
.bg-navbar-theme .navbar-text a {
  color: #000000;
}
.bg-navbar-theme .navbar-text a:hover, .bg-navbar-theme .navbar-text a:focus {
  color: #000000;
}
.bg-menu-theme {
  color: #000000;
}
.bg-menu-theme .menu-link, .bg-menu-theme .menu-horizontal-prev, .bg-menu-theme .menu-horizontal-next {
  color: #000000;
}
.bg-menu-theme .menu-link:hover, .bg-menu-theme .menu-link:focus, .bg-menu-theme .menu-horizontal-prev:hover, .bg-menu-theme .menu-horizontal-prev:focus, .bg-menu-theme .menu-horizontal-next:hover, .bg-menu-theme .menu-horizontal-next:focus {
  color: #000000;
}
.bg-menu-theme .menu-link.active, .bg-menu-theme .menu-horizontal-prev.active, .bg-menu-theme .menu-horizontal-next.active {
  color: #000000;
}
.bg-menu-theme .menu-item.open:not(.menu-item-closing) > .menu-toggle, .bg-menu-theme .menu-item.active > .menu-link {
  color: #000000;
}
.bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, #3d9f9e 22.16%, #3d9f9e 76.47%);
}
[dir=rtl] .bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, rgba(90, 79, 214, 0.7) 22.16%, #5a4fd6 76.47%) !important;
}
.bg-menu-theme.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, #5a4fd6 22.16%, rgba(90, 79, 214, 0.7) 76.47%);
  box-shadow: 0px 2px 6px 0px rgba(90, 79, 214, 0.48);
}
[dir=rtl] .bg-menu-theme.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, rgba(90, 79, 214, 0.7) 22.16%, #5a4fd6 76.47%);
  box-shadow: 0px 2px 6px 0px rgba(90, 79, 214, 0.48);
}
.bg-menu-theme.menu-horizontal .menu-item.active > .menu-link:not(.menu-toggle) {
  color: #5a4fd6 !important;
}
.bg-menu-theme .menu-text {
  color: #000000;
}
.bg-menu-theme .menu-header {
  color: #000000;
}
.layout-footer-fixed .layout-horizontal .bg-footer-theme {
  color: #000000;
}
.layout-footer-fixed .layout-wrapper:not(.layout-horizontal) .bg-footer-theme .footer-container {
  color: #000000;
}
.bg-footer-theme .footer-link {
  color: #000000;
}
.bg-footer-theme .footer-link:hover, .bg-footer-theme .footer-link:focus {
  color: #000000;
}
.bg-footer-theme .footer-text {
  color: #000000;
}
.bg-footer-theme .show > .footer-link, .bg-footer-theme .active > .footer-link, .bg-footer-theme .footer-link.show, .bg-footer-theme .footer-link.active {
  color: #000000;
}
/* ---- datatables.bootstrap5.css ---- */
div.dataTables_wrapper div.dataTables_info {
  font-size: 15px;
}
@media screen and (max-width: 575.98px) {
div.dataTables_wrapper div.dataTables_paginate ul.pagination .page-link {
  font-size: 14px;
}
}
/* ---- buttons.bootstrap5.css ---- */
/* ---- select2.css ---- */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
  font-size: 15px;
}
/* ---- bootstrap-select.css ---- */
/* ---- typeahead.css ---- */
.light-style .twitter-typeahead .tt-menu {
  font-size: 17px;
}
.dark-style .twitter-typeahead .tt-menu {
  font-size: 17px;
}
/* ---- bootstrap-datepicker.css ---- */
.datepicker table tr td.dow, .datepicker table tr th.dow {
  font-size: 15px;
}
/* ---- เพิ่มเติม ---- */
.text-secondary:not(.keep-theme *) { color: #000000 !important; }
:is(.form-label, label, .table, .table th, .table td, .dataTable th, .dataTable td,
.card-title, .card-header, .menu-link, .dropdown-item, .nav-link:not(.active)):not(.keep-theme *) { color: #000000; }
/* ช่องเลือกเดือน: ฟอนต์ใหญ่ขึ้นแล้ว "พฤศจิกายน 2026" ถูกตัด → กำหนดความกว้างขั้นต่ำ
   และให้คอลัมน์ที่ครอบอยู่ขยายตาม (ไม่งั้นช่องจะล้นไปทับคอลัมน์ข้าง ๆ) */
input[type=month].form-control { min-width: 250px; }
.row > [class*="col-"]:has(> input[type=month]) { flex: 0 0 auto; width: auto; }
/* placeholder: เข้มขึ้นนิดหน่อย แต่ยังจางกว่าค่าที่กรอกจริง (เดิม #b7b5be) */
:is(.form-control, .form-select, input, textarea):not(.keep-theme *)::placeholder,
.select2-container--default .select2-selection__placeholder:not(.keep-theme *) { color: #8d8a96 !important; }
/* ช่องกรอก: ขอบเข้มขึ้นให้เห็นชัด (ยกเว้นใน .keep-theme) */
:is(.form-control, .form-select, .input-group-text,
.select2-container--default .select2-selection,
.bootstrap-select .dropdown-toggle,
.dataTables_wrapper .dataTables_filter input, .dataTables_wrapper .dataTables_length select):not(.keep-theme *) {
  border-color: #928e9b !important;
}
.input-group :is(.form-control, .form-select):not(:first-child):not(.keep-theme *) { border-left-color: #928e9b !important; }
:is(.form-control:disabled, .form-control[readonly], .form-select:disabled):not(.keep-theme *) { border-color: #a9a6b1 !important; }
:is(.form-control:focus, .form-select:focus,
.select2-container--default.select2-container--focus .select2-selection,
.select2-container--default.select2-container--open .select2-selection):not(.keep-theme *) { border-color: #3d9f9e !important; }
/* Tom Select: ขอบ/ตัวหนังสือ/placeholder ให้เหมือนช่องกรอกปกติ */
.ts-wrapper:not(.keep-theme *) .ts-control { border-color: #928e9b !important; color: #000000; }
.ts-wrapper:not(.keep-theme *) .ts-control .item { color: #000000; }
.ts-wrapper:not(.keep-theme *).focus .ts-control { border-color: #3d9f9e !important; }
.ts-wrapper:not(.keep-theme *) .ts-control input::placeholder { color: #8d8a96 !important; }
.ts-wrapper.disabled:not(.keep-theme *) .ts-control { border-color: #a9a6b1 !important; }
/* ---- คืนสีเดิมใน .keep-theme ---- */
.keep-theme { color: #6f6b7d; }
.keep-theme, .keep-theme {
  --bs-purple: #7367f0;
  --bs-red: #ea5455;
  --bs-yellow: #ff9f43;
  --bs-green: #28c76f;
  --bs-cyan: #00cfe8;
  --bs-primary: #7367f0;
  --bs-secondary: #a8aaae;
  --bs-success: #28c76f;
  --bs-info: #00cfe8;
  --bs-warning: #ff9f43;
  --bs-danger: #ea5455;
  --bs-primary-rgb: 115, 103, 240;
  --bs-success-rgb: 40, 199, 111;
  --bs-info-rgb: 0, 207, 232;
  --bs-warning-rgb: 255, 159, 67;
  --bs-danger-rgb: 234, 84, 85;
  --bs-body-color: #6f6b7d;
  --bs-body-color-rgb: 111, 107, 125;
  --bs-emphasis-color: #4b465c;
  --bs-emphasis-color-rgb: 75, 70, 92;
  --bs-secondary-color: rgba(111, 107, 125, 0.75);
  --bs-secondary-color-rgb: 111, 107, 125;
  --bs-tertiary-color: rgba(111, 107, 125, 0.5);
  --bs-tertiary-color-rgb: 111, 107, 125;
  --bs-heading-color: #5d596c;
  --bs-link-color: #7367f0;
  --bs-link-color-rgb: 115, 103, 240;
  --bs-link-hover-color: #685dd8;
  --bs-border-color: #dbdade;
  --bs-form-valid-color: #28c76f;
  --bs-form-valid-border-color: #28c76f;
  --bs-form-invalid-color: #ea5455;
  --bs-form-invalid-border-color: #ea5455;
}
.keep-theme caption {
  color: #a5a3ae;
}
.keep-theme .blockquote-footer {
  color: rgba(75, 70, 92, 0.6);
}
.keep-theme .figure-caption {
  color: #a5a3ae;
}
.keep-theme .table {
  --bs-table-active-bg: rgba(115, 103, 240, 0.08);
}
.keep-theme .table-primary {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-secondary {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-success {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-info {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-warning {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-danger {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .table-light {
  --bs-table-color: #4b465c;
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
}
.keep-theme .form-label {
  color: #5d596c;
}
.keep-theme .col-form-label {
  color: #5d596c;
}
.keep-theme .form-text {
  color: #a5a3ae;
}
.keep-theme .form-control {
  color: #6f6b7d;
  border: var(--bs-border-width) solid #dbdade;
}
.keep-theme .form-control:focus {
  color: #6f6b7d;
  border-color: #7367f0;
}
.keep-theme .form-control::file-selector-button {
  color: #6f6b7d;
}
.keep-theme .form-select {
  color: #6f6b7d;
  border: var(--bs-border-width) solid #dbdade;
}
.keep-theme .form-select:focus {
  border-color: #7367f0;
}
.keep-theme .form-check-input {
  border: 2px solid #dbdade;
}
.keep-theme .form-check-input:focus {
  border-color: #7367f0;
}
.keep-theme .form-check-input:checked {
  background-color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .form-check-input[type=checkbox]:indeterminate {
  background-color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .input-group-text {
  color: #6f6b7d;
  border: var(--bs-border-width) solid #dbdade;
}
.keep-theme .dropdown-menu {
  --bs-dropdown-border-color: #dbdade;
  --bs-dropdown-link-color: #5d596c;
  --bs-dropdown-link-hover-color: #7367f0;
  --bs-dropdown-link-hover-bg: rgba(115, 103, 240, 0.08);
  --bs-dropdown-link-active-bg: #7367f0;
  --bs-dropdown-header-color: #a5a3ae;
}
.keep-theme .dropdown-menu-dark {
  --bs-dropdown-border-color: #dbdade;
  --bs-dropdown-link-active-bg: #7367f0;
}
.keep-theme .nav {
  --bs-nav-link-color: #5d596c;
}
.keep-theme .nav-tabs {
  --bs-nav-tabs-link-active-color: #7367f0;
}
.keep-theme .nav-pills {
  --bs-nav-pills-link-active-bg: #7367f0;
}
.keep-theme .navbar {
  --bs-navbar-color: rgba(75, 70, 92, 0.5);
  --bs-navbar-hover-color: #6f6b7d;
  --bs-navbar-active-color: #6f6b7d;
  --bs-navbar-brand-color: #6f6b7d;
  --bs-navbar-brand-hover-color: #6f6b7d;
}
.keep-theme .card {
  --bs-card-title-color: #5d596c;
  --bs-card-border-color: #dbdade;
}
.keep-theme .accordion {
  --bs-accordion-btn-color: #5d596c;
  --bs-accordion-btn-focus-border-color: #7367f0;
  --bs-accordion-active-color: #5d596c;
}
.keep-theme .breadcrumb {
  --bs-breadcrumb-divider-color: #4b465c;
  --bs-breadcrumb-item-active-color: #4b465c;
}
.keep-theme .pagination {
  --bs-pagination-color: #5d596c;
  --bs-pagination-hover-color: #5d596c;
  --bs-pagination-active-bg: #7367f0;
  --bs-pagination-active-border-color: #7367f0;
}
.keep-theme .progress, .keep-theme .progress-stacked {
  --bs-progress-bar-bg: #7367f0;
}
.keep-theme .list-group {
  --bs-list-group-color: #6f6b7d;
  --bs-list-group-border-color: #dbdade;
  --bs-list-group-action-hover-color: #7367f0;
  --bs-list-group-action-active-color: #7367f0;
  --bs-list-group-active-bg: #7367f0;
  --bs-list-group-active-border-color: #7367f0;
}
.keep-theme .btn-close {
  --bs-btn-close-color: #4b465c;
}
.keep-theme .toast {
  --bs-toast-color: #6f6b7d;
  --bs-toast-header-color: #5d596c;
}
.keep-theme .popover {
  --bs-popover-header-color: #5d596c;
  --bs-popover-body-color: #6f6b7d;
}
.keep-theme .text-bg-light {
  color: #4b465c !important;
}
.keep-theme .row-bordered > .col::before, .keep-theme .row-bordered > [class^=col-]::before, .keep-theme .row-bordered > [class*=" col-"]::before, .keep-theme .row-bordered > [class^="col "]::before, .keep-theme .row-bordered > [class*=" col "]::before, .keep-theme .row-bordered > [class$=" col"]::before, .keep-theme .row-bordered > [class=col]::before {
  border-top: 1px solid #dbdade;
}
.keep-theme .row-bordered > .col::after, .keep-theme .row-bordered > [class^=col-]::after, .keep-theme .row-bordered > [class*=" col-"]::after, .keep-theme .row-bordered > [class^="col "]::after, .keep-theme .row-bordered > [class*=" col "]::after, .keep-theme .row-bordered > [class$=" col"]::after, .keep-theme .row-bordered > [class=col]::after {
  border-left: 1px solid #dbdade;
}
.keep-theme .bg-label-secondary {
  color: #a8aaae !important;
}
.keep-theme .bg-label-success {
  background-color: #dff7e9 !important;
  color: #28c76f !important;
}
.keep-theme .bg-label-info {
  color: #00cfe8 !important;
}
.keep-theme .bg-label-warning {
  background-color: #fff1e3 !important;
  color: #ff9f43 !important;
}
.keep-theme .bg-label-danger {
  background-color: #fce5e6 !important;
  color: #ea5455 !important;
}
.keep-theme .bg-label-gray {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .bg-label-hover-secondary {
  color: #a8aaae !important;
}
.keep-theme .bg-label-hover-secondary:hover {
  background-color: #a8aaae !important;
}
.keep-theme .bg-label-hover-success {
  background-color: #dff7e9 !important;
  color: #28c76f !important;
}
.keep-theme .bg-label-hover-success:hover {
  background-color: #28c76f !important;
}
.keep-theme .bg-label-hover-info {
  color: #00cfe8 !important;
}
.keep-theme .bg-label-hover-info:hover {
  background-color: #00cfe8 !important;
}
.keep-theme .bg-label-hover-warning {
  background-color: #fff1e3 !important;
  color: #ff9f43 !important;
}
.keep-theme .bg-label-hover-warning:hover {
  background-color: #ff9f43 !important;
}
.keep-theme .bg-label-hover-danger {
  background-color: #fce5e6 !important;
  color: #ea5455 !important;
}
.keep-theme .bg-label-hover-danger:hover {
  background-color: #ea5455 !important;
}
.keep-theme .bg-label-hover-gray {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .bg-gradient-secondary {
  background-image: linear-gradient(45deg, #a8aaae, #d4d5d7) !important;
}
.keep-theme .bg-gradient-success {
  background-image: linear-gradient(45deg, #28c76f, #94e3b7) !important;
}
.keep-theme .bg-gradient-info {
  background-image: linear-gradient(45deg, #00cfe8, #80e7f4) !important;
}
.keep-theme .bg-gradient-warning {
  background-image: linear-gradient(45deg, #ff9f43, #ffcfa1) !important;
}
.keep-theme .bg-gradient-danger {
  background-image: linear-gradient(45deg, #ea5455, #f5aaaa) !important;
}
.keep-theme .table-secondary {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-secondary .btn-icon {
  color: #4b465c;
}
.keep-theme .table-success {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-success .btn-icon {
  color: #4b465c;
}
.keep-theme .table-info {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-info .btn-icon {
  color: #4b465c;
}
.keep-theme .table-warning {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-warning .btn-icon {
  color: #4b465c;
}
.keep-theme .table-danger {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-danger .btn-icon {
  color: #4b465c;
}
.keep-theme .table-light {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-light .btn-icon {
  color: #4b465c;
}
.keep-theme .btn-secondary {
  background-color: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .btn-secondary.disabled, .keep-theme .btn-secondary:disabled {
  background-color: #a8aaae !important;
  border-color: #a8aaae !important;
}
.keep-theme .btn-label-secondary {
  color: #a8aaae;
}
.keep-theme .btn-label-secondary:hover {
  color: #a8aaae !important;
}
.keep-theme .btn-label-secondary:focus, .keep-theme .btn-label-secondary.focus {
  color: #a8aaae;
}
.keep-theme .btn-label-secondary:active, .keep-theme .btn-label-secondary.active, .keep-theme .btn-label-secondary.show.dropdown-toggle, .keep-theme .show > .btn-label-secondary.dropdown-toggle {
  color: #a8aaae !important;
}
.keep-theme .btn-outline-secondary {
  color: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .btn-outline-secondary:hover {
  color: #a8aaae !important;
  border-color: #a8aaae !important;
}
.keep-theme .btn-check:focus + .btn-outline-secondary, .keep-theme .btn-outline-secondary:focus {
  color: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .btn-check:checked + .btn-outline-secondary, .keep-theme .btn-check:active + .btn-outline-secondary, .keep-theme .btn-outline-secondary:active, .keep-theme .btn-outline-secondary.active, .keep-theme .btn-outline-secondary.dropdown-toggle.show {
  color: #a8aaae !important;
  border-color: #a8aaae !important;
}
.keep-theme .btn-outline-secondary .badge {
  background: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .btn-outline-secondary:hover .badge, .keep-theme .btn-outline-secondary:focus:hover .badge, .keep-theme .btn-outline-secondary:active .badge, .keep-theme .btn-outline-secondary.active .badge, .keep-theme .show > .btn-outline-secondary.dropdown-toggle .badge {
  background: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .btn-success {
  background-color: #28c76f;
  border-color: #28c76f;
}
.keep-theme .btn-success.disabled, .keep-theme .btn-success:disabled {
  background-color: #28c76f !important;
  border-color: #28c76f !important;
}
.keep-theme .btn-label-success {
  color: #28c76f;
}
.keep-theme .btn-label-success.waves-effect .waves-ripple {
  background: radial-gradient(rgba(40, 199, 111, 0.2) 0, rgba(40, 199, 111, 0.3) 40%, rgba(40, 199, 111, 0.4) 50%, rgba(40, 199, 111, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-label-success:hover {
  color: #28c76f !important;
}
.keep-theme .btn-label-success:focus, .keep-theme .btn-label-success.focus {
  color: #28c76f;
}
.keep-theme .btn-label-success:active, .keep-theme .btn-label-success.active, .keep-theme .btn-label-success.show.dropdown-toggle, .keep-theme .show > .btn-label-success.dropdown-toggle {
  color: #28c76f !important;
}
.keep-theme .btn-label-success.disabled, .keep-theme .btn-label-success:disabled {
  color: #28c76f !important;
  background: #dff7e9 !important;
}
.keep-theme .btn-outline-success {
  color: #28c76f;
  border-color: #28c76f;
}
.keep-theme .btn-outline-success.waves-effect .waves-ripple {
  background: radial-gradient(rgba(40, 199, 111, 0.2) 0, rgba(40, 199, 111, 0.3) 40%, rgba(40, 199, 111, 0.4) 50%, rgba(40, 199, 111, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-outline-success:hover {
  color: #28c76f !important;
  border-color: #28c76f !important;
}
.keep-theme .btn-check:focus + .btn-outline-success, .keep-theme .btn-outline-success:focus {
  color: #28c76f;
  border-color: #28c76f;
}
.keep-theme .btn-check:checked + .btn-outline-success, .keep-theme .btn-check:active + .btn-outline-success, .keep-theme .btn-outline-success:active, .keep-theme .btn-outline-success.active, .keep-theme .btn-outline-success.dropdown-toggle.show {
  color: #28c76f !important;
  border-color: #28c76f !important;
}
.keep-theme .btn-outline-success.disabled, .keep-theme .btn-outline-success:disabled {
  color: #28c76f !important;
}
.keep-theme .btn-outline-success .badge {
  background: #28c76f;
  border-color: #28c76f;
}
.keep-theme .btn-outline-success:hover .badge, .keep-theme .btn-outline-success:focus:hover .badge, .keep-theme .btn-outline-success:active .badge, .keep-theme .btn-outline-success.active .badge, .keep-theme .show > .btn-outline-success.dropdown-toggle .badge {
  background: #28c76f;
  border-color: #28c76f;
}
.keep-theme .btn-info {
  background-color: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .btn-info.disabled, .keep-theme .btn-info:disabled {
  background-color: #00cfe8 !important;
  border-color: #00cfe8 !important;
}
.keep-theme .btn-label-info {
  color: #00cfe8;
  background: #d6f7fb;
}
.keep-theme .btn-label-info.waves-effect .waves-ripple {
  background: radial-gradient(rgba(0, 207, 232, 0.2) 0, rgba(0, 207, 232, 0.3) 40%, rgba(0, 207, 232, 0.4) 50%, rgba(0, 207, 232, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-label-info:hover {
  color: #00cfe8 !important;
}
.keep-theme .btn-label-info:focus, .keep-theme .btn-label-info.focus {
  color: #00cfe8;
}
.keep-theme .btn-label-info:active, .keep-theme .btn-label-info.active, .keep-theme .btn-label-info.show.dropdown-toggle, .keep-theme .show > .btn-label-info.dropdown-toggle {
  color: #00cfe8 !important;
}
.keep-theme .btn-label-info.disabled, .keep-theme .btn-label-info:disabled {
  color: #00cfe8 !important;
}
.keep-theme .btn-outline-info {
  color: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .btn-outline-info.waves-effect .waves-ripple {
  background: radial-gradient(rgba(0, 207, 232, 0.2) 0, rgba(0, 207, 232, 0.3) 40%, rgba(0, 207, 232, 0.4) 50%, rgba(0, 207, 232, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-outline-info:hover {
  color: #00cfe8 !important;
  border-color: #00cfe8 !important;
}
.keep-theme .btn-check:focus + .btn-outline-info, .keep-theme .btn-outline-info:focus {
  color: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .btn-check:checked + .btn-outline-info, .keep-theme .btn-check:active + .btn-outline-info, .keep-theme .btn-outline-info:active, .keep-theme .btn-outline-info.active, .keep-theme .btn-outline-info.dropdown-toggle.show {
  color: #00cfe8 !important;
  background-color: #d6f7fb !important;
  border-color: #00cfe8 !important;
}
.keep-theme .btn-outline-info.disabled, .keep-theme .btn-outline-info:disabled {
  color: #00cfe8 !important;
}
.keep-theme .btn-outline-info .badge {
  background: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .btn-outline-info:hover .badge, .keep-theme .btn-outline-info:focus:hover .badge, .keep-theme .btn-outline-info:active .badge, .keep-theme .btn-outline-info.active .badge, .keep-theme .show > .btn-outline-info.dropdown-toggle .badge {
  background: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .btn-warning {
  background-color: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .btn-warning.disabled, .keep-theme .btn-warning:disabled {
  background-color: #ff9f43 !important;
  border-color: #ff9f43 !important;
}
.keep-theme .btn-label-warning {
  color: #ff9f43;
}
.keep-theme .btn-label-warning.waves-effect .waves-ripple {
  background: radial-gradient(rgba(255, 159, 67, 0.2) 0, rgba(255, 159, 67, 0.3) 40%, rgba(255, 159, 67, 0.4) 50%, rgba(255, 159, 67, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-label-warning:hover {
  color: #ff9f43 !important;
}
.keep-theme .btn-label-warning:focus, .keep-theme .btn-label-warning.focus {
  color: #ff9f43;
}
.keep-theme .btn-label-warning:active, .keep-theme .btn-label-warning.active, .keep-theme .btn-label-warning.show.dropdown-toggle, .keep-theme .show > .btn-label-warning.dropdown-toggle {
  color: #ff9f43 !important;
}
.keep-theme .btn-label-warning.disabled, .keep-theme .btn-label-warning:disabled {
  color: #ff9f43 !important;
  background: #fff1e3 !important;
}
.keep-theme .btn-outline-warning {
  color: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .btn-outline-warning.waves-effect .waves-ripple {
  background: radial-gradient(rgba(255, 159, 67, 0.2) 0, rgba(255, 159, 67, 0.3) 40%, rgba(255, 159, 67, 0.4) 50%, rgba(255, 159, 67, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-outline-warning:hover {
  color: #ff9f43 !important;
  border-color: #ff9f43 !important;
}
.keep-theme .btn-check:focus + .btn-outline-warning, .keep-theme .btn-outline-warning:focus {
  color: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .btn-check:checked + .btn-outline-warning, .keep-theme .btn-check:active + .btn-outline-warning, .keep-theme .btn-outline-warning:active, .keep-theme .btn-outline-warning.active, .keep-theme .btn-outline-warning.dropdown-toggle.show {
  color: #ff9f43 !important;
  border-color: #ff9f43 !important;
}
.keep-theme .btn-outline-warning.disabled, .keep-theme .btn-outline-warning:disabled {
  color: #ff9f43 !important;
}
.keep-theme .btn-outline-warning .badge {
  background: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .btn-outline-warning:hover .badge, .keep-theme .btn-outline-warning:focus:hover .badge, .keep-theme .btn-outline-warning:active .badge, .keep-theme .btn-outline-warning.active .badge, .keep-theme .show > .btn-outline-warning.dropdown-toggle .badge {
  background: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .btn-danger {
  background-color: #ea5455;
  border-color: #ea5455;
}
.keep-theme .btn-danger.disabled, .keep-theme .btn-danger:disabled {
  background-color: #ea5455 !important;
  border-color: #ea5455 !important;
}
.keep-theme .btn-label-danger {
  color: #ea5455;
}
.keep-theme .btn-label-danger.waves-effect .waves-ripple {
  background: radial-gradient(rgba(234, 84, 85, 0.2) 0, rgba(234, 84, 85, 0.3) 40%, rgba(234, 84, 85, 0.4) 50%, rgba(234, 84, 85, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-label-danger:hover {
  color: #ea5455 !important;
}
.keep-theme .btn-label-danger:focus, .keep-theme .btn-label-danger.focus {
  color: #ea5455;
}
.keep-theme .btn-label-danger:active, .keep-theme .btn-label-danger.active, .keep-theme .btn-label-danger.show.dropdown-toggle, .keep-theme .show > .btn-label-danger.dropdown-toggle {
  color: #ea5455 !important;
}
.keep-theme .btn-label-danger.disabled, .keep-theme .btn-label-danger:disabled {
  color: #ea5455 !important;
  background: #fce5e6 !important;
}
.keep-theme .btn-outline-danger {
  color: #ea5455;
  border-color: #ea5455;
}
.keep-theme .btn-outline-danger.waves-effect .waves-ripple {
  background: radial-gradient(rgba(234, 84, 85, 0.2) 0, rgba(234, 84, 85, 0.3) 40%, rgba(234, 84, 85, 0.4) 50%, rgba(234, 84, 85, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-outline-danger:hover {
  color: #ea5455 !important;
  border-color: #ea5455 !important;
}
.keep-theme .btn-check:focus + .btn-outline-danger, .keep-theme .btn-outline-danger:focus {
  color: #ea5455;
  border-color: #ea5455;
}
.keep-theme .btn-check:checked + .btn-outline-danger, .keep-theme .btn-check:active + .btn-outline-danger, .keep-theme .btn-outline-danger:active, .keep-theme .btn-outline-danger.active, .keep-theme .btn-outline-danger.dropdown-toggle.show {
  color: #ea5455 !important;
  border-color: #ea5455 !important;
}
.keep-theme .btn-outline-danger.disabled, .keep-theme .btn-outline-danger:disabled {
  color: #ea5455 !important;
}
.keep-theme .btn-outline-danger .badge {
  background: #ea5455;
  border-color: #ea5455;
}
.keep-theme .btn-outline-danger:hover .badge, .keep-theme .btn-outline-danger:focus:hover .badge, .keep-theme .btn-outline-danger:active .badge, .keep-theme .btn-outline-danger.active .badge, .keep-theme .show > .btn-outline-danger.dropdown-toggle .badge {
  background: #ea5455;
  border-color: #ea5455;
}
.keep-theme .btn-light {
  color: #4b465c;
}
.keep-theme .btn-light:hover {
  color: #4b465c !important;
}
.keep-theme .btn-check:focus + .btn-light, .keep-theme .btn-light:focus, .keep-theme .btn-light.focus {
  color: #4b465c;
}
.keep-theme .btn-check:checked + .btn-light, .keep-theme .btn-check:active + .btn-light, .keep-theme .btn-light:active, .keep-theme .btn-light.active, .keep-theme .btn-light.show.dropdown-toggle, .keep-theme .show > .btn-light.dropdown-toggle {
  color: #4b465c !important;
}
.keep-theme .btn-outline-light .badge {
  color: #4b465c;
}
.keep-theme .btn-label-gray {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .btn-label-gray:hover {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .btn-label-gray:focus, .keep-theme .btn-label-gray.focus {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .btn-label-gray:active, .keep-theme .btn-label-gray.active, .keep-theme .btn-label-gray.show.dropdown-toggle, .keep-theme .show > .btn-label-gray.dropdown-toggle {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .btn-outline-gray {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .btn-outline-gray:hover {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .btn-check:focus + .btn-outline-gray, .keep-theme .btn-outline-gray:focus {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .btn-check:checked + .btn-outline-gray, .keep-theme .btn-check:active + .btn-outline-gray, .keep-theme .btn-outline-gray:active, .keep-theme .btn-outline-gray.active, .keep-theme .btn-outline-gray.dropdown-toggle.show {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .bg-success.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(40, 199, 111, 0.3);
}
.keep-theme .bg-info.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(0, 207, 232, 0.3);
}
.keep-theme .bg-warning.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(255, 159, 67, 0.3);
}
.keep-theme .bg-danger.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(234, 84, 85, 0.3);
}
.keep-theme .nav-tabs {
  border-bottom: var(--bs-border-width) solid #dbdade;
}
.keep-theme .nav-tabs .nav-link:not(.active):hover, .keep-theme .nav-tabs .nav-link:not(.active):focus, .keep-theme .nav-pills .nav-link:not(.active):hover, .keep-theme .nav-pills .nav-link:not(.active):focus {
  color: #7367f0;
}
.keep-theme .nav-tabs.widget-nav-tabs .nav-link {
  border: 1px dashed #dbdade;
}
.keep-theme .nav-tabs.widget-nav-tabs .nav-link.active {
  border-color: #7367f0;
}
.keep-theme .nav-tabs.widget-nav-tabs .nav-link.active .badge {
  background-color: rgba(115, 103, 240, 0.08) !important;
  color: #7367f0 !important;
}
html:not([dir=rtl]) .keep-theme .nav-align-right .nav-tabs {
  border-left: var(--bs-border-width) solid #dbdade;
}
.keep-theme .nav-align-bottom .nav-tabs {
  border-top: var(--bs-border-width) solid #dbdade;
}
html:not([dir=rtl]) .keep-theme .nav-align-left .nav-tabs {
  border-right: var(--bs-border-width) solid #dbdade;
}
[dir=rtl] .keep-theme .nav-align-left .nav-tabs {
  border-left: var(--bs-border-width) solid #dbdade;
}
[dir=rtl] .keep-theme .nav-align-right .nav-tabs {
  border-right: var(--bs-border-width) solid #dbdade;
}
.keep-theme .pagination-secondary .page-item.active .page-link, .keep-theme .pagination-secondary.pagination li.active > a:not(.page-link) {
  border-color: #a8aaae;
  background-color: #a8aaae;
}
.keep-theme .pagination-secondary .page-item > .page-link.active {
  border-color: #a8aaae;
  background-color: #a8aaae;
}
.keep-theme .pagination-secondary .page-item.first .page-link.active, .keep-theme .pagination-secondary .page-item.last .page-link.active, .keep-theme .pagination-secondary .page-item.next .page-link.active, .keep-theme .pagination-secondary .page-item.prev .page-link.active, .keep-theme .pagination-secondary .page-item.previous .page-link.active {
  border-color: #a8aaae;
  background-color: #a8aaae;
}
.keep-theme .pagination-success .page-item.active .page-link, .keep-theme .pagination-success.pagination li.active > a:not(.page-link) {
  border-color: #28c76f;
  background-color: #28c76f;
}
.keep-theme .pagination-success .page-item > .page-link.active {
  border-color: #28c76f;
  background-color: #28c76f;
}
.keep-theme .pagination-success .page-item.first .page-link.active, .keep-theme .pagination-success .page-item.last .page-link.active, .keep-theme .pagination-success .page-item.next .page-link.active, .keep-theme .pagination-success .page-item.prev .page-link.active, .keep-theme .pagination-success .page-item.previous .page-link.active {
  border-color: #28c76f;
  background-color: #28c76f;
}
.keep-theme .pagination-info .page-item.active .page-link, .keep-theme .pagination-info.pagination li.active > a:not(.page-link) {
  border-color: #00cfe8;
  background-color: #00cfe8;
}
.keep-theme .pagination-info .page-item > .page-link.active {
  border-color: #00cfe8;
  background-color: #00cfe8;
}
.keep-theme .pagination-info .page-item.first .page-link.active, .keep-theme .pagination-info .page-item.last .page-link.active, .keep-theme .pagination-info .page-item.next .page-link.active, .keep-theme .pagination-info .page-item.prev .page-link.active, .keep-theme .pagination-info .page-item.previous .page-link.active {
  border-color: #00cfe8;
  background-color: #00cfe8;
}
.keep-theme .pagination-warning .page-item.active .page-link, .keep-theme .pagination-warning.pagination li.active > a:not(.page-link) {
  border-color: #ff9f43;
  background-color: #ff9f43;
}
.keep-theme .pagination-warning .page-item > .page-link.active {
  border-color: #ff9f43;
  background-color: #ff9f43;
}
.keep-theme .pagination-warning .page-item.first .page-link.active, .keep-theme .pagination-warning .page-item.last .page-link.active, .keep-theme .pagination-warning .page-item.next .page-link.active, .keep-theme .pagination-warning .page-item.prev .page-link.active, .keep-theme .pagination-warning .page-item.previous .page-link.active {
  border-color: #ff9f43;
  background-color: #ff9f43;
}
.keep-theme .pagination-danger .page-item.active .page-link, .keep-theme .pagination-danger.pagination li.active > a:not(.page-link) {
  border-color: #ea5455;
  background-color: #ea5455;
}
.keep-theme .pagination-danger .page-item > .page-link.active {
  border-color: #ea5455;
  background-color: #ea5455;
}
.keep-theme .pagination-danger .page-item.first .page-link.active, .keep-theme .pagination-danger .page-item.last .page-link.active, .keep-theme .pagination-danger .page-item.next .page-link.active, .keep-theme .pagination-danger .page-item.prev .page-link.active, .keep-theme .pagination-danger .page-item.previous .page-link.active {
  border-color: #ea5455;
  background-color: #ea5455;
}
.keep-theme .page-link:focus, .keep-theme .page-link > a:focus {
  color: #5d596c;
}
.keep-theme .alert-secondary {
  color: #a8aaae;
}
.keep-theme .alert-secondary .alert-link {
  color: #a8aaae;
}
.keep-theme .alert-secondary hr {
  background-color: #a8aaae !important;
}
.keep-theme .alert-success {
  color: #28c76f;
}
.keep-theme .alert-success .alert-link {
  color: #28c76f;
}
.keep-theme .alert-success hr {
  background-color: #28c76f !important;
}
.keep-theme .alert-info {
  background-color: #d6f7fb;
  border-color: #d6f7fb;
  color: #00cfe8;
}
.keep-theme .alert-info .alert-link {
  color: #00cfe8;
}
.keep-theme .alert-info hr {
  background-color: #00cfe8 !important;
}
.keep-theme .alert-warning {
  color: #ff9f43;
}
.keep-theme .alert-warning .alert-link {
  color: #ff9f43;
}
.keep-theme .alert-warning hr {
  background-color: #ff9f43 !important;
}
.keep-theme .alert-danger {
  color: #ea5455;
}
.keep-theme .alert-danger .alert-link {
  color: #ea5455;
}
.keep-theme .alert-danger hr {
  background-color: #ea5455 !important;
}
.keep-theme .alert-gray {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .alert-gray .alert-link {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .tooltip-secondary .tooltip-inner, .keep-theme .tooltip-secondary > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window .tooltip-inner {
  background: #a8aaae;
}
.keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #a8aaae;
}
.keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #a8aaae;
}
[dir=rtl] .keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #a8aaae;
}
.keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #a8aaae;
}
.keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #a8aaae;
}
[dir=rtl] .keep-theme .tooltip-secondary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-secondary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-secondary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #a8aaae;
}
.keep-theme .tooltip-success .tooltip-inner, .keep-theme .tooltip-success > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-success + ngb-tooltip-window .tooltip-inner {
  background: #28c76f;
}
.keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #28c76f;
}
.keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #28c76f;
}
[dir=rtl] .keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #28c76f;
}
.keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #28c76f;
}
.keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #28c76f;
}
[dir=rtl] .keep-theme .tooltip-success.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-success > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-success + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #28c76f;
}
.keep-theme .tooltip-info .tooltip-inner, .keep-theme .tooltip-info > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-info + ngb-tooltip-window .tooltip-inner {
  background: #00cfe8;
}
.keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #00cfe8;
}
.keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #00cfe8;
}
[dir=rtl] .keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #00cfe8;
}
.keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #00cfe8;
}
.keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #00cfe8;
}
[dir=rtl] .keep-theme .tooltip-info.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-info > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-info + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #00cfe8;
}
.keep-theme .tooltip-warning .tooltip-inner, .keep-theme .tooltip-warning > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-warning + ngb-tooltip-window .tooltip-inner {
  background: #ff9f43;
}
.keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #ff9f43;
}
.keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #ff9f43;
}
[dir=rtl] .keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #ff9f43;
}
.keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #ff9f43;
}
.keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #ff9f43;
}
[dir=rtl] .keep-theme .tooltip-warning.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-warning > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-warning + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #ff9f43;
}
.keep-theme .tooltip-danger .tooltip-inner, .keep-theme .tooltip-danger > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-danger + ngb-tooltip-window .tooltip-inner {
  background: #ea5455;
}
.keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #ea5455;
}
.keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #ea5455;
}
[dir=rtl] .keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #ea5455;
}
.keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #ea5455;
}
.keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #ea5455;
}
[dir=rtl] .keep-theme .tooltip-danger.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-danger > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-danger + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #ea5455;
}
.keep-theme .tooltip-gray .tooltip-inner, .keep-theme .tooltip-gray > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-gray + ngb-tooltip-window .tooltip-inner {
  color: #4b465c;
}
.keep-theme .popover-secondary, .keep-theme .popover-secondary > .popover, .keep-theme .ngb-popover-secondary + ngb-popover-window {
  background: #a8aaae;
}
.keep-theme .popover-secondary .popover-header, .keep-theme .popover-secondary > .popover .popover-header, .keep-theme .ngb-popover-secondary + ngb-popover-window .popover-header {
  border-color: #a8aaae;
}
.keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #a8aaae !important;
}
.keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #a8aaae !important;
}
[dir=rtl] .keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #a8aaae !important;
}
.keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #a8aaae !important;
}
.keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #a8aaae !important;
}
[dir=rtl] .keep-theme .popover-secondary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-secondary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-secondary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #a8aaae !important;
}
.keep-theme .popover-success, .keep-theme .popover-success > .popover, .keep-theme .ngb-popover-success + ngb-popover-window {
  background: #28c76f;
}
.keep-theme .popover-success .popover-header, .keep-theme .popover-success > .popover .popover-header, .keep-theme .ngb-popover-success + ngb-popover-window .popover-header {
  border-color: #28c76f;
}
.keep-theme .popover-success.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #28c76f !important;
}
.keep-theme .popover-success.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #28c76f !important;
}
[dir=rtl] .keep-theme .popover-success.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #28c76f !important;
}
.keep-theme .popover-success.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #28c76f !important;
}
.keep-theme .popover-success.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #28c76f !important;
}
[dir=rtl] .keep-theme .popover-success.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-success > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-success + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #28c76f !important;
}
.keep-theme .popover-info, .keep-theme .popover-info > .popover, .keep-theme .ngb-popover-info + ngb-popover-window {
  background: #00cfe8;
}
.keep-theme .popover-info .popover-header, .keep-theme .popover-info > .popover .popover-header, .keep-theme .ngb-popover-info + ngb-popover-window .popover-header {
  border-color: #00cfe8;
}
.keep-theme .popover-info.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #00cfe8 !important;
}
.keep-theme .popover-info.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #00cfe8 !important;
}
[dir=rtl] .keep-theme .popover-info.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #00cfe8 !important;
}
.keep-theme .popover-info.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #00cfe8 !important;
}
.keep-theme .popover-info.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #00cfe8 !important;
}
[dir=rtl] .keep-theme .popover-info.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-info > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-info + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #00cfe8 !important;
}
.keep-theme .popover-warning, .keep-theme .popover-warning > .popover, .keep-theme .ngb-popover-warning + ngb-popover-window {
  background: #ff9f43;
}
.keep-theme .popover-warning .popover-header, .keep-theme .popover-warning > .popover .popover-header, .keep-theme .ngb-popover-warning + ngb-popover-window .popover-header {
  border-color: #ff9f43;
}
.keep-theme .popover-warning.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #ff9f43 !important;
}
.keep-theme .popover-warning.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #ff9f43 !important;
}
[dir=rtl] .keep-theme .popover-warning.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #ff9f43 !important;
}
.keep-theme .popover-warning.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #ff9f43 !important;
}
.keep-theme .popover-warning.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #ff9f43 !important;
}
[dir=rtl] .keep-theme .popover-warning.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-warning > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-warning + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #ff9f43 !important;
}
.keep-theme .popover-danger, .keep-theme .popover-danger > .popover, .keep-theme .ngb-popover-danger + ngb-popover-window {
  background: #ea5455;
}
.keep-theme .popover-danger .popover-header, .keep-theme .popover-danger > .popover .popover-header, .keep-theme .ngb-popover-danger + ngb-popover-window .popover-header {
  border-color: #ea5455;
}
.keep-theme .popover-danger.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #ea5455 !important;
}
.keep-theme .popover-danger.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #ea5455 !important;
}
[dir=rtl] .keep-theme .popover-danger.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #ea5455 !important;
}
.keep-theme .popover-danger.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #ea5455 !important;
}
.keep-theme .popover-danger.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #ea5455 !important;
}
[dir=rtl] .keep-theme .popover-danger.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-danger > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-danger + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #ea5455 !important;
}
.keep-theme .popover-gray .popover-header, .keep-theme .popover-gray > .popover .popover-header, .keep-theme .ngb-popover-gray + ngb-popover-window .popover-header {
  color: #4b465c;
}
.keep-theme .popover-gray .popover-body, .keep-theme .popover-gray > .popover .popover-body, .keep-theme .ngb-popover-gray + ngb-popover-window .popover-body {
  color: rgba(75, 70, 92, 0.8);
}
.keep-theme .form-check-secondary .form-check-input:focus {
  border-color: #a8aaae;
}
.keep-theme .form-check-secondary .form-check-input:checked, .keep-theme .form-check-secondary .form-check-input[type=checkbox]:indeterminate {
  background-color: #a8aaae;
  border-color: #a8aaae;
}
.keep-theme .form-check-secondary.custom-option.checked {
  border: 1px solid #a8aaae;
}
.keep-theme .form-check-success .form-check-input:focus {
  border-color: #28c76f;
}
.keep-theme .form-check-success .form-check-input:checked, .keep-theme .form-check-success .form-check-input[type=checkbox]:indeterminate {
  background-color: #28c76f;
  border-color: #28c76f;
}
.keep-theme .form-check-success.custom-option.checked {
  border: 1px solid #28c76f;
}
.keep-theme .form-check-info .form-check-input:focus {
  border-color: #00cfe8;
}
.keep-theme .form-check-info .form-check-input:checked, .keep-theme .form-check-info .form-check-input[type=checkbox]:indeterminate {
  background-color: #00cfe8;
  border-color: #00cfe8;
}
.keep-theme .form-check-info.custom-option.checked {
  border: 1px solid #00cfe8;
}
.keep-theme .form-check-warning .form-check-input:focus {
  border-color: #ff9f43;
}
.keep-theme .form-check-warning .form-check-input:checked, .keep-theme .form-check-warning .form-check-input[type=checkbox]:indeterminate {
  background-color: #ff9f43;
  border-color: #ff9f43;
}
.keep-theme .form-check-warning.custom-option.checked {
  border: 1px solid #ff9f43;
}
.keep-theme .form-check-danger .form-check-input:focus {
  border-color: #ea5455;
}
.keep-theme .form-check-danger .form-check-input:checked, .keep-theme .form-check-danger .form-check-input[type=checkbox]:indeterminate {
  background-color: #ea5455;
  border-color: #ea5455;
}
.keep-theme .form-check-danger.custom-option.checked {
  border: 1px solid #ea5455;
}
.keep-theme .fv-plugins-bootstrap5-row-invalid .input-group.has-validation .input-group-text, .keep-theme .fv-plugins-bootstrap5-row-invalid .input-group.has-validation:focus-within .input-group-text {
  border-color: #ea5455 !important;
}
.keep-theme form .error:not(li):not(input) {
  color: #ea5455;
}
.keep-theme form .invalid, .keep-theme form .is-invalid .invalid:before, .keep-theme form .is-invalid::before {
  border-color: #ea5455 !important;
}
.keep-theme form .form-label.invalid, .keep-theme form .form-label.is-invalid {
  border-color: #ea5455;
  box-shadow: 0 0 0 2px rgba(234, 84, 85, 0.4) !important;
}
.keep-theme form select.invalid ~ .select2 .select2-selection {
  border-color: #ea5455;
}
.keep-theme form select.is-invalid ~ .select2 .select2-selection {
  border-color: #ea5455 !important;
}
.keep-theme form select.selectpicker.is-invalid ~ .btn {
  border-color: #ea5455 !important;
}
@media (hover: none) {
.keep-theme .fv-plugins-bootstrap5-row-invalid .form-control.flatpickr-mobile {
  border-color: #ea5455;
}
}
.keep-theme .fv-plugins-bootstrap5-row-invalid .tagify.tagify--empty {
  border-color: #ea5455 !important;
}
.keep-theme .breadcrumb-item, .keep-theme .breadcrumb-item a {
  color: #7367f0;
}
.keep-theme .breadcrumb-item.active a:hover, .keep-theme .breadcrumb-item.active a:focus {
  color: #7367f0;
}
.keep-theme .breadcrumb-item.active a:not(:hover, :focus) {
  color: #4b465c;
}
.keep-theme .breadcrumb-style1 .breadcrumb-item + .breadcrumb-item::before {
  color: #4b465c;
}
.keep-theme .list-group-item-secondary {
  border-color: #a8aaae;
  border-color: #a8aaae;
  color: #a8aaae !important;
}
.keep-theme a.list-group-item-secondary, .keep-theme button.list-group-item-secondary {
  color: #a8aaae;
}
.keep-theme a.list-group-item-secondary:hover, .keep-theme a.list-group-item-secondary:focus, .keep-theme button.list-group-item-secondary:hover, .keep-theme button.list-group-item-secondary:focus {
  border-color: #a8aaae;
  color: #a8aaae;
}
.keep-theme a.list-group-item-secondary.active, .keep-theme button.list-group-item-secondary.active {
  border-color: #a8aaae !important;
  background-color: #a8aaae !important;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-secondary:before {
  border-color: #a8aaae;
  background-color: #a8aaae;
}
.keep-theme .list-group-item-success {
  border-color: #28c76f;
  border-color: #28c76f;
  color: #28c76f !important;
}
.keep-theme a.list-group-item-success, .keep-theme button.list-group-item-success {
  color: #28c76f;
}
.keep-theme a.list-group-item-success:hover, .keep-theme a.list-group-item-success:focus, .keep-theme button.list-group-item-success:hover, .keep-theme button.list-group-item-success:focus {
  border-color: #28c76f;
  color: #28c76f;
}
.keep-theme a.list-group-item-success.active, .keep-theme button.list-group-item-success.active {
  border-color: #28c76f !important;
  background-color: #28c76f !important;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-success:before {
  border-color: #28c76f;
  background-color: #28c76f;
}
.keep-theme .list-group-item-info {
  border-color: #00cfe8;
  background-color: #d6f7fb;
  border-color: #00cfe8;
  color: #00cfe8 !important;
}
.keep-theme a.list-group-item-info, .keep-theme button.list-group-item-info {
  color: #00cfe8;
}
.keep-theme a.list-group-item-info:hover, .keep-theme a.list-group-item-info:focus, .keep-theme button.list-group-item-info:hover, .keep-theme button.list-group-item-info:focus {
  border-color: #00cfe8;
  background-color: #d6f7fb;
  color: #00cfe8;
}
.keep-theme a.list-group-item-info.active, .keep-theme button.list-group-item-info.active {
  border-color: #00cfe8 !important;
  background-color: #00cfe8 !important;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-info:before {
  border-color: #00cfe8;
  background-color: #00cfe8;
}
.keep-theme .list-group-item-warning {
  border-color: #ff9f43;
  border-color: #ff9f43;
  color: #ff9f43 !important;
}
.keep-theme a.list-group-item-warning, .keep-theme button.list-group-item-warning {
  color: #ff9f43;
}
.keep-theme a.list-group-item-warning:hover, .keep-theme a.list-group-item-warning:focus, .keep-theme button.list-group-item-warning:hover, .keep-theme button.list-group-item-warning:focus {
  border-color: #ff9f43;
  color: #ff9f43;
}
.keep-theme a.list-group-item-warning.active, .keep-theme button.list-group-item-warning.active {
  border-color: #ff9f43 !important;
  background-color: #ff9f43 !important;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-warning:before {
  border-color: #ff9f43;
  background-color: #ff9f43;
}
.keep-theme .list-group-item-danger {
  border-color: #ea5455;
  border-color: #ea5455;
  color: #ea5455 !important;
}
.keep-theme a.list-group-item-danger, .keep-theme button.list-group-item-danger {
  color: #ea5455;
}
.keep-theme a.list-group-item-danger:hover, .keep-theme a.list-group-item-danger:focus, .keep-theme button.list-group-item-danger:hover, .keep-theme button.list-group-item-danger:focus {
  border-color: #ea5455;
  color: #ea5455;
}
.keep-theme a.list-group-item-danger.active, .keep-theme button.list-group-item-danger.active {
  border-color: #ea5455 !important;
  background-color: #ea5455 !important;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-danger:before {
  border-color: #ea5455;
  background-color: #ea5455;
}
.keep-theme .list-group-item-gray {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme a.list-group-item-gray, .keep-theme button.list-group-item-gray {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme a.list-group-item-gray:hover, .keep-theme a.list-group-item-gray:focus, .keep-theme button.list-group-item-gray:hover, .keep-theme button.list-group-item-gray:focus {
  color: rgba(75, 70, 92, 0.05);
}
.keep-theme .navbar.navbar-light {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .card.card-border-shadow-secondary:hover::after {
  border-bottom-color: #a8aaae;
}
.keep-theme .card.card-border-shadow-success:hover::after {
  border-bottom-color: #28c76f;
}
.keep-theme .card.card-border-shadow-info:hover::after {
  border-bottom-color: #00cfe8;
}
.keep-theme .card.card-border-shadow-warning:hover::after {
  border-bottom-color: #ff9f43;
}
.keep-theme .card.card-border-shadow-danger:hover::after {
  border-bottom-color: #ea5455;
}
.keep-theme .card-action .card-header .card-action-element {
  color: #6f6b7d;
}
.keep-theme .card-action .card-header .card-action-element a {
  color: #6f6b7d;
}
.keep-theme .card-action .blockUI h5, .keep-theme .card-action .blockUI .h5 {
  color: #6f6b7d;
}
.keep-theme .card-title:not(h1):not(.h1):not(h2):not(.h2):not(h3):not(.h3):not(h4):not(.h4):not(h5):not(.h5):not(h6):not(.h6) {
  color: #6f6b7d;
}
html:not([dir=rtl]) .keep-theme .card .card-separator {
  border-right: 1px solid #dbdade;
}
[dir=rtl] .keep-theme .card .card-separator {
  border-left: 1px solid #dbdade;
}
@media (max-width: 575.98px) {
.keep-theme .card .card-widget-separator-wrapper .card-widget-separator .card-widget-1.border-end, .keep-theme .card .card-widget-separator-wrapper .card-widget-separator .card-widget-2.border-end, .keep-theme .card .card-widget-separator-wrapper .card-widget-separator .card-widget-3.border-end {
  border-bottom: 1px solid #dbdade;
}
}
@media (max-width: 767.98px) {
.keep-theme .card .card-separator {
  border-bottom: 1px solid #dbdade;
}
}
@media (min-width: 576px) {
[dir=rtl] .keep-theme .card-group > .card {
  border: 0 solid #dbdade;
}
}
.keep-theme .accordion.accordion-bordered .accordion-item {
  border-color: #dbdade !important;
}
.keep-theme .border {
  border: 1px solid #dbdade !important;
}
.keep-theme .border-top {
  border-top: 1px solid #dbdade !important;
}
.keep-theme .border-bottom {
  border-bottom: 1px solid #dbdade !important;
}
.keep-theme .border-primary {
  border-color: #7367f0 !important;
}
.keep-theme .border-secondary {
  border-color: #a8aaae !important;
}
.keep-theme .border-success {
  border-color: #28c76f !important;
}
.keep-theme .border-info {
  border-color: #00cfe8 !important;
}
.keep-theme .border-warning {
  border-color: #ff9f43 !important;
}
.keep-theme .border-danger {
  border-color: #ea5455 !important;
}
.keep-theme .text-body {
  color: #6f6b7d !important;
}
.keep-theme .text-muted {
  color: #a5a3ae !important;
}
.keep-theme .text-black-50 {
  color: rgba(75, 70, 92, 0.5) !important;
}
.keep-theme .text-heading {
  color: #5d596c !important;
}
html:not([dir=rtl]) .keep-theme .border-end {
  border-right: 1px solid #dbdade !important;
}
html:not([dir=rtl]) .keep-theme .border-start {
  border-left: 1px solid #dbdade !important;
}
[dir=rtl] .keep-theme .border-end {
  border-left: 1px solid #dbdade !important;
}
[dir=rtl] .keep-theme .border-start {
  border-right: 1px solid #dbdade !important;
}
.keep-theme .buy-now .btn-buy-now {
  box-shadow: 0 1px 20px 1px #ea5455 !important;
}
.keep-theme .ui-star > *:first-child {
  color: #ff9f43;
}
.light-style .keep-theme .ui-bordered {
  border: 1px solid #dbdade;
}
.light-style .keep-theme .ui-star > *:last-child {
  color: rgba(75, 70, 92, 0.2);
}
.keep-theme .menu-vertical .menu-icon {
  color: #54BAB9;
}
.keep-theme .menu-collapsed:not(:hover) .menu-inner > .menu-header::before, .keep-theme .menu-collapsed:not(:hover) .menu-block::before {
  color: #a5a3ae;
}
.keep-theme .menu-light {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .menu-light .menu-link, .keep-theme .menu-light .menu-horizontal-prev, .keep-theme .menu-light .menu-horizontal-next {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .menu-light .menu-link:hover, .keep-theme .menu-light .menu-link:focus, .keep-theme .menu-light .menu-horizontal-prev:hover, .keep-theme .menu-light .menu-horizontal-prev:focus, .keep-theme .menu-light .menu-horizontal-next:hover, .keep-theme .menu-light .menu-horizontal-next:focus {
  color: #6f6b7d;
}
.keep-theme .menu-light .menu-link.active, .keep-theme .menu-light .menu-horizontal-prev.active, .keep-theme .menu-light .menu-horizontal-next.active {
  color: #6f6b7d;
}
.keep-theme .menu-light .menu-item.open:not(.menu-item-closing) > .menu-toggle, .keep-theme .menu-light .menu-item.active > .menu-link {
  color: #6f6b7d;
}
.keep-theme .menu-light .menu-inner > .menu-item.menu-item-closing .menu-item.open .menu-sub, .keep-theme .menu-light .menu-inner > .menu-item.menu-item-closing .menu-item.open .menu-toggle {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .menu-light .menu-text {
  color: #6f6b7d;
}
.keep-theme .menu-light .menu-header {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .layout-navbar {
  color: #6f6b7d;
}
.layout-navbar .keep-theme .navbar-search-wrapper .navbar-search-suggestion .suggestion {
  color: #6f6b7d;
}
.layout-navbar .keep-theme .navbar-search-wrapper .navbar-search-suggestion .suggestion:hover, .layout-navbar .keep-theme .navbar-search-wrapper .navbar-search-suggestion .suggestion.active {
  color: #6f6b7d;
}
.layout-navbar .keep-theme .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item .dropdown-notifications-archive i, .layout-navbar .keep-theme .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item .dropdown-notifications-archive span {
  color: #6f6b7d;
}
.layout-navbar .keep-theme .navbar-dropdown.dropdown-notifications .dropdown-notifications-list .dropdown-notifications-item.marked-as-read .dropdown-notifications-read span {
  background-color: #a8aaae;
}
.layout-navbar .keep-theme .navbar-dropdown.dropdown-shortcuts .dropdown-shortcuts-item a, .layout-navbar .keep-theme .navbar-dropdown.dropdown-shortcuts .dropdown-shortcuts-item a:hover {
  color: #6f6b7d !important;
}
@media (min-width: 1200px) {
.layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .keep-theme .layout-menu .menu-vertical .menu-inner > .menu-header::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .keep-theme .layout-menu .menu-vertical .menu-block::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .keep-theme .layout-menu.menu-vertical .menu-inner > .menu-header::before, .layout-menu-collapsed:not(.layout-menu-hover):not(.layout-menu-offcanvas):not(.layout-menu-fixed-offcanvas) .keep-theme .layout-menu.menu-vertical .menu-block::before {
  color: #a5a3ae;
}
}
.keep-theme .custom-option {
  border: 1px solid #dbdade;
}
.keep-theme .custom-option-icon.checked i, .keep-theme .custom-option-icon.checked svg {
  color: #54BAB9;
}
.keep-theme .custom-option-icon .custom-option-body .custom-option-title {
  color: #5d596c;
}
.keep-theme .switch-toggle-slider {
  color: rgba(75, 70, 92, 0.4);
}
.keep-theme .switch-label {
  color: #6f6b7d;
}
.keep-theme .switch-input:checked ~ .switch-toggle-slider {
  border-color: #7367f0;
}
.keep-theme .switch-secondary.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #a8aaae;
  border-color: #a8aaae !important;
}
.keep-theme .switch-secondary.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #a8aaae;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-success.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #28c76f;
  border-color: #28c76f !important;
}
.keep-theme .switch-success.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #28c76f;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-info.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #00cfe8;
  border-color: #00cfe8 !important;
}
.keep-theme .switch-info.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #00cfe8;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-warning.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #ff9f43;
  border-color: #ff9f43 !important;
}
.keep-theme .switch-warning.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #ff9f43;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-danger.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #ea5455;
  border-color: #ea5455 !important;
}
.keep-theme .switch-danger.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #ea5455;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-dark.switch .switch-input:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-gray.switch .switch-input:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .was-validated .switch-input:valid ~ .switch-label, .keep-theme .switch-input.invalid ~ .switch-label, .keep-theme .switch-input.is-valid ~ .switch-label {
  color: #28c76f;
}
.keep-theme .was-validated .switch-input:valid ~ .switch-toggle-slider, .keep-theme .switch-input.invalid ~ .switch-toggle-slider, .keep-theme .switch-input.is-valid ~ .switch-toggle-slider {
  border: 1px solid #28c76f !important;
}
.keep-theme .was-validated .switch-input:valid:checked ~ .switch-toggle-slider, .keep-theme .switch-input.invalid:checked ~ .switch-toggle-slider, .keep-theme .switch-input.is-valid:checked ~ .switch-toggle-slider {
  background: #28c76f;
  border-color: #28c76f !important;
}
.keep-theme .was-validated .switch-input:valid:focus ~ .switch-toggle-slider, .keep-theme .switch-input.invalid:focus ~ .switch-toggle-slider, .keep-theme .switch-input.is-valid:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(40, 199, 111, 0.4);
}
.keep-theme .was-validated .switch-input:invalid ~ .switch-label, .keep-theme .switch-input.invalid ~ .switch-label, .keep-theme .switch-input.is-invalid ~ .switch-label {
  color: #ea5455;
}
.keep-theme .was-validated .switch-input:invalid ~ .switch-toggle-slider, .keep-theme .switch-input.invalid ~ .switch-toggle-slider, .keep-theme .switch-input.is-invalid ~ .switch-toggle-slider {
  border: 1px solid #ea5455 !important;
}
.keep-theme .was-validated .switch-input:invalid:checked ~ .switch-toggle-slider, .keep-theme .switch-input.invalid:checked ~ .switch-toggle-slider, .keep-theme .switch-input.is-invalid:checked ~ .switch-toggle-slider {
  background: #ea5455;
  border-color: #ea5455 !important;
}
.keep-theme .was-validated .switch-input:invalid:focus ~ .switch-toggle-slider, .keep-theme .switch-input.invalid:focus ~ .switch-toggle-slider, .keep-theme .switch-input.is-invalid:focus ~ .switch-toggle-slider {
  box-shadow: 0 0 0.25rem 0.05rem rgba(234, 84, 85, 0.4);
}
.keep-theme .avatar.avatar-online:after {
  background-color: #28c76f;
}
.keep-theme .avatar.avatar-offline:after {
  background-color: #a8aaae;
}
.keep-theme .avatar.avatar-away:after {
  background-color: #ff9f43;
}
.keep-theme .avatar.avatar-busy:after {
  background-color: #ea5455;
}
.keep-theme .avatar-group .avatar .avatar-initial {
  color: #6f6b7d;
}
.keep-theme .timeline .timeline-item .timeline-event .timeline-event-time {
  color: #a5a3ae;
}
.keep-theme .timeline .timeline-item .timeline-indicator i, .keep-theme .timeline .timeline-item .timeline-indicator-advanced i {
  color: #7367f0;
}
.keep-theme .timeline .timeline-item .timeline-point {
  background-color: #7367f0;
}
.keep-theme .timeline.timeline-center .timeline-item.timeline-item-left, .keep-theme .timeline.timeline-center .timeline-item:nth-of-type(odd):not(.timeline-item-left):not(.timeline-item-right) {
  border-right: 1px solid #dbdade;
}
.keep-theme .timeline.timeline-center .timeline-item.timeline-item-right, .keep-theme .timeline.timeline-center .timeline-item:nth-of-type(even):not(.timeline-item-left):not(.timeline-item-right) {
  border-left: 1px solid #dbdade;
}
html:not([dir=rtl]) .keep-theme .timeline-item {
  border-left: 1px solid #dbdade;
}
[dir=rtl] .keep-theme .timeline:not(.timeline-center) .timeline-item {
  border-right: 1px solid #dbdade;
}
[dir=rtl] .keep-theme .timeline:not(.timeline-center) .timeline-item {
  border-right: 1px solid #dbdade;
}
@media (max-width: 767.98px) {
.keep-theme .timeline.timeline-center .timeline-item:not(:last-child) {
  border-left: 1px solid #dbdade !important;
}
.keep-theme .timeline.timeline-center .timeline-item:not(:last-child) {
  border-left: 1px solid #dbdade !important;
}
[dir=rtl] .keep-theme .timeline.timeline-center .timeline-item:not(:last-child) {
  border-right: 1px solid #dbdade !important;
}
}
@media (max-width: 767.98px) {
[dir=rtl] .keep-theme .timeline-center .timeline-item .timeline-event:after {
  border-left-color: #dbdade;
}
}
.keep-theme .timeline .timeline-point-secondary {
  background-color: #a8aaae !important;
}
.keep-theme .timeline .timeline-indicator-secondary i {
  color: #a8aaae !important;
}
.keep-theme .timeline .timeline-item-success .timeline-event {
  background-color: rgba(40, 199, 111, 0.1);
}
.keep-theme .timeline .timeline-item-success .timeline-event:before {
  border-left-color: rgba(40, 199, 111, 0.1) !important;
  border-right-color: rgba(40, 199, 111, 0.1) !important;
}
.keep-theme .timeline .timeline-point-success {
  background-color: #28c76f !important;
  box-shadow: 0 0 0 0.1875rem rgba(40, 199, 111, 0.16);
}
.keep-theme .timeline .timeline-indicator-success i {
  color: #28c76f !important;
}
.keep-theme .timeline .timeline-item-info .timeline-event {
  background-color: rgba(0, 207, 232, 0.1);
}
.keep-theme .timeline .timeline-item-info .timeline-event:before {
  border-left-color: rgba(0, 207, 232, 0.1) !important;
  border-right-color: rgba(0, 207, 232, 0.1) !important;
}
.keep-theme .timeline .timeline-point-info {
  background-color: #00cfe8 !important;
  box-shadow: 0 0 0 0.1875rem rgba(0, 207, 232, 0.16);
}
.keep-theme .timeline .timeline-indicator-info i {
  color: #00cfe8 !important;
}
.keep-theme .timeline .timeline-item-warning .timeline-event {
  background-color: rgba(255, 159, 67, 0.1);
}
.keep-theme .timeline .timeline-item-warning .timeline-event:before {
  border-left-color: rgba(255, 159, 67, 0.1) !important;
  border-right-color: rgba(255, 159, 67, 0.1) !important;
}
.keep-theme .timeline .timeline-point-warning {
  background-color: #ff9f43 !important;
  box-shadow: 0 0 0 0.1875rem rgba(255, 159, 67, 0.16);
}
.keep-theme .timeline .timeline-indicator-warning i {
  color: #ff9f43 !important;
}
.keep-theme .timeline .timeline-item-danger .timeline-event {
  background-color: rgba(234, 84, 85, 0.1);
}
.keep-theme .timeline .timeline-item-danger .timeline-event:before {
  border-left-color: rgba(234, 84, 85, 0.1) !important;
  border-right-color: rgba(234, 84, 85, 0.1) !important;
}
.keep-theme .timeline .timeline-point-danger {
  background-color: #ea5455 !important;
  box-shadow: 0 0 0 0.1875rem rgba(234, 84, 85, 0.16);
}
.keep-theme .timeline .timeline-indicator-danger i {
  color: #ea5455 !important;
}
.keep-theme .timeline .timeline-indicator-gray i {
  color: rgba(75, 70, 92, 0.05) !important;
}
.keep-theme .divider.divider-secondary.divider-vertical:before, .keep-theme .divider.divider-secondary.divider-vertical:after, .keep-theme .divider.divider-secondary .divider-text:before, .keep-theme .divider.divider-secondary .divider-text:after {
  border-color: #a8aaae;
}
.keep-theme .divider.divider-success.divider-vertical:before, .keep-theme .divider.divider-success.divider-vertical:after, .keep-theme .divider.divider-success .divider-text:before, .keep-theme .divider.divider-success .divider-text:after {
  border-color: #28c76f;
}
.keep-theme .divider.divider-info.divider-vertical:before, .keep-theme .divider.divider-info.divider-vertical:after, .keep-theme .divider.divider-info .divider-text:before, .keep-theme .divider.divider-info .divider-text:after {
  border-color: #00cfe8;
}
.keep-theme .divider.divider-warning.divider-vertical:before, .keep-theme .divider.divider-warning.divider-vertical:after, .keep-theme .divider.divider-warning .divider-text:before, .keep-theme .divider.divider-warning .divider-text:after {
  border-color: #ff9f43;
}
.keep-theme .divider.divider-danger.divider-vertical:before, .keep-theme .divider.divider-danger.divider-vertical:after, .keep-theme .divider.divider-danger .divider-text:before, .keep-theme .divider.divider-danger .divider-text:after {
  border-color: #ea5455;
}
.keep-theme .footer-light {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .footer-light .footer-text {
  color: #6f6b7d;
}
.keep-theme .footer-light .footer-link {
  color: rgba(75, 70, 92, 0.5);
}
.keep-theme .footer-light .footer-link:hover, .keep-theme .footer-light .footer-link:focus {
  color: #6f6b7d;
}
.keep-theme .footer-light .show > .footer-link, .keep-theme .footer-light .active > .footer-link, .keep-theme .footer-light .footer-link.show, .keep-theme .footer-light .footer-link.active {
  color: #6f6b7d;
}
.keep-theme .btn-white {
  color: #6f6b7d;
}
.keep-theme .btn-white:hover {
  color: #4b465c !important;
}
.keep-theme .btn-check:focus + .btn-white, .keep-theme .btn-white:focus, .keep-theme .btn-white.focus {
  color: #4b465c;
}
.keep-theme .btn-check:checked + .btn-white, .keep-theme .btn-check:active + .btn-white, .keep-theme .btn-white:active, .keep-theme .btn-white.active, .keep-theme .btn-white.show.dropdown-toggle, .keep-theme .show > .btn-white.dropdown-toggle {
  color: #4b465c !important;
}
.keep-theme .btn-label-white {
  color: #6f6b7d;
}
.keep-theme .btn-outline-white .badge {
  color: #4b465c;
}
.keep-theme .navbar.bg-secondary .search-input-wrapper .search-input, .keep-theme .navbar.bg-secondary .search-input-wrapper .search-toggler {
  background-color: #a8aaae !important;
}
.keep-theme .navbar.bg-success {
  background-color: rgba(40, 199, 111, 0.95) !important;
}
.keep-theme .navbar.bg-success .search-input-wrapper .search-input, .keep-theme .navbar.bg-success .search-input-wrapper .search-toggler {
  background-color: #28c76f !important;
}
.keep-theme .navbar.bg-info {
  background-color: rgba(0, 207, 232, 0.95) !important;
}
.keep-theme .navbar.bg-info .search-input-wrapper .search-input, .keep-theme .navbar.bg-info .search-input-wrapper .search-toggler {
  background-color: #00cfe8 !important;
}
.keep-theme .navbar.bg-warning {
  background-color: rgba(255, 159, 67, 0.95) !important;
}
.keep-theme .navbar.bg-warning .search-input-wrapper .search-input, .keep-theme .navbar.bg-warning .search-input-wrapper .search-toggler {
  background-color: #ff9f43 !important;
}
.keep-theme .navbar.bg-danger {
  background-color: rgba(234, 84, 85, 0.95) !important;
}
.keep-theme .navbar.bg-danger .search-input-wrapper .search-input, .keep-theme .navbar.bg-danger .search-input-wrapper .search-toggler {
  background-color: #ea5455 !important;
}
.keep-theme .navbar.bg-gray .navbar-brand, .keep-theme .navbar.bg-gray .navbar-brand a {
  color: #4b465c;
}
.keep-theme .navbar.bg-gray .navbar-brand:hover, .keep-theme .navbar.bg-gray .navbar-brand:focus, .keep-theme .navbar.bg-gray .navbar-brand a:hover, .keep-theme .navbar.bg-gray .navbar-brand a:focus {
  color: #4b465c;
}
.keep-theme .navbar.bg-gray .navbar-nav > .nav-link:hover, .keep-theme .navbar.bg-gray .navbar-nav > .nav-link:focus, .keep-theme .navbar.bg-gray .navbar-nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-gray .navbar-nav > .nav-item > .nav-link:focus, .keep-theme .navbar.bg-gray .navbar-nav > .nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-gray .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #4b465c;
}
.keep-theme .navbar.bg-gray .navbar-nav .show > .nav-link, .keep-theme .navbar.bg-gray .navbar-nav .active > .nav-link, .keep-theme .navbar.bg-gray .navbar-nav .nav-link.show, .keep-theme .navbar.bg-gray .navbar-nav .nav-link.active {
  color: #4b465c;
}
.keep-theme .navbar.bg-gray .navbar-text a {
  color: #4b465c;
}
.keep-theme .navbar.bg-gray .navbar-text a:hover, .keep-theme .navbar.bg-gray .navbar-text a:focus {
  color: #4b465c;
}
.keep-theme .navbar.bg-white {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .navbar-brand, .keep-theme .navbar.bg-white .navbar-brand a {
  color: #5d596c;
}
.keep-theme .navbar.bg-white .navbar-brand:hover, .keep-theme .navbar.bg-white .navbar-brand:focus, .keep-theme .navbar.bg-white .navbar-brand a:hover, .keep-theme .navbar.bg-white .navbar-brand a:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-white .navbar-search-wrapper .navbar-search-icon, .keep-theme .navbar.bg-white .navbar-search-wrapper .search-input {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .search-input-wrapper .search-input, .keep-theme .navbar.bg-white .search-input-wrapper .search-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .navbar-nav > .nav-link, .keep-theme .navbar.bg-white .navbar-nav > .nav-item > .nav-link, .keep-theme .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .navbar-nav > .nav-link:hover, .keep-theme .navbar.bg-white .navbar-nav > .nav-link:focus, .keep-theme .navbar.bg-white .navbar-nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-white .navbar-nav > .nav-item > .nav-link:focus, .keep-theme .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-white .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-white .navbar-nav .show > .nav-link, .keep-theme .navbar.bg-white .navbar-nav .active > .nav-link, .keep-theme .navbar.bg-white .navbar-nav .nav-link.show, .keep-theme .navbar.bg-white .navbar-nav .nav-link.active {
  color: #5d596c;
}
.keep-theme .navbar.bg-white .navbar-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .navbar-text {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-white .navbar-text a {
  color: #5d596c;
}
.keep-theme .navbar.bg-white .navbar-text a:hover, .keep-theme .navbar.bg-white .navbar-text a:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-light {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .navbar-brand, .keep-theme .navbar.bg-light .navbar-brand a {
  color: #5d596c;
}
.keep-theme .navbar.bg-light .navbar-brand:hover, .keep-theme .navbar.bg-light .navbar-brand:focus, .keep-theme .navbar.bg-light .navbar-brand a:hover, .keep-theme .navbar.bg-light .navbar-brand a:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-light .navbar-search-wrapper .navbar-search-icon, .keep-theme .navbar.bg-light .navbar-search-wrapper .search-input {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .search-input-wrapper .search-input, .keep-theme .navbar.bg-light .search-input-wrapper .search-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .navbar-nav > .nav-link, .keep-theme .navbar.bg-light .navbar-nav > .nav-item > .nav-link, .keep-theme .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .navbar-nav > .nav-link:hover, .keep-theme .navbar.bg-light .navbar-nav > .nav-link:focus, .keep-theme .navbar.bg-light .navbar-nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-light .navbar-nav > .nav-item > .nav-link:focus, .keep-theme .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-light .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-light .navbar-nav .show > .nav-link, .keep-theme .navbar.bg-light .navbar-nav .active > .nav-link, .keep-theme .navbar.bg-light .navbar-nav .nav-link.show, .keep-theme .navbar.bg-light .navbar-nav .nav-link.active {
  color: #5d596c;
}
.keep-theme .navbar.bg-light .navbar-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .navbar-text {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-light .navbar-text a {
  color: #5d596c;
}
.keep-theme .navbar.bg-light .navbar-text a:hover, .keep-theme .navbar.bg-light .navbar-text a:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .navbar-brand, .keep-theme .navbar.bg-lighter .navbar-brand a {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter .navbar-brand:hover, .keep-theme .navbar.bg-lighter .navbar-brand:focus, .keep-theme .navbar.bg-lighter .navbar-brand a:hover, .keep-theme .navbar.bg-lighter .navbar-brand a:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter .navbar-search-wrapper .navbar-search-icon, .keep-theme .navbar.bg-lighter .navbar-search-wrapper .search-input {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .search-input-wrapper .search-input, .keep-theme .navbar.bg-lighter .search-input-wrapper .search-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .navbar-nav > .nav-link, .keep-theme .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link, .keep-theme .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .navbar-nav > .nav-link:hover, .keep-theme .navbar.bg-lighter .navbar-nav > .nav-link:focus, .keep-theme .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-lighter .navbar-nav > .nav-item > .nav-link:focus, .keep-theme .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link:hover, .keep-theme .navbar.bg-lighter .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter .navbar-nav .show > .nav-link, .keep-theme .navbar.bg-lighter .navbar-nav .active > .nav-link, .keep-theme .navbar.bg-lighter .navbar-nav .nav-link.show, .keep-theme .navbar.bg-lighter .navbar-nav .nav-link.active {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter .navbar-toggler {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .navbar-text {
  color: #6f6b7d;
}
.keep-theme .navbar.bg-lighter .navbar-text a {
  color: #5d596c;
}
.keep-theme .navbar.bg-lighter .navbar-text a:hover, .keep-theme .navbar.bg-lighter .navbar-text a:focus {
  color: #5d596c;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-secondary {
  background-color: #a8aaae !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-secondary .footer-container {
  background-color: #a8aaae !important;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-success {
  background-color: #28c76f !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-success .footer-container {
  background-color: #28c76f !important;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-info {
  background-color: #00cfe8 !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-info .footer-container {
  background-color: #00cfe8 !important;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-warning {
  background-color: #ff9f43 !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-warning .footer-container {
  background-color: #ff9f43 !important;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-danger {
  background-color: #ea5455 !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-danger .footer-container {
  background-color: #ea5455 !important;
}
.keep-theme .footer.bg-gray .footer-link:hover, .keep-theme .footer.bg-gray .footer-link:focus {
  color: #4b465c;
}
.keep-theme .footer.bg-gray .footer-text {
  color: #4b465c;
}
.keep-theme .footer.bg-gray .show > .footer-link, .keep-theme .footer.bg-gray .active > .footer-link, .keep-theme .footer.bg-gray .footer-link.show, .keep-theme .footer.bg-gray .footer-link.active {
  color: #4b465c;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-white {
  color: #6f6b7d;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-white .footer-container {
  color: #6f6b7d;
}
.keep-theme .footer.bg-white .footer-link {
  color: #6f6b7d;
}
.keep-theme .footer.bg-white .footer-link:hover, .keep-theme .footer.bg-white .footer-link:focus {
  color: #5d596c;
}
.keep-theme .footer.bg-white .footer-text {
  color: #5d596c;
}
.keep-theme .footer.bg-white .show > .footer-link, .keep-theme .footer.bg-white .active > .footer-link, .keep-theme .footer.bg-white .footer-link.show, .keep-theme .footer.bg-white .footer-link.active {
  color: #5d596c;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-light {
  color: #6f6b7d;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-light .footer-container {
  color: #6f6b7d;
}
.keep-theme .footer.bg-light .footer-link {
  color: #6f6b7d;
}
.keep-theme .footer.bg-light .footer-link:hover, .keep-theme .footer.bg-light .footer-link:focus {
  color: #5d596c;
}
.keep-theme .footer.bg-light .footer-text {
  color: #5d596c;
}
.keep-theme .footer.bg-light .show > .footer-link, .keep-theme .footer.bg-light .active > .footer-link, .keep-theme .footer.bg-light .footer-link.show, .keep-theme .footer.bg-light .footer-link.active {
  color: #5d596c;
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-lighter {
  color: #6f6b7d;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-lighter .footer-container {
  color: #6f6b7d;
}
.keep-theme .footer.bg-lighter .footer-link {
  color: #6f6b7d;
}
.keep-theme .footer.bg-lighter .footer-link:hover, .keep-theme .footer.bg-lighter .footer-link:focus {
  color: #5d596c;
}
.keep-theme .footer.bg-lighter .footer-text {
  color: #5d596c;
}
.keep-theme .footer.bg-lighter .show > .footer-link, .keep-theme .footer.bg-lighter .active > .footer-link, .keep-theme .footer.bg-lighter .footer-link.show, .keep-theme .footer.bg-lighter .footer-link.active {
  color: #5d596c;
}
.keep-theme .text-main {
  color: #54BAB9!important;
}
.keep-theme .text-primary {
  color: #7367f0 !important;
}
.keep-theme .bg-label-main {
  color: #54BAB9 !important;
}
.keep-theme .btn-main {
  background-color: #54BAB9;
  border-color: #54BAB9;
}
.keep-theme .btn-main:hover {
  background-color: #3ea3a2 !important;
  border-color: #3ea3a2 !important;
}
.keep-theme .btn-light-main:hover {
  background-color: #3ea3a2 !important;
  border-color: #3ea3a2 !important;
}
.keep-theme .text-body[href]:hover {
  color: #685dd8 !important;
}
.keep-theme .bg-primary {
  background-color: #7367f0 !important;
}
.keep-theme .dropdown-notifications-item:not(.mark-as-read) .dropdown-notifications-read span {
  background-color: #7367f0;
}
.keep-theme .bg-label-primary {
  background-color: #eae8fd !important;
  color: #7367f0 !important;
}
.keep-theme .bg-label-hover-primary {
  background-color: #eae8fd !important;
  color: #7367f0 !important;
}
.keep-theme .bg-label-hover-primary:hover {
  background-color: #7367f0 !important;
}
.keep-theme .bg-gradient-primary {
  background-image: linear-gradient(45deg, #7367f0, #b9b3f8) !important;
}
.keep-theme .bg-primary.bg-glow {
  box-shadow: 0px 2px 3px 0px rgba(115, 103, 240, 0.3);
}
.keep-theme .page-item.active .page-link, .keep-theme .pagination li.active > a:not(.page-link) {
  border-color: #54BAB9;
  background-color: #54BAB9;
}
.keep-theme .page-item > .page-link.active {
  border-color: #7367f0;
  background-color: #7367f0;
}
.keep-theme .page-item.first .page-link.active, .keep-theme .page-item.last .page-link.active, .keep-theme .page-item.next .page-link.active, .keep-theme .page-item.prev .page-link.active, .keep-theme .page-item.previous .page-link.active {
  border-color: #7367f0;
  background-color: #7367f0;
}
.keep-theme .progress-bar {
  background-color: #7367f0;
}
.keep-theme .modal-onboarding .carousel-indicators [data-bs-target] {
  background-color: #7367f0;
}
.keep-theme .carousel-control-prev, .keep-theme .carousel-control-next {
  color: #7367f0;
}
.keep-theme .carousel-control-prev:hover, .keep-theme .carousel-control-prev:focus, .keep-theme .carousel-control-next:hover, .keep-theme .carousel-control-next:focus {
  color: #7367f0;
}
.keep-theme .list-group-item-primary {
  border-color: #7367f0;
  border-color: #7367f0;
  color: #7367f0 !important;
}
.keep-theme a.list-group-item-primary, .keep-theme button.list-group-item-primary {
  color: #7367f0;
}
.keep-theme a.list-group-item-primary:hover, .keep-theme a.list-group-item-primary:focus, .keep-theme button.list-group-item-primary:hover, .keep-theme button.list-group-item-primary:focus {
  border-color: #7367f0;
  color: #7367f0;
}
.keep-theme a.list-group-item-primary.active, .keep-theme button.list-group-item-primary.active {
  border-color: #7367f0 !important;
  background-color: #7367f0 !important;
}
.keep-theme .list-group-item-action.active, .keep-theme .list-group-item-action.active:hover, .keep-theme .list-group-item-action.active:focus {
  border-color: #7367f0;
  background-color: #7367f0;
}
.keep-theme .list-group.list-group-timeline .list-group-timeline-primary:before {
  border-color: #7367f0;
  background-color: #7367f0;
}
.keep-theme .alert-primary {
  color: #7367f0;
}
.keep-theme .alert-primary .alert-link {
  color: #7367f0;
}
.keep-theme .alert-primary hr {
  background-color: #7367f0 !important;
}
.keep-theme .tooltip-primary .tooltip-inner, .keep-theme .tooltip-primary > .tooltip .tooltip-inner, .keep-theme .ngb-tooltip-primary + ngb-tooltip-window .tooltip-inner {
  background: #7367f0;
}
.keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before, .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=top] .tooltip-arrow::before {
  border-top-color: #7367f0;
}
.keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-left-color: #7367f0;
}
[dir=rtl] .keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=left] .tooltip-arrow::before {
  border-right-color: #7367f0;
}
.keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before, .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=bottom] .tooltip-arrow::before {
  border-bottom-color: #7367f0;
}
.keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-right-color: #7367f0;
}
[dir=rtl] .keep-theme .tooltip-primary.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .tooltip-primary > .tooltip.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before, [dir=rtl] .keep-theme .ngb-tooltip-primary + ngb-tooltip-window.bs-tooltip-auto[data-popper-placement=right] .tooltip-arrow::before {
  border-left-color: #7367f0;
}
.keep-theme .popover-primary, .keep-theme .popover-primary > .popover, .keep-theme .ngb-popover-primary + ngb-popover-window {
  background: #7367f0;
}
.keep-theme .popover-primary .popover-header, .keep-theme .popover-primary > .popover .popover-header, .keep-theme .ngb-popover-primary + ngb-popover-window .popover-header {
  border-color: #7367f0;
}
.keep-theme .popover-primary.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after, .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=top] > .popover-arrow::after {
  border-top-color: #7367f0 !important;
}
.keep-theme .popover-primary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-right-color: #7367f0 !important;
}
[dir=rtl] .keep-theme .popover-primary.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=right] > .popover-arrow::after {
  border-left-color: #7367f0 !important;
}
.keep-theme .popover-primary.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after, .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=bottom] > .popover-arrow::after {
  border-bottom-color: #7367f0 !important;
}
.keep-theme .popover-primary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-left-color: #7367f0 !important;
}
[dir=rtl] .keep-theme .popover-primary.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .popover-primary > .popover.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after, [dir=rtl] .keep-theme .ngb-popover-primary + ngb-popover-window.bs-popover-auto[data-popper-placement=left] > .popover-arrow::after {
  border-right-color: #7367f0 !important;
}
.keep-theme .table-primary {
  --bs-table-striped-color: #4b465c;
  --bs-table-active-color: #4b465c;
  --bs-table-hover-color: #4b465c;
  color: #4b465c;
}
.keep-theme .table-primary .btn-icon {
  color: #4b465c;
}
.keep-theme .btn-primary {
  background-color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .btn-primary:hover {
  background-color: #685dd8 !important;
  border-color: #685dd8 !important;
}
.keep-theme .btn-check:focus + .btn-primary, .keep-theme .btn-primary:focus, .keep-theme .btn-primary.focus {
  background-color: #685dd8;
  border-color: #685dd8;
}
.keep-theme .btn-check:checked + .btn-primary, .keep-theme .btn-check:active + .btn-primary, .keep-theme .btn-primary:active, .keep-theme .btn-primary.active, .keep-theme .btn-primary.show.dropdown-toggle, .keep-theme .show > .btn-primary.dropdown-toggle {
  background-color: #685dd8 !important;
  border-color: #685dd8 !important;
}
.keep-theme .btn-primary.disabled, .keep-theme .btn-primary:disabled {
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
.keep-theme .btn-group .btn-primary, .keep-theme .input-group .btn-primary {
  border-right: var(--bs-border-width) solid #685dd8;
  border-left: var(--bs-border-width) solid #685dd8;
}
.keep-theme .btn-group-vertical .btn-primary {
  border-top-color: #685dd8;
  border-bottom-color: #685dd8;
}
.keep-theme .btn-label-primary {
  color: #7367f0;
}
.keep-theme .btn-label-primary.waves-effect .waves-ripple {
  background: radial-gradient(rgba(115, 103, 240, 0.2) 0, rgba(115, 103, 240, 0.3) 40%, rgba(115, 103, 240, 0.4) 50%, rgba(115, 103, 240, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-label-primary:hover {
  color: #7367f0 !important;
}
.keep-theme .btn-label-primary:focus, .keep-theme .btn-label-primary.focus {
  color: #7367f0;
}
.keep-theme .btn-label-primary:active, .keep-theme .btn-label-primary.active, .keep-theme .btn-label-primary.show.dropdown-toggle, .keep-theme .show > .btn-label-primary.dropdown-toggle {
  color: #7367f0 !important;
}
.keep-theme .btn-label-primary.disabled, .keep-theme .btn-label-primary:disabled {
  color: #7367f0 !important;
  background: #eae8fd !important;
}
.keep-theme .btn-outline-primary {
  color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .btn-outline-primary.waves-effect .waves-ripple {
  background: radial-gradient(rgba(115, 103, 240, 0.2) 0, rgba(115, 103, 240, 0.3) 40%, rgba(115, 103, 240, 0.4) 50%, rgba(115, 103, 240, 0.5) 60%, rgba(255, 255, 255, 0) 70%);
}
.keep-theme .btn-outline-primary:hover {
  color: #7367f0 !important;
  border-color: #7367f0 !important;
}
.keep-theme .btn-check:focus + .btn-outline-primary, .keep-theme .btn-outline-primary:focus {
  color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .btn-check:checked + .btn-outline-primary, .keep-theme .btn-check:active + .btn-outline-primary, .keep-theme .btn-outline-primary:active, .keep-theme .btn-outline-primary.active, .keep-theme .btn-outline-primary.dropdown-toggle.show {
  color: #7367f0 !important;
  border-color: #7367f0 !important;
}
.keep-theme .btn-outline-primary.disabled, .keep-theme .btn-outline-primary:disabled {
  color: #7367f0 !important;
}
.keep-theme .btn-outline-primary .badge {
  background: #7367f0;
  border-color: #7367f0;
}
.keep-theme .btn-outline-primary:hover .badge, .keep-theme .btn-outline-primary:focus:hover .badge, .keep-theme .btn-outline-primary:active .badge, .keep-theme .btn-outline-primary.active .badge, .keep-theme .show > .btn-outline-primary.dropdown-toggle .badge {
  background: #7367f0;
  border-color: #7367f0;
}
.keep-theme .dropdown-item:not(.disabled).active, .keep-theme .dropdown-item:not(.disabled):active {
  background-color: #7367f0;
}
.keep-theme .dropdown-menu > li:not(.disabled) > a:not(.dropdown-item):active, .keep-theme .dropdown-menu > li.active:not(.disabled) > a:not(.dropdown-item) {
  background-color: #7367f0;
}
.keep-theme .nav-pills .nav-link.active, .keep-theme .nav-pills .nav-link.active:hover, .keep-theme .nav-pills .nav-link.active:focus {
  background-color: #7367f0;
}
.keep-theme .nav-tabs .nav-link.active, .keep-theme .nav-tabs .nav-link.active:hover, .keep-theme .nav-tabs .nav-link.active:focus, .keep-theme .nav-tabs .nav-link.active, .keep-theme .nav-tabs .nav-link.active:hover, .keep-theme .nav-tabs .nav-link.active:focus {
  box-shadow: 0 -2px 0 #7367f0 inset;
}
.keep-theme .nav-align-bottom .nav-tabs .nav-link.active, .keep-theme .nav-align-bottom .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-bottom .nav-tabs .nav-link.active:focus, .keep-theme .nav-align-bottom .nav-tabs .nav-link.active, .keep-theme .nav-align-bottom .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-bottom .nav-tabs .nav-link.active:focus {
  box-shadow: 0 2px 0 #7367f0 inset;
}
.keep-theme .nav-align-left .nav-tabs .nav-link.active, .keep-theme .nav-align-left .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-left .nav-tabs .nav-link.active:focus, .keep-theme .nav-align-left .nav-tabs .nav-link.active, .keep-theme .nav-align-left .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-left .nav-tabs .nav-link.active:focus {
  box-shadow: -2px 0px 0 #7367f0 inset;
}
.keep-theme .nav-align-right .nav-tabs .nav-link.active, .keep-theme .nav-align-right .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-right .nav-tabs .nav-link.active:focus, .keep-theme .nav-align-right .nav-tabs .nav-link.active, .keep-theme .nav-align-right .nav-tabs .nav-link.active:hover, .keep-theme .nav-align-right .nav-tabs .nav-link.active:focus {
  box-shadow: 2px 0px 0 #7367f0 inset;
}
[dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active, [dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active:hover, [dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active:focus, [dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active, [dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active:hover, [dir=rtl] .keep-theme .nav-align-left .nav-tabs .nav-link.active:focus {
  box-shadow: 2px 0px 0 #7367f0 inset;
}
[dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active, [dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active:hover, [dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active:focus, [dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active, [dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active:hover, [dir=rtl] .keep-theme .nav-align-right .nav-tabs .nav-link.active:focus {
  box-shadow: -2px 0px 0 #7367f0 inset;
}
.keep-theme .form-control:focus, .keep-theme .form-select:focus {
  border-color: #54BAB9 !important;
}
.keep-theme .input-group:focus-within .form-control, .keep-theme .input-group:focus-within .input-group-text {
  border-color: #7367f0 !important;
}
.keep-theme .form-check-input:focus {
  border-color: #7367f0;
}
.keep-theme .form-check-input:checked, .keep-theme .form-check-input[type=checkbox]:indeterminate {
  background-color: #54BAB9;
  border-color: #54BAB9;
}
.keep-theme .custom-option.checked {
  border: 2px solid #54BAB9;
}
.keep-theme .form-control:focus ~ .form-label {
  border-color: #54BAB9;
}
.keep-theme .switch-input:checked ~ .switch-toggle-slider {
  background: #54BAB9;
  border-color: #54BAB9 !important;
}
.keep-theme .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #54BAB9;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .switch-primary.switch .switch-input:checked ~ .switch-toggle-slider {
  background: #7367f0;
  border-color: #7367f0 !important;
}
.keep-theme .switch-primary.switch .switch-input:focus ~ .switch-toggle-slider {
  border: 1px solid #7367f0;
  box-shadow: 0 0 0.25rem 0.05rem rgba(115, 103, 240, 0.1);
}
.keep-theme .timeline .timeline-item-primary .timeline-event {
  background-color: rgba(115, 103, 240, 0.1);
}
.keep-theme .timeline .timeline-item-primary .timeline-event:before {
  border-left-color: rgba(115, 103, 240, 0.1) !important;
  border-right-color: rgba(115, 103, 240, 0.1) !important;
}
.keep-theme .timeline .timeline-point-primary {
  background-color: #7367f0 !important;
  box-shadow: 0 0 0 0.1875rem rgba(115, 103, 240, 0.16);
}
.keep-theme .timeline .timeline-indicator-primary i {
  color: #7367f0 !important;
}
.keep-theme .divider.divider-primary.divider-vertical:before, .keep-theme .divider.divider-primary.divider-vertical:after, .keep-theme .divider.divider-primary .divider-text:before, .keep-theme .divider.divider-primary .divider-text:after {
  border-color: #7367f0;
}
.keep-theme .navbar.bg-primary {
  background-color: rgba(115, 103, 240, 0.95) !important;
}
.keep-theme .navbar.bg-primary .search-input-wrapper .search-input, .keep-theme .navbar.bg-primary .search-input-wrapper .search-toggler {
  background-color: #7367f0 !important;
}
.keep-theme .menu.bg-primary {
  background-color: #7367f0 !important;
}
.keep-theme .menu.bg-primary.menu-horizontal {
  background-color: rgba(115, 103, 240, 0.95) !important;
}
.keep-theme .menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, #776bf0 22.16%, rgba(119, 107, 240, 0.7) 76.47%);
}
[dir=rtl] .keep-theme .menu.bg-primary.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, rgba(119, 107, 240, 0.7) 22.16%, #776bf0 76.47%) !important;
}
.keep-theme .menu.bg-primary.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, #776bf0 22.16%, rgba(119, 107, 240, 0.7) 76.47%);
}
[dir=rtl] .keep-theme .menu.bg-primary.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, rgba(119, 107, 240, 0.7) 22.16%, #776bf0 76.47%);
}
.keep-theme .menu.bg-primary.menu-horizontal .menu-inner .menu-item:not(.menu-item-closing) > .menu-sub, .keep-theme .menu.bg-primary.menu-horizontal .menu-inner .menu-item.open > .menu-toggle {
  background: #7367f0;
}
.keep-theme .menu.bg-primary.menu-horizontal .menu-item.active > .menu-link:not(.menu-toggle) {
  background: #7367f0;
  color: #776bf0 !important;
}
.keep-theme .menu.bg-primary .menu-inner-shadow {
  background: linear-gradient(#7367f0 41%, rgba(115, 103, 240, 0.11) 95%, rgba(115, 103, 240, 0));
}
.layout-footer-fixed .keep-theme .layout-horizontal .footer.bg-primary {
  background-color: #7367f0 !important;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .footer.bg-primary .footer-container {
  background-color: #7367f0 !important;
}
.keep-theme .form-floating > .form-control:focus ~ label, .keep-theme .form-floating > .form-control:not(:placeholder-shown) ~ label, .keep-theme .form-floating > .form-select ~ label {
  color: #7367f0;
}
.keep-theme .form-floating > .form-control:-webkit-autofill ~ label {
  color: #7367f0;
}
.keep-theme .svg-illustration svg {
  fill: #7367f0;
}
.keep-theme .jstree-default .jstree-wholerow-hovered, .keep-theme .jstree-default .jstree-hovered {
  background: rgba(115, 103, 240, 0.08);
  color: #7367f0;
}
.keep-theme .jstree-default .jstree-wholerow-clicked, .keep-theme .jstree-default .jstree-clicked {
  background: #7367f0;
}
.keep-theme .jstree-default-dark .jstree-wholerow-hovered, .keep-theme .jstree-default-dark .jstree-hovered {
  background: rgba(115, 103, 240, 0.08);
  color: #7367f0;
}
.keep-theme .jstree-default-dark .jstree-wholerow-clicked, .keep-theme .jstree-default-dark .jstree-clicked {
  background: #7367f0;
}
.keep-theme .card.card-border-shadow-primary:hover::after {
  border-bottom-color: #7367f0;
}
html:not([dir=rtl]) .keep-theme .border-primary, html[dir=rtl] .keep-theme .border-primary {
  border-color: #7367f0 !important;
}
.keep-theme a {
  color: #7367f0;
}
.keep-theme .fill-primary {
  fill: #7367f0;
}
.keep-theme .noUi-primary .noUi-base .noUi-connect {
  background: #7367f0 !important;
}
.keep-theme .select2-container--default.select2-container--focus .select2-selection, .keep-theme .select2-container--default.select2-container--open .select2-selection {
  border-color: #7367f0 !important;
}
.keep-theme .select2-primary .select2-container--default .select2-selection--multiple .select2-selection__choice {
  background: rgba(115, 103, 240, 0.16) !important;
  color: #7367f0 !important;
}
.keep-theme .tagify--focus {
  border-color: #7367f0 !important;
}
.keep-theme .tagify__dropdown__item--active {
  background: #7367f0 !important;
}
.keep-theme table.dataTable.dtr-column > tbody > tr > td.control:before, .keep-theme table.dataTable.dtr-column > tbody > tr > th.control:before {
  background-color: #7367f0;
}
.keep-theme .bootstrap-select .dropdown-menu.inner a[aria-selected=true] {
  background: #7367f0 !important;
}
.keep-theme .bootstrap-select .dropdown-toggle.show {
  border-color: #7367f0;
}
.keep-theme .datepicker table tr td.active, .keep-theme .datepicker table tr td.active.highlighted, .keep-theme .datepicker table tr td .focused, .keep-theme .datepicker table tr td span.active, .keep-theme .datepicker table tr td span.active.disabled, .keep-theme .datepicker table tr td.range-start, .keep-theme .datepicker table tr td.range-end {
  background: #7367f0 !important;
}
.keep-theme .datepicker table tr td.range, .keep-theme .datepicker table tr td.range.highlighted, .keep-theme .datepicker table tr td.range.today {
  color: #7367f0 !important;
}
.keep-theme .datepicker table tr td.range.disabled, .keep-theme .datepicker table tr td.range.highlighted.disabled, .keep-theme .datepicker table tr td.range.today.disabled {
  color: rgba(115, 103, 240, 0.5) !important;
}
.keep-theme .datepicker table tr td.today:not(.active) {
  box-shadow: 0 0 0 1px #7367f0 inset;
}
.keep-theme .flatpickr-day.today {
  border-color: #7367f0;
}
.keep-theme .flatpickr-day.inRange, .keep-theme .flatpickr-day.nextMonthDay.inRange, .keep-theme .flatpickr-day.prevMonthDay.inRange, .keep-theme .flatpickr-day.today.inRange, .keep-theme .flatpickr-day.prevMonthDay.today.inRange, .keep-theme .flatpickr-day.nextMonthDay.today.inRange {
  color: #7367f0 !important;
}
.keep-theme .flatpickr-day.selected, .keep-theme .flatpickr-day.selected.inRange, .keep-theme .flatpickr-day.selected:focus, .keep-theme .flatpickr-day.selected:hover, .keep-theme .flatpickr-day.selected.nextMonthDay, .keep-theme .flatpickr-day.selected.prevMonthDay, .keep-theme .flatpickr-day.startRange, .keep-theme .flatpickr-day.startRange.inRange, .keep-theme .flatpickr-day.startRange:focus, .keep-theme .flatpickr-day.startRange:hover, .keep-theme .flatpickr-day.startRange.nextMonthDay, .keep-theme .flatpickr-day.startRange.prevMonthDay, .keep-theme .flatpickr-day.endRange, .keep-theme .flatpickr-day.endRange.inRange, .keep-theme .flatpickr-day.endRange:focus, .keep-theme .flatpickr-day.endRange:hover, .keep-theme .flatpickr-day.endRange.nextMonthDay, .keep-theme .flatpickr-day.endRange.prevMonthDay, .keep-theme .flatpickr-day.week.selected {
  background: #7367f0 !important;
  border-color: #7367f0 !important;
}
.keep-theme .daterangepicker td.active:not(.off) {
  background: #7367f0 !important;
}
.keep-theme .daterangepicker .start-date:not(.end-date):not(.off), .keep-theme .daterangepicker .end-date:not(.start-date):not(.off) {
  background-color: #7367f0;
}
.keep-theme .daterangepicker .start-date:not(.end-date):not(.off):hover, .keep-theme .daterangepicker .end-date:not(.start-date):not(.off):hover {
  background-color: #7367f0 !important;
}
.keep-theme .daterangepicker .input-mini.active {
  border-color: #7367f0 !important;
}
.keep-theme .daterangepicker td.in-range:not(.start-date):not(.end-date):not(.off) {
  color: #7367f0 !important;
}
.keep-theme .ranges li.active {
  background-color: #7367f0 !important;
}
.keep-theme li.ui-timepicker-selected, .keep-theme .ui-timepicker-list .ui-timepicker-selected:hover {
  background: #7367f0 !important;
}
.keep-theme .ql-snow.ql-toolbar button:hover, .keep-theme .ql-snow.ql-toolbar button:focus, .keep-theme .ql-snow.ql-toolbar button.ql-active, .keep-theme .ql-snow.ql-toolbar .ql-picker-label:hover, .keep-theme .ql-snow.ql-toolbar .ql-picker-label.ql-active, .keep-theme .ql-snow.ql-toolbar .ql-picker-item:hover, .keep-theme .ql-snow.ql-toolbar .ql-picker-item.ql-selected, .keep-theme .ql-snow .ql-toolbar button:hover, .keep-theme .ql-snow .ql-toolbar button:focus, .keep-theme .ql-snow .ql-toolbar button.ql-active, .keep-theme .ql-snow .ql-toolbar .ql-picker-label:hover, .keep-theme .ql-snow .ql-toolbar .ql-picker-label.ql-active, .keep-theme .ql-snow .ql-toolbar .ql-picker-item:hover, .keep-theme .ql-snow .ql-toolbar .ql-picker-item.ql-selected {
  color: #7367f0 !important;
}
.keep-theme .ql-snow.ql-toolbar button:hover .ql-fill, .keep-theme .ql-snow.ql-toolbar button:focus .ql-fill, .keep-theme .ql-snow.ql-toolbar button.ql-active .ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-label:hover .ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-item:hover .ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-fill, .keep-theme .ql-snow.ql-toolbar button:hover .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar button:focus .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar button.ql-active .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke.ql-fill, .keep-theme .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar button:hover .ql-fill, .keep-theme .ql-snow .ql-toolbar button:focus .ql-fill, .keep-theme .ql-snow .ql-toolbar button.ql-active .ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-label:hover .ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-item:hover .ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-fill, .keep-theme .ql-snow .ql-toolbar button:hover .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar button:focus .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar button.ql-active .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke.ql-fill, .keep-theme .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke.ql-fill {
  fill: #7367f0 !important;
}
.keep-theme .ql-snow.ql-toolbar button:hover .ql-stroke, .keep-theme .ql-snow.ql-toolbar button:focus .ql-stroke, .keep-theme .ql-snow.ql-toolbar button.ql-active .ql-stroke, .keep-theme .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke, .keep-theme .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke, .keep-theme .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke, .keep-theme .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke, .keep-theme .ql-snow.ql-toolbar button:hover .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar button:focus .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar button.ql-active .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar .ql-picker-item:hover .ql-stroke-miter, .keep-theme .ql-snow.ql-toolbar .ql-picker-item.ql-selected .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar button:hover .ql-stroke, .keep-theme .ql-snow .ql-toolbar button:focus .ql-stroke, .keep-theme .ql-snow .ql-toolbar button.ql-active .ql-stroke, .keep-theme .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke, .keep-theme .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke, .keep-theme .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke, .keep-theme .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke, .keep-theme .ql-snow .ql-toolbar button:hover .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar button:focus .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar button.ql-active .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar .ql-picker-label:hover .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar .ql-picker-label.ql-active .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar .ql-picker-item:hover .ql-stroke-miter, .keep-theme .ql-snow .ql-toolbar .ql-picker-item.ql-selected .ql-stroke-miter {
  stroke: #7367f0 !important;
}
.keep-theme .tt-suggestion:active, .keep-theme .tt-cursor {
  background: #7367f0 !important;
}
.keep-theme .dropzone.dz-drag-hover {
  border-color: #7367f0 !important;
}
.keep-theme .swiper-pagination-bullet.swiper-pagination-bullet-active, .keep-theme .swiper-pagination.swiper-pagination-progressbar .swiper-pagination-progressbar-fill {
  background: #7367f0 !important;
}
.keep-theme .sk-primary.sk-plane, .keep-theme .sk-primary .sk-chase-dot:before, .keep-theme .sk-primary .sk-bounce-dot, .keep-theme .sk-primary .sk-wave-rect, .keep-theme .sk-primary.sk-pulse, .keep-theme .sk-primary .sk-swing-dot, .keep-theme .sk-primary .sk-circle-dot:before, .keep-theme .sk-primary .sk-circle-fade-dot:before, .keep-theme .sk-primary .sk-grid-cube, .keep-theme .sk-primary .sk-fold-cube:before {
  background-color: #7367f0;
}
.keep-theme .plyr input[type=range]::-ms-fill-lower {
  background: #7367f0 !important;
}
.keep-theme .plyr input[type=range]:active::-webkit-slider-thumb {
  background: #7367f0 !important;
}
.keep-theme .plyr input[type=range]:active::-moz-range-thumb {
  background: #7367f0 !important;
}
.keep-theme .plyr input[type=range]:active::-ms-thumb {
  background: #7367f0 !important;
}
.keep-theme .plyr--video .plyr__control.plyr__control--overlaid, .keep-theme .plyr--video .plyr__controls button.tab-focus:focus, .keep-theme .plyr--video .plyr__control[aria-expanded=true], .keep-theme .plyr--video .plyr__controls button:hover {
  background: #7367f0 !important;
}
.keep-theme .plyr--audio .plyr__controls button.tab-focus:focus, .keep-theme .plyr--audio .plyr__control[aria-expanded=true], .keep-theme .plyr--audio .plyr__controls button:hover {
  background: #7367f0 !important;
}
.keep-theme .plyr__play-large {
  background: #7367f0 !important;
}
.keep-theme .plyr__progress--played, .keep-theme .plyr__volume--display {
  color: #7367f0 !important;
}
.keep-theme .plyr--full-ui input[type=range] {
  color: #7367f0 !important;
}
.keep-theme .plyr__menu__container .plyr__control[role=menuitemradio][aria-checked=true]::before {
  background: #7367f0 !important;
}
.keep-theme .fc .fc-event-primary:not(.fc-list-event) {
  background-color: #eae8fd !important;
  color: #7367f0 !important;
}
.keep-theme .fc .fc-event-primary.fc-list-event .fc-list-event-dot {
  border-color: #7367f0 !important;
}
.keep-theme .fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button) {
  background-color: rgba(115, 103, 240, 0.16) !important;
  color: #7367f0;
}
.keep-theme .fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button).fc-button-active, .keep-theme .fc .fc-button-primary:not(.fc-prev-button):not(.fc-next-button):hover {
  background-color: rgba(115, 103, 240, 0.24) !important;
  color: #7367f0;
}
.keep-theme .swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step, .keep-theme .swal2-progress-steps[class] .swal2-progress-step-line, .keep-theme .swal2-progress-steps[class] .swal2-active-progress-step, .keep-theme .swal2-progress-steps[class] .swal2-progress-step {
  background: #7367f0;
}
.keep-theme .swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step ~ .swal2-progress-step, .keep-theme .swal2-progress-steps[class] .swal2-progress-step.swal2-active-progress-step ~ .swal2-progress-step-line {
  background: #eae8fd;
}
.keep-theme .pcr-app .pcr-type.active, .keep-theme .pcr-app .pcr-save {
  background: #7367f0 !important;
}
.keep-theme .icon-card.active {
  outline: 1px solid #7367f0;
}
.keep-theme .icon-card.active i, .keep-theme .icon-card.active svg {
  color: #7367f0;
}
.keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary {
  background-color: #7367f0;
  border-color: #7367f0;
}
.keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary:hover {
  background-color: #685dd8 !important;
  border-color: #685dd8 !important;
}
.keep-theme .btn-check:focus + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary:focus, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary.focus {
  background-color: #685dd8;
  border-color: #685dd8;
}
.keep-theme .btn-check:checked + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .keep-theme .btn-check:active + .shepherd-element .shepherd-button:not(:disabled).btn-primary, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary:active, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary.active, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary.show.dropdown-toggle, .keep-theme .show > .shepherd-element .shepherd-button:not(:disabled).btn-primary.dropdown-toggle {
  background-color: #685dd8 !important;
  border-color: #685dd8 !important;
}
.keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary.disabled, .keep-theme .shepherd-element .shepherd-button:not(:disabled).btn-primary:disabled {
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
.keep-theme .shepherd-element .btn-group .shepherd-button:not(:disabled).btn-primary, .keep-theme .shepherd-element .input-group .shepherd-button:not(:disabled).btn-primary {
  border-right: var(--bs-border-width) solid #685dd8;
  border-left: var(--bs-border-width) solid #685dd8;
}
.keep-theme .shepherd-element .btn-group-vertical .shepherd-button:not(:disabled).btn-primary {
  border-top-color: #685dd8;
  border-bottom-color: #685dd8;
}
.keep-theme .bs-stepper .step.active .bs-stepper-circle {
  background-color: #7367f0;
}
.keep-theme .bs-stepper .step.active .bs-stepper-icon svg {
  fill: #7367f0 !important;
}
.keep-theme .bs-stepper .step.active .bs-stepper-icon i, .keep-theme .bs-stepper .step.active .bs-stepper-label {
  color: #7367f0 !important;
}
.keep-theme .bs-stepper .step.crossed .step-trigger .bs-stepper-icon svg {
  fill: #7367f0 !important;
}
.keep-theme .bs-stepper .step.crossed .step-trigger .bs-stepper-icon i {
  color: #7367f0 !important;
}
.keep-theme .bs-stepper.wizard-icons .step.crossed .bs-stepper-label {
  color: #7367f0 !important;
}
.keep-theme .bs-stepper.wizard-icons .step.crossed + .line i {
  color: #7367f0;
}
.keep-theme .app-chat .sidebar-body .chat-contact-list li.active {
  background: linear-gradient(72.47deg, #7367f0 22.16%, rgba(115, 103, 240, 0.7) 76.47%);
}
[dir=rtl] .keep-theme .app-chat .sidebar-body .chat-contact-list li.active {
  background: linear-gradient(72.47deg, rgba(115, 103, 240, 0.7) 22.16%, #7367f0 76.47%) !important;
}
.keep-theme .app-chat .app-chat-history .chat-history .chat-message.chat-message-right .chat-message-text {
  background-color: #7367f0 !important;
}
.keep-theme .navbar.landing-navbar .navbar-nav .show > .nav-link, .keep-theme .navbar.landing-navbar .navbar-nav .active > .nav-link, .keep-theme .navbar.landing-navbar .navbar-nav .nav-link.show, .keep-theme .navbar.landing-navbar .navbar-nav .nav-link.active, .keep-theme .navbar.landing-navbar .navbar-nav .nav-link:hover {
  color: #7367f0 !important;
}
.keep-theme .landing-features .features-icon-wrapper .features-icon-box .features-icon {
  border: 2px solid rgba(115, 103, 240, 0.2);
}
.keep-theme .landing-features .features-icon-wrapper .features-icon-box:hover .features-icon {
  background-color: rgba(115, 103, 240, 0.05);
}
.keep-theme .bg-navbar-theme {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .navbar-brand, .keep-theme .bg-navbar-theme .navbar-brand a {
  color: #5d596c;
}
.keep-theme .bg-navbar-theme .navbar-brand:hover, .keep-theme .bg-navbar-theme .navbar-brand:focus, .keep-theme .bg-navbar-theme .navbar-brand a:hover, .keep-theme .bg-navbar-theme .navbar-brand a:focus {
  color: #5d596c;
}
.keep-theme .bg-navbar-theme .navbar-search-wrapper .navbar-search-icon, .keep-theme .bg-navbar-theme .navbar-search-wrapper .search-input {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .search-input-wrapper .search-input, .keep-theme .bg-navbar-theme .search-input-wrapper .search-toggler {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .navbar-nav > .nav-link, .keep-theme .bg-navbar-theme .navbar-nav > .nav-item > .nav-link, .keep-theme .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .navbar-nav > .nav-link:hover, .keep-theme .bg-navbar-theme .navbar-nav > .nav-link:focus, .keep-theme .bg-navbar-theme .navbar-nav > .nav-item > .nav-link:hover, .keep-theme .bg-navbar-theme .navbar-nav > .nav-item > .nav-link:focus, .keep-theme .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link:hover, .keep-theme .bg-navbar-theme .navbar-nav > .nav > .nav-item > .nav-link:focus {
  color: #5d596c;
}
.keep-theme .bg-navbar-theme .navbar-nav .show > .nav-link, .keep-theme .bg-navbar-theme .navbar-nav .active > .nav-link, .keep-theme .bg-navbar-theme .navbar-nav .nav-link.show, .keep-theme .bg-navbar-theme .navbar-nav .nav-link.active {
  color: #5d596c;
}
.keep-theme .bg-navbar-theme .navbar-toggler {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .navbar-text {
  color: #6f6b7d;
}
.keep-theme .bg-navbar-theme .navbar-text a {
  color: #5d596c;
}
.keep-theme .bg-navbar-theme .navbar-text a:hover, .keep-theme .bg-navbar-theme .navbar-text a:focus {
  color: #5d596c;
}
.keep-theme .bg-menu-theme {
  color: #6f6b7d;
}
.keep-theme .bg-menu-theme .menu-link, .keep-theme .bg-menu-theme .menu-horizontal-prev, .keep-theme .bg-menu-theme .menu-horizontal-next {
  color: #6f6b7d;
}
.keep-theme .bg-menu-theme .menu-link:hover, .keep-theme .bg-menu-theme .menu-link:focus, .keep-theme .bg-menu-theme .menu-horizontal-prev:hover, .keep-theme .bg-menu-theme .menu-horizontal-prev:focus, .keep-theme .bg-menu-theme .menu-horizontal-next:hover, .keep-theme .bg-menu-theme .menu-horizontal-next:focus {
  color: #5d596c;
}
.keep-theme .bg-menu-theme .menu-link.active, .keep-theme .bg-menu-theme .menu-horizontal-prev.active, .keep-theme .bg-menu-theme .menu-horizontal-next.active {
  color: #5d596c;
}
.keep-theme .bg-menu-theme .menu-item.open:not(.menu-item-closing) > .menu-toggle, .keep-theme .bg-menu-theme .menu-item.active > .menu-link {
  color: #5d596c;
}
.keep-theme .bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, #54BAB9 22.16%, #54BAB9 76.47%);
}
[dir=rtl] .keep-theme .bg-menu-theme.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
  background: linear-gradient(72.47deg, rgba(115, 103, 240, 0.7) 22.16%, #7367f0 76.47%) !important;
}
.keep-theme .bg-menu-theme.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, #7367f0 22.16%, rgba(115, 103, 240, 0.7) 76.47%);
  box-shadow: 0px 2px 6px 0px rgba(115, 103, 240, 0.48);
}
[dir=rtl] .keep-theme .bg-menu-theme.menu-horizontal .menu-inner > .menu-item.active > .menu-link.menu-toggle {
  background: linear-gradient(72.47deg, rgba(115, 103, 240, 0.7) 22.16%, #7367f0 76.47%);
  box-shadow: 0px 2px 6px 0px rgba(115, 103, 240, 0.48);
}
.keep-theme .bg-menu-theme.menu-horizontal .menu-item.active > .menu-link:not(.menu-toggle) {
  color: #7367f0 !important;
}
.keep-theme .bg-menu-theme .menu-text {
  color: #5d596c;
}
.keep-theme .bg-menu-theme .menu-header {
  color: #93909e;
}
.layout-footer-fixed .keep-theme .layout-horizontal .bg-footer-theme {
  color: #6f6b7d;
}
.layout-footer-fixed .keep-theme .layout-wrapper:not(.layout-horizontal) .bg-footer-theme .footer-container {
  color: #6f6b7d;
}
.keep-theme .bg-footer-theme .footer-link {
  color: #6f6b7d;
}
.keep-theme .bg-footer-theme .footer-link:hover, .keep-theme .bg-footer-theme .footer-link:focus {
  color: #5d596c;
}
.keep-theme .bg-footer-theme .footer-text {
  color: #5d596c;
}
.keep-theme .bg-footer-theme .show > .footer-link, .keep-theme .bg-footer-theme .active > .footer-link, .keep-theme .bg-footer-theme .footer-link.show, .keep-theme .bg-footer-theme .footer-link.active {
  color: #5d596c;
}
</style>
@endverbatim
