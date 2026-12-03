<!-- Modal Drag/Drop -->
<div class="modal fade" id="modals-dragDrop">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    @lang('global.button.drag_drop')
                    <span class="font-weight-light">@lang('gallery.file.name')</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal"
                    aria-label="Close"><i class="fi fi-rr-cross-small"></i></button>
            </div>
            <div class="modal-body">
                <div class="dropzone needsclick" id="dropzone-upload">
                    <div class="dz-message needsclick">
                        @lang('global.label.dropzone.drop_image')
                        <span class="note needsclick">
                            @lang('global.label.dropzone.upload_up_to') <br>
                            (
                                @lang('global.label.allowed') : <strong>{{ Str::upper(config('cmsConfig.system.file.gallery.mimes_image')) }}</strong>.
                                @lang('global.label.pixel') : <strong>{{ config('cmsConfig.system.file.gallery.pixel') }}</strong>.
                                @lang('global.label.max_size') : <strong id="size_image"></strong>
                            )
                        </span>
                    </div>
                    <div class="fallback">
                        <input name="file" type="file" multiple>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>