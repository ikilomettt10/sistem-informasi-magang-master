<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="myModalLabel">Modal Heading</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="myFormulir" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="key">Key</label>
                        <input type="text" name="key" id="key" class="form-control" disabled autocomplete="off">
                    </div>
                    <div class="mb-3" id="general-field">
                        <label for="value">Value <span class="text-danger" id="value-required-mark">*</span></label>
                        <input type="text" name="value" id="value" autocomplete="off" class="form-control">
                        <small class="text-muted" id="value-help"></small>
                    </div>
                    <div class="mb-3" id="file-field" style="display: none;">
                        <label for="setting-file">File</label>
                        <input type="file" name="file" id="setting-file" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti file.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
