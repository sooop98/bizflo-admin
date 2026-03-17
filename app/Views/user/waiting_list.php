<?= $this->extend('layouts/main_layout'); ?>
<!-- 레이아웃을 확장 -->

<?= $this->section('style_add') ?>
<link rel="stylesheet" href="<?= base_url('css/user.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content'); ?>
<!-- content 섹션을 시작 -->
<div class="custom-br-pagebody">
    <div class="br-section-wrapper">
        <div class="table-wrapper">
            <div id="datatable1_wrpper" class="dataTables_wrapper no-footer">
                <table id="datatable1" class="table display responsive nowrap dataTable no-footer dtr-inline t-center"
                    role="grid" aria-describedby="datatable1_info">
                    <thead class="thead-colored thead-light">
                        <tr role="row" class="custom-gray">
                            <th class="wd-15p wait" tabindex="0" aria-controls="datatable1" rowspan="1" colspan="1"
                                aria-sort="ascending">사용자 ID</th>
                            <th class="wd-15p wait">회원유형</th>
                            <th class="wd-15p wait">상호/법인명</th>
                            <th class="wd-15p wait">대표자명</th>
                            <th class="wd-15p wait">연락처</th>
                            <th class="wd-15p wait">가입일</th>
                            <th colspan="2" class="wd-15p wait"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($waiting_list as $user): ?>
                            <tr>
                                <td><?= $user['username'] ?></td>
                                <td><?= $user['business_type'] ?></td>
                                <td><?= $user['business_name'] ?></td>
                                <td><?= $user['representative_name'] ?></td>
                                <td><?= $user['mobile_number'] ?></td>
                                <td><?= $user['created_at'] ?></td>
                                <td colspan="2">
                                    <div class="d-flex justify-content-center">
                                        <button type="button" class="btn btn-primary btn-block mg-b-10 approve-btn agreebtn btn-agree"
                                            data-user-id="<?= $user['user_id'] ?>"
                                            data-username="<?= $user['username'] ?>">승인</button>
                                        <button type="button" class="btn btn-danger btn-block mg-b-10 reject-btn agreebtn btn-reject"
                                            data-user-id="<?= $user['user_id'] ?>"
                                            data-username="<?= $user['username'] ?>">거절</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
                <div class="dataTables_paginate paging_simple_numbers">
                    <?= $pager->links('default', 'pagenation') ?>
                </div>
                <!--
                <div class="dataTables_paginate paging_simple_numbers" id="datatable1_paginate">
                    <a class="paginate_buttoin previous disabled" aria-controls="datatable1" data-dt-idx="0" tabindex="0" id="datatable1_previous"><</a>

                    <a class="paginate_button next" aria-controls="datatable1" data-dt-idx="7" tabindex="0" id="datatable1_next">></a>
                </div>
                -->
            </div>
        </div>
    </div>
</div>
<!-- 승인 성공 메시지 모달 -->
<?= view('modal/user_approval_success_modal') ?>
<!-- 거절 사유 입력 모달 -->
<?= view('modal/user_reject_modal') ?>
<!-- 거절 성공 메시지 모달 -->
<?= view('modal/user_reject_success_modal') ?>
<!-- 거절 사유 미입력 시 메시지 모달 -->
<?= view('modal/user_reject_error_modal') ?>
<?= $this->endSection(); ?>

<!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?>
<!-- script_add 섹션을 시작 -->

<script src="<?= base_url('js/user/user_approval.js'); ?>"></script>

<?= $this->endSection(); ?>
<!-- script_add 섹션을 종료 -->