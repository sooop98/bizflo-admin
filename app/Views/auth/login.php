<?= $this->extend('layouts/login_layout'); ?>
<!-- 레이아웃을 확장 -->

<?= $this->section('content'); ?>
<!-- content 섹션을 시작 -->

<div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base"
        data-error="<?= esc(session('error')) ?>" data-auth-error="<?= esc(session('auth_error')) ?>">

        <form action="<?= url_to('login') ?>" method="post" data-parsley-validate>
            <?= csrf_field() ?>

            <div class="tx-center"><img src="<?= base_url('img/logo.png'); ?>" alt="Bizflo Logo" class="wd-50"></div>
            <div class="tx-center mg-b-60 login-main">로그인</div>

            <div class="form-group">
                <p class="login-text">아이디</p>
                <input type="text" class="form-control" id="floatingIdInput" name="email" inputmode="id"
                    autocomplete="id" placeholder="<?= lang('Auth.id') ?>" value="<?= old('id') ?>" required
                    data-parsley-required-message="아이디를 입력해 주세요." data-parsley-pattern-message="아이디를 정확하게 입력해 주세요.">
            </div>
            <div class="form-group">
                <p class="login-text">비밀번호</p>
                <input type="password" class="form-control" id="floatingPasswordInput" name="password" inputmode="text"
                    autocomplete="current-password" placeholder="<?= lang('Auth.password') ?>" required
                    data-parsley-required-message="비밀번호를 입력해 주세요.">
            </div>

            <button type="submit" class="btn btn-info btn-block"><?= lang('Auth.login') ?></button>

        </form>


    </div><!-- login-wrapper -->
</div><!-- d-flex -->

<?= $this->endSection(); ?>
<!-- content 섹션을 종료 -->

<?= $this->section('script_add'); ?>
<!-- script_add 섹션을 시작 -->

<script <?= csp_script_nonce() ?>>
    <?php if (session('error') !== null && session('auth_error') === null) : ?>
        alertMsgError(); // 로그인 시도 실패 같은 경우만 띄움
    <?php endif ?>
</script>
<script src="<?= base_url('js/auth/login.js'); ?>"></script>

<?= $this->endSection(); ?>
<!-- script_add 섹션을 종료 -->