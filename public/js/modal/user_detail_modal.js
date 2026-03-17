document.addEventListener('DOMContentLoaded', function () {
	const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';

	// 상세/수정 버튼 클릭 → 먼저 데이터 로드 → 성공하면 모달 열기
	document.addEventListener('click', async function (e) {
		const btn = e.target.closest('.openUserDetailBtn');
		if (!btn) return;

		const userId = btn.dataset.userId;
		const modalBody = document.getElementById('userDetailContent');
		if (!userId || !modalBody) return;

		if (btn.dataset.busy === '1') return;
		btn.dataset.busy = '1';

		try {
			const res = await fetch(`${baseUrl}/user/detail/${encodeURIComponent(userId)}`, {
				headers: { 'X-Requested-With': 'XMLHttpRequest' }
			});
			if (!res.ok) throw new Error(`HTTP ${res.status}`);
			const html = await res.text();

			modalBody.innerHTML = html;
			$('#userDetailModal').modal('show');

			attachSaveHandler();
			attachCloseHandler();
		} catch (err) {
			console.error('[user_detail] load error:', err);
		} finally {
			btn.dataset.busy = '0';
		}
	});

	// 저장 버튼 처리 (성공/실패 모달 모두 노출)
	function attachSaveHandler() {
		const form = document.getElementById('userEditForm');
		if (!form) return;

		const submitBtn = form.querySelector('button[type="submit"]');

		form.addEventListener('submit', async function (e) {
			e.preventDefault();
			if (submitBtn) submitBtn.disabled = true;

			try {
				const formData = new FormData(form);
				const res = await fetch(`${baseUrl}/user/update`, {
					method: 'POST',
					headers: { 'X-Requested-With': 'XMLHttpRequest' },
					body: formData
				});
				const data = await res.json();

				if (data.status === 'success') {
					const msg = data.message || '정보가 저장되었습니다.';
					document.querySelectorAll('.msgSuccessArea').forEach(el => (el.textContent = msg));

					$('#userDetailModal').modal('hide');
					setTimeout(() => { $('#modalUserDetailSuccess').modal('show'); }, 150);
					$('#modalUserDetailSuccess')
						.off('hidden.bs.modal')
						.on('hidden.bs.modal', () => { location.reload(); });
				} else {
					const errMsg = data.message || '정보 저장에 실패했습니다.';
					document.querySelectorAll('.msgErrorArea').forEach(el => (el.textContent = '정보 저장에 실패했습니다.'));
					document.querySelectorAll('.msgErrorDetailArea').forEach(el => (el.textContent = errMsg));
					$('#modalUserDetailError').modal('show');
				}
			} catch (err) {
				console.error('[user_detail] update exception:', err);
				const errMsg = '정보 저장에 실패했습니다.';
				document.querySelectorAll('.msgErrorArea').forEach(el => (el.textContent = '정보 저장에 실패했습니다.'));
				document.querySelectorAll('.msgErrorDetailArea').forEach(el => (el.textContent = errMsg));
				$('#modalUserDetailError').modal('show');
			} finally {
				if (submitBtn) submitBtn.disabled = false;
			}
		});
	}

	// 닫기 버튼 처리
	function attachCloseHandler() {
		const closeBtn = document.querySelector('#userDetailModal .btn-close-modal');
		if (!closeBtn) return;
		closeBtn.addEventListener('click', function () {
			$('#userDetailModal').modal('hide');
		});
	}
});

document.addEventListener('input', function (e) {
	const el = e.target;
	if (!['mobile_number', 'staff_mobile'].includes(el.name)) return;

	// 숫자만 추출
	let digits = el.value.replace(/\D+/g, '').slice(0, 11); // 숫자는 최대 11자리만 허용
	let result = digits;

	// 010 규칙: 3-4-4
	if (digits.length > 3 && digits.length <= 7) {
		result = digits.slice(0, 3) + '-' + digits.slice(3);
	} else if (digits.length > 7) {
		result = digits.slice(0, 3) + '-' + digits.slice(3, 7) + '-' + digits.slice(7, 11);
	}

	el.value = result;

	// maxlength 적용 (하이푼 포함 최대 13자)
	if (el.value.length > 13) {
		el.value = el.value.slice(0, 13);
	}
});
