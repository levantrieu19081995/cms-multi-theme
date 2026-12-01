<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('create_docs_menu_modal');
    const titleInput = modal.querySelector('input[name="title"]');
    const errorDiv = modal.querySelector('#title-error-docs');
    const saveBtn = modal.querySelector('.create_menu_item[data-form="create_docs_menu_modal"]');

    if (titleInput && errorDiv && saveBtn) {
        titleInput.addEventListener('input', function () {
            const maxLength = 255;
            const currentLength = titleInput.value.length;

            if (currentLength > maxLength) {
                errorDiv.innerText = @json(__('Không được vượt quá :max ký tự. Đã nhập :count ký tự.')).replace(':max', maxLength).replace(':count', currentLength);
                errorDiv.style.display = 'block';
                saveBtn.disabled = true;
            } else {
                errorDiv.innerText = '';
                errorDiv.style.display = 'none';
                saveBtn.disabled = false;
            }
        });

        saveBtn.addEventListener('click', function (e) {
            const currentLength = titleInput.value.length;
            const maxLength = 255;

            if (currentLength > maxLength) {
                e.preventDefault();
                errorDiv.innerText = @json(__('Không được vượt quá :max ký tự. Đã nhập :count ký tự.')).replace(':max', maxLength).replace(':count', currentLength);
                errorDiv.style.display = 'block';
            }
        });
    }
});
</script>


<div id="modal-div">
    <div class="modal fade" id="create_docs_menu_modal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><span class="action-mode">{{ __('Thêm') }}</span> {{ __('nhóm văn bản') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-6 mt-2">
                            <div class="form-floating form-floating-outline">
                                <input type="hidden" name="url" value="/">
                                <input type="hidden" name="id">
                                <input type="hidden" name="type">
                                <input type="text" class="form-control" placeholder="{{ __('Văn bản hiển thị') }}"
                                    name="title">
                                <label>{{ __('Văn bản hiển thị') }}</label>
                            </div>
                            <div id="title-error-docs" class="text-danger mt-1" style="display: none;"></div>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col mb-6 mt-2">
                            <div class="form-floating form-floating-outline">
                                <select name="ref_id" class="form-control">
                                    @foreach ($listNhomVanBan as $nhomVanBan)
                                        <option value="{{ $nhomVanBan->nvb_id }}">{{ $nhomVanBan->nvb_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label>{{ __('Nhóm văn bản') }}</label>
                            </div>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col mb-6 mt-2">
                            <div class="form-floating form-floating-outline">
                                <select class="form-control" name="target">
                                    <option value="_self">{{ __('Cửa sổ hiện tại') }}</option>
                                    <option value="_blank">{{ __('Cửa sổ mới') }}</option>
                                </select>
                                <label>{{ __('Mở tại') }}</label>
                            </div>
                        </div>
                    </div>
                    @include('pages.menu.partials.icon-picker')
                    @include('pages.menu.partials.english-fields', ['withUrl' => false])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary waves-effect"
                        data-bs-dismiss="modal">{{ __('Hủy') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light create_menu_item"
                        data-form="create_docs_menu_modal">{{ __('Lưu') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
