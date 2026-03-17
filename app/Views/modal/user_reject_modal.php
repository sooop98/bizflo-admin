<!-- 거절 사유 입력 모달 -->
<div id="rejectReasonModal" class="modal fade">
    <input type="hidden" id="rejectUsernameHidden" />
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content bd-0 tx-14">
            <div class="modal-header pd-y-20 pd-x-25">
                <h6 class="tx-14 mg-b-0 tx-medium">회원가입 거절 사유 입력</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body pd-25">
                <p>사용자 <strong id="rejectUsernameLabel"></strong> 님의 가입을 거절하는 사유를 입력해주세요.</p>
                <textarea id="reject-reason" class="form-control" rows="4"
                    placeholder="예: 필수 정보 누락, 중복 계정 등"></textarea>
                <input type="hidden" id="rejectUserId" />
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" id="submit-reject-btn" class="btn btn-danger">거절</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">취소</button>
            </div>
        </div>
    </div>
</div>