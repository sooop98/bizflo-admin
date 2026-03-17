// 승인 대기 사용자 목록 - 승인, 거절 버튼 이벤트
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // 전역 로딩 스피너 (.loading.active 로 표시)
    const loadingEl = document.getElementById('loading') || document.querySelector('.loading');
    const showLoading = () => { if (loadingEl) loadingEl.classList.add('active'); };
    const hideLoading = () => { if (loadingEl) loadingEl.classList.remove('active'); };

    const afterApprovalRedirect = `${baseUrl}/user/user_list`;

    // =======================================================
    // 승인 버튼 클릭
    // =======================================================
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.approve-btn');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        const userId = btn.dataset.userId;
        const username = btn.dataset.username;

        // 승인 성공 모달 먼저 표시
        const successMsgEl = document.querySelector('.msgSuccessArea');
        if (successMsgEl) {
            successMsgEl.innerHTML = `사용자 "<strong>${username}</strong>"의 회원가입이 승인되었습니다.`;
        }
        $('#modalApprovalSuccess').modal('show');

        // 모달 닫히면 사용자 목록으로 이동
        $('#modalApprovalSuccess').off('hidden.bs.modal').one('hidden.bs.modal', function () {
            window.location.href = afterApprovalRedirect;
        });

        // 승인 API 호출
        fetch(`${baseUrl}/user/approve/${userId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({})
        })
            .then(res => res.json())
            .then(data => {
                if (data.status !== 'success') {
                    $('#modalApprovalSuccess').modal('hide');
                    alert('승인 처리 중 오류가 발생했습니다.\n\n' + (data.message || ''));
                }
            })
            .catch(err => {
                $('#modalApprovalSuccess').modal('hide');
                console.error('승인 요청 실패:', err);
                alert('서버 오류가 발생했습니다.');
            });
    });

    // =======================================================
    // 거절 버튼 클릭 → 사유 입력 모달
    // =======================================================
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.reject-btn');
        if (!btn) return;

        e.preventDefault();
        e.stopPropagation();

        const userId = btn.dataset.userId;
        const username = btn.dataset.username;

        $('#rejectUserId').val(userId);
        $('#rejectUsernameHidden').val(username);
        $('#rejectUsernameLabel').text(`"${username}"`);
        $('#reject-reason').val('');
        $('#rejectReasonModal').modal('show');
    });

    // =======================================================
    // 거절 사유 제출
    // 흐름: 입력 모달 닫기 → 스피너 ON → 요청 → 스피너 OFF → 성공 모달 → 닫히면 새로고침
    // =======================================================
    const rejectSubmitBtn = document.getElementById('submit-reject-btn');
    if (rejectSubmitBtn) {
        rejectSubmitBtn.addEventListener('click', function () {
            const userId = document.getElementById('rejectUserId').value;
            const username = document.getElementById('rejectUsernameHidden').value;
            const reason = document.getElementById('reject-reason').value.trim();

            if (!reason) {
                $('#rejectReasonModal').modal('hide');
                setTimeout(() => { $('#modalRejectReasonEmpty').modal('show'); }, 200);
                return;
            }

            // 1) 입력 모달 닫기
            $('#rejectReasonModal').modal('hide');

            // 2) 스피너 ON
            showLoading();

            // 3) 서버 요청 (이메일 발송 포함)
            fetch(`${baseUrl}/user/reject/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ reason })
            })
                .then(async (res) => {
                    let data = {};
                    try { data = await res.json(); } catch (_) { }

                    // 4) 스피너 OFF
                    hideLoading();

                    // 컨트롤러 기준: {status: 'success'|'error'}
                    const statusVal = (data?.status || '').toString().trim().toLowerCase();
                    const isSuccess = res.ok && (statusVal === 'success');

                    if (isSuccess) {
                        const msg = `사용자 "<strong>${username}</strong>"의 회원가입이 거절되었습니다.<br>사유: ${reason}`;
                        const area = document.querySelector('.msgRejectSuccessArea');
                        if (area) area.innerHTML = msg;

                        // 5) 성공 모달 → 닫히면 새로고침
                        $('#modalRejectSuccess').modal('show');
                        $('#modalRejectSuccess').off('hidden.bs.modal').one('hidden.bs.modal', function () {
                            location.reload();
                        });
                    } else {
                        alert('거절 처리 중 오류가 발생했습니다.\n\n' + (data.message || ''));
                        // 재시도 편의: 방금 사유 복원 후 모달 다시 열기
                        $('#reject-reason').val(reason);
                        $('#rejectReasonModal').modal('show');
                    }
                })
                .catch((err) => {
                    hideLoading();
                    console.error('거절 요청 실패:', err);
                    alert('서버 오류가 발생했습니다.');
                    // 재시도 편의: 방금 사유 복원 후 모달 다시 열기
                    $('#reject-reason').val(reason);
                    $('#rejectReasonModal').modal('show');
                });
        });
    }
});