<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('style_add') ?>
<link rel="stylesheet" href="<?= base_url('css/user.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content'); ?>

<div class="custom-br-pagebody">
    <div class="br-section-wrapper">
        <form id="searchForm" method="get" action="<?= site_url('user/user_list') ?>" class="d-flex align-items-center gap-2 mb-3">
            <div class="member_top d-flex align-items-center gap-2 mb-3 searchtop">
                <select name="type" class="form-control w-auto">
                    <?php $curType = $filters['type'] ?? 'username'; ?>
                    <option value="username" <?= $curType === 'username' ? 'selected' : '' ?>>사용자 ID</option>
                    <option value="business_name" <?= $curType === 'business_name' ? 'selected' : '' ?>>상호/법인명</option>
                    <option value="representative_name" <?= $curType === 'representative_name' ? 'selected' : '' ?>>대표자명</option>
                    <option value="mobile_number" <?= $curType === 'mobile_number' ? 'selected' : '' ?>>연락처</option>
                </select>

                <div class="input-group">
                    <input type="text" class="form-control" name="keyword"
                        value="<?= esc($filters['keyword'] ?? '') ?>" placeholder="내용을 입력해 주세요" id="searchInput">
                    <span class="input-group-btn">
                        <button class="btn btn-primary" type="button" id="clearInput">&times;</button>
                    </span>
                </div>

                <?php $curStatus = $filters['status'] ?? ''; ?>
                <select class="form-control w-auto" name="status" id="statusSelect">
                    <option value="">모든 상태</option>
                    <option value="1" <?= $curStatus === '1' ? 'selected' : '' ?>>활성</option>
                    <option value="0" <?= $curStatus === '0' ? 'selected' : '' ?>>비활성</option>
                </select>

                <button type="submit" class="btn btn-primary">검색</button>
                <a href="<?= site_url('user/user_list') ?>" class="btn btn-primary">초기화</a>
            </div>
        </form>

        <div class="table-wrapper">
            <div id="datatable1_wrpper" class="dataTables_wrapper no-footer">
                <table id="datatable1" class="table display responsive nowrap dataTable no-footer dtr-inline" role="grid" aria-describedby="datatable1_info">
                    <thead class="thead-colored thead-light">
                        <tr role="row" class="custom-gray">
                            <th class="wd-15p" aria-sort="ascending">사용자 ID</th>
                            <th class="wd-15p">회원유형</th>
                            <th class="wd-15p">상호/법인명</th>
                            <th class="wd-15p">대표자명</th>
                            <th class="wd-15p">연락처</th>
                            <th class="wd-15p">상태</th>
                            <th class="wd-15p toggle-col">활성/비활성</th>
                            <th class="wd-15p"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($user_list as $user): ?>
                            <?php
                            $isActive = ($user['active_status'] === '1');
                            $btnClass = $isActive
                                ? 'btn btn-primary active btn-block mg-b-10 activelabel'
                                : 'btn btn-danger active btn-block mg-b-10 activelabel';
                            ?>
                            <tr>
                                <td><?= $user['username'] ?></td>
                                <td><?= $user['business_type'] ?? '-' ?></td>
                                <td><?= $user['business_name'] ?? '-' ?></td>
                                <td><?= $user['representative_name'] ?? '-' ?></td>
                                <td><?= $user['mobile_number'] ?? '-' ?></td>
                                <td>
                                    <label
                                        class="<?= $btnClass ?>"
                                        data-label-for="<?= $user['user_id'] ?>"
                                        data-state-label>
                                        <?= $isActive ? '활성' : '비활성' ?>
                                    </label>
                                </td>
                                <td class="toggle-col">
                                    <div class="toggle-wrapper">
                                        <div class="toggle toggle-user <?= $isActive ? 'active' : 'pasive' ?>"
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
                                    <button class="btn btn-primary btn-block mg-b-10 openUserDetailBtn action-btn"
                                        data-user-id="<?= $user['user_id'] ?>">
                                        상세/수정
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="dataTables_paginate paging_simple_numbers">
                    <?php
                    // 🔗 쿼리스트링 유지 (filters만 사용)
                    $qs = http_build_query(array_filter([
                        'type'    => $filters['type']    ?? '',
                        'keyword' => $filters['keyword'] ?? '',
                        'status'  => $filters['status']  ?? '',
                    ], static fn($v) => $v !== null && $v !== ''));

                    $paginationLinks = $pager->links('default', 'pagenation'); // 기존 테마 사용
                    if (!empty($qs)) {
                        // '/?page=N' → '/?type=..&keyword=..&status=..&page=N' 로 변환
                        $paginationLinks = str_replace('/?', '/?' . $qs . '&', $paginationLinks);
                    }
                    echo $paginationLinks;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 사용자 상세/수정 모달 -->
<?= view('modal/user_detail_modal') ?>
<!-- 사용자 상세/수정 성공 메시지 모달 -->
<?= view('modal/user_detail_success_modal') ?>
<!-- 사용자 상세/수정 실패 메시지 모달 -->
<?= view('modal/user_detail_error_modal') ?>

<?= $this->endSection(); ?>

<?= $this->section('script_add'); ?>
<script src="<?= base_url('js/common.js'); ?>"></script>
<script src="<?= base_url('js/user/user_active.js'); ?>"></script>
<script src="<?= base_url('js/user/user_status.js'); ?>"></script>
<script src="<?= base_url('js/modal/user_detail_modal.js'); ?>"></script>
<?= $this->endSection(); ?>