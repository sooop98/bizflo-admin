<?php foreach ($user_list as $user): ?>
    <tr>
        <td><?= $user['username'] ?></td>
        <td><?= $user['business_type'] ?? '-' ?></td>
        <td><?= $user['business_name'] ?? '-' ?></td>
        <td><?= $user['representative_name'] ?? '-' ?></td>
        <td><?= $user['mobile_number'] ?? '-' ?></td>
        <td>
            <?php
            $isActive = ($user['active_status'] === '1');
            $btnClass = $isActive
                ? 'btn btn-primary active btn-block mg-b-10 activelabel'
                : 'btn btn-danger active btn-block mg-b-10 activelabel';
            ?>
            <label class="<?= $btnClass ?>" data-label-for="<?= $user['user_id'] ?>">
                <?= $isActive ? '활성' : '비활성' ?>
            </label>
        </td>
        <td>
            <div class="toggle-wrapper">
                <div class="toggle toggle-user <?= $isActive ? 'active' : '' ?>"
                    data-user-id="<?= $user['user_id'] ?>"
                    data-status="<?= $isActive ? '1' : '0' ?>">
                    <div class="toggle-inner">
                        <div class="toggle-on"></div>
                        <div class="toggle-off"></div>
                    </div>
                    <div class="toggle-blob"></div>
                </div>
            </div>
        </td>
        <td>
            <button class="btn btn-primary btn-block mg-b-10 openUserDetailBtn"
                data-user-id="<?= $user['user_id'] ?>">상세/수정</button>
        </td>
    </tr>
<?php endforeach; ?>

<?php
// CI4 Pager 기반으로 페이지 버튼 렌더링 (AJAX용 커스텀 버튼 유지)
$currentPage = isset($pager) && method_exists($pager, 'getCurrentPage') ? (int)$pager->getCurrentPage('default') : 1;
$totalPages  = isset($pager) && method_exists($pager, 'getPageCount')  ? (int)$pager->getPageCount('default')  : 1;
$perPageVal  = isset($perPage) ? (int)$perPage : 10;
?>

<?php if ($totalPages > 1): ?>
    <tr>
        <td colspan="8">
            <div class="pagination d-flex justify-content-center mt-3">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <button
                        class="btn btn-sm btn-outline-primary mx-1 page-btn"
                        data-page="<?= $i ?>"
                        data-per-page="<?= $perPageVal ?>"
                        <?= $i === $currentPage ? 'disabled' : '' ?>>
                        <?= $i ?>
                    </button>
                <?php endfor; ?>
            </div>
        </td>
    </tr>
<?php endif; ?>