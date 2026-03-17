// 사용자 목록(user_list) 활성/비활성 토글 (이벤트 위임 + CSRF 토큰 갱신 대응)

// 메타에서 CSRF 토큰 읽기
let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
const toggleEndpoint = '/user/update-active-status';

function updateCsrf(nextToken) {
    if (!nextToken) return;
    csrfToken = nextToken;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) meta.setAttribute('content', nextToken);
}

function setLabelUI(labelEl, status) {
    if (!labelEl) return;
    if (status === '1') {
        labelEl.textContent = '활성';
        labelEl.classList.remove('btn-danger');
        labelEl.classList.add('btn-primary');
    } else {
        labelEl.textContent = '비활성';
        labelEl.classList.remove('btn-primary');
        labelEl.classList.add('btn-danger');
    }
    labelEl.dataset.status = status; // (옵션) 디버깅/검사용
}

function setToggleUI(toggleEl, status) {
    toggleEl.dataset.status = status;
    toggleEl.classList.toggle('active', status === '1');
    toggleEl.classList.toggle('pasive', status === '0'); // 있으면 사용, 없어도 무방
}

document.addEventListener('click', async function (e) {
    const toggle = e.target.closest('.toggle-user');
    if (!toggle) return;

    if (toggle.dataset.loading === '1') return;
    toggle.dataset.loading = '1';

    const userId = toggle.dataset.userId;
    const currentStatus = toggle.dataset.status;     // '1' | '0'
    const nextStatus = currentStatus === '1' ? '0' : '1';

    // 같은 행의 상태 라벨을 행 스코프로 안전하게 찾음
    const row = toggle.closest('tr');
    const label = row?.querySelector('[data-state-label]');

    // 1) 낙관적 UI
    setToggleUI(toggle, nextStatus);
    setLabelUI(label, nextStatus);

    try {
        const res = await fetch(toggleEndpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                user_id: userId,
                active_status: nextStatus
            })
        });

        const data = await res.json();

        // 백엔드 키 이름이 csrfHash인 경우도 대응
        updateCsrf(data.csrfToken || data.csrfHash);

        if (!res.ok || data.status !== 'success') {
            throw new Error(data.message || '변경 실패');
        }

        // 서버 확정값으로 한 번 더 맞춤(안정성)
        setToggleUI(toggle, data.activeStatus ?? nextStatus);
        setLabelUI(label, data.activeStatus ?? nextStatus);

    } catch (err) {
        // 2) 실패 → 롤백
        setToggleUI(toggle, currentStatus);
        setLabelUI(label, currentStatus);
        alert(err.message || '서버 오류가 발생했습니다.');
    } finally {
        toggle.dataset.loading = '0';
    }
});