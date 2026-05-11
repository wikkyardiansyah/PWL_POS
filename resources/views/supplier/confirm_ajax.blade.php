<div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Konfirmasi Hapus</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            @empty($supplier)
                <div class="alert alert-danger">Data supplier tidak ditemukan.</div>
            @else
                <p>Apakah Anda yakin ingin menghapus supplier <strong>{{ $supplier->supplier_nama }}</strong>?</p>
            @endempty
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            @if(!empty($supplier))
                <button type="button" class="btn btn-danger" onclick="deleteAction('{{ url('supplier/' . $supplier->supplier_id . '/delete_ajax') }}')">Hapus</button>
            @endif
        </div>
    </div>
</div>
