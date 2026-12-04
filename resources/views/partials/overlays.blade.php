{{-- Shared detail panel + confirm modal (filled by fx-table.js) --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="fxDetail" aria-labelledby="fxDetailTitle">
 <div class="offcanvas-header"><div><h2 class="fs-5 m-0" id="fxDetailTitle"></h2><small class="text-2" id="fxDetailSub"></small></div><button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
 <div class="offcanvas-body" id="fxDetailBody"></div><div class="offcanvas-footer" id="fxDetailFoot"></div>
</div>
<div class="modal fade" id="fxConfirm" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content">
 <div class="modal-body p-4"><span class="eyebrow">Confirm action</span><p class="mt-2 mb-0" id="fxConfirmText"></p><p class="text-2 small mt-2 mb-0"><i class="fa-solid fa-flask me-1"></i>Demo: confirming only shows a notification.</p></div>
 <div class="modal-footer border-0"><button class="btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn-fx" id="fxConfirmOk">Confirm</button></div>
</div></div></div>
