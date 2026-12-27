import $ from 'jquery';

// jQuery harus tersedia global sebelum plugin UMD (DataTables, Select2, Toastr) dievaluasi.
window.$ = window.jQuery = $;

export default $;
