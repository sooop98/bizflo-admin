<?php if (!isset($user)): ?>
    <!-- 모달 골격만 출력 (페이지 로드시) -->
    <div id="userDetailModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body" id="userDetailContent">
                    <!-- AJAX로 불러온 내용이 여기에 들어감 -->
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- 모달 내용만 출력 (AJAX 요청 시) -->
    <div class="container p-3">
        <h4 class="mb-3 custom-h4">사용자 상세 정보 및 관리</h4>

        <form id="userEditForm" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="user_id" value="<?= esc($user['id']) ?>">

            <div class="form-group custom-div-color">
                <label>사용자 ID</label>
                <input type="text" name="user_name" class="form-control" value="<?= esc($user['loginId'] ?? '') ?>" readonly>
            </div>

            <div class="form-group d-flex align-items-center gap-2">
                <input type="radio" checked disabled>
                <label class="mb-0 usertype">
                    <?= esc($user['companyType'] ?? '-') ?>
                </label>
            </div>

            <div class="form-group custom-div-color">
                <label>상호/법인명</label>
                <input type="text" name="business_name" class="form-control" value="<?= esc($user['companyName'] ?? '') ?>">
            </div>

            <div class="form-group custom-div-color">
                <label>대표자명</label>
                <input type="text" name="representative_name" class="form-control" value="<?= esc($user['ceoName'] ?? '') ?>">
            </div>

            <div class="form-group custom-div-color">
                <label>휴대폰</label>
                <input type="text" name="mobile_number" class="form-control" value="<?= esc($user['phone'] ?? '') ?>" maxlength="13">
            </div>

            <div class="form-group custom-div-color">
                <label>이메일</label>
                <input type="email" name="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>">
            </div>

            <div class="form-group custom-div-color">
                <label>사업자등록번호</label>
                <div class="d-flex gap-2">
                    <input type="text" name="business_number" class="form-control businumber" value="<?= esc($user['businessNumber'] ?? '') ?>" disabled>

                    <?php
                    $businessFile = $user['businessFile'] ?? '';
                    $hasFile = !empty($businessFile);
                    $fileUrl = $hasFile
                        ? rtrim((string)(env('BASE_UPLOAD_URL') ?? ''), '/') . '/' . esc($businessFile)
                        : '';
                    ?>

                    <?php if ($hasFile): ?>
                        <a href="<?= $fileUrl ?>" target="_blank" class="btn btn-outline-secondary btn-sm busifile">사업자등록증</a>
                    <?php else: ?>
                        <button type="button" class="btn btn-outline-secondary btn-sm busifile" disabled>등록증 없음</button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group custom-div-color">
                <label>가입일</label>
                <input type="text" class="form-control" value="<?= esc($user['createdAt'] ?? '') ?>" disabled>
            </div>

            <div class="form-group custom-div-color">
                <label>상태</label>
                <?php
                $isActive = ($user['activeStatus'] ?? '0') === '1';
                $statusClass = $isActive ? 'badge badge-primary activebad' : 'badge badge-danger activebad';
                ?>
                <span class="<?= $statusClass ?>"><?= $isActive ? '활성' : '비활성' ?></span>
            </div>

            <hr class="modalline">

            <div class="form-group custom-div-color">
                <label>담당자명</label>
                <input type="text" name="staff_name" class="form-control" value="<?= esc($user['staffName'] ?? '') ?>">
            </div>

            <div class="form-group custom-div-color">
                <label>담당자 휴대폰</label>
                <input type="text" name="staff_mobile" class="form-control" value="<?= esc($user['staffMobile'] ?? '') ?>" maxlength="13">
            </div>

            <div class="form-group custom-div-color">
                <label>담당자 이메일</label>
                <input type="email" name="staff_email" class="form-control" value="<?= esc($user['staffEmail'] ?? '') ?>">
            </div>

            <div class="d-flex justify-content-center mt-4">
                <button type="submit" class="btn btn-primary margin15">정보 저장</button>
                <button type="button" class="btn btn-secondary btn-close-modal">닫기</button>
            </div>
        </form>
    </div>
<?php endif; ?>