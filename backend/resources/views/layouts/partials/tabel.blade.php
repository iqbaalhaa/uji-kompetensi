{{-- Tabel dengan cari/urut/halaman. table[data-tabel] diinisialisasi otomatis; tabel hasil fetch memakai buatTabel(). --}}
@push('styles')
  <style>
    .datatable-top, .datatable-bottom { display: flex; flex-wrap: wrap; gap: .5rem; justify-content: space-between; align-items: center; padding: .5rem 0; }
    .datatable-container { overflow-x: auto; }
    .datatable-input, .datatable-selector { border: 1px solid #d9d9d9; border-radius: 6px; padding: .35rem .6rem; max-width: 100%; }
    .datatable-sorter { background: none; border: 0; padding: 0; font: inherit; color: inherit; text-transform: inherit; }
    .datatable-ascending .datatable-sorter::after { content: " \2191"; }
    .datatable-descending .datatable-sorter::after { content: " \2193"; }
    .datatable-pagination-list { display: flex; flex-wrap: wrap; gap: .25rem; list-style: none; margin: 0; padding: 0; }
    .datatable-pagination-list-item-link { display: block; min-width: 2.25rem; text-align: center; background: none; border: 1px solid #d9d9d9; border-radius: 6px; padding: .35rem .6rem; color: inherit; cursor: pointer; }
    .datatable-active .datatable-pagination-list-item-link { background: var(--bs-primary); border-color: var(--bs-primary); color: #fff; }
    .datatable-hidden { visibility: hidden; }
  </style>
@endpush

@push('scripts')
  <script src="{{ asset('template/assets/js/plugins/simple-datatables.js') }}"></script>
  <script>
    // Kolom terakhir selalu kolom aksi: tidak diurutkan dan tidak dicari.
    window.buatTabel = (tabel) => new simpleDatatables.DataTable(tabel, {
      perPage: 10,
      perPageSelect: [10, 25, 50],
      columns: [{ select: tabel.tHead.rows[0].cells.length - 1, sortable: false, searchable: false }],
      labels: {
        placeholder: 'Cari...',
        searchTitle: 'Cari di tabel',
        perPage: 'baris per halaman',
        noRows: 'Tidak ada data.',
        noResults: 'Tidak ada data yang cocok.',
        info: 'Menampilkan {start}–{end} dari {rows} data',
      },
    });
    document.querySelectorAll('table[data-tabel]').forEach(window.buatTabel);

    // Delegasi: baris tabel dirender ulang oleh pustaka, jadi listener tidak dipasang per form.
    document.addEventListener('submit', (e) => {
      const form = e.target.closest('form[data-konfirmasi]');
      if (form && !window.confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
  </script>
@endpush
