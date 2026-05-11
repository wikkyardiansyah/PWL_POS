<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Detail Supplier</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            @empty($supplier)
                <div class="alert alert-danger">Data supplier tidak ditemukan.</div>
            @else
                <table class="table table-sm">
                    <tr>
                        <th style="width: 30%">ID</th>
                        <td>: {{ $supplier->supplier_id }}</td>
                    </tr>
                    <tr>
                        <th>Kode Supplier</th>
                        <td>: {{ $supplier->supplier_kode }}</td>
                    </tr>
                    <tr>
                        <th>Nama Supplier</th>
                        <td>: {{ $supplier->supplier_nama }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $supplier->supplier_alamat }}</td>
                    </tr>
                </table>
            @endempty
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal">Tutup</button>
        </div>
    </div>
</div>
