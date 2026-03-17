// 상태 드롭다운 변경 시 폼 전송
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('statusSelect');
    if (statusSelect) {
        statusSelect.addEventListener('change', function () {
            this.form?.submit();
        });
    }
});