<?php

namespace App\Services;

use CodeIgniter\Shield\Entities\User;
use App\Models\AdminSetupModel;

class AdminSetupService
{
    protected $provider;
    protected $userModel;

    public function __construct()
    {
        $this->provider  = auth()->getProvider();
        $this->userModel = new AdminSetupModel();
    }

    public function createAdmin(): string
    {
        $username = getenv('ADMIN_USERNAME');
        $email    = getenv('ADMIN_EMAIL');
        $password = getenv('ADMIN_PASSWORD');

        // ❗ 누락된 항목이 하나라도 있으면 오류 메세지 반환
        if (!$username || !$email || !$password) {
            return '❌ .env에 ADMIN_USERNAME, ADMIN_EMAIL, ADMIN_PASSWORD를 모두 설정해야 합니다.';
        }

        // 계정 중복 확인
        if ($this->userModel->identityExists($email)) {
            return '✅ 이미 해당 계정으로 등록된 관리자 계정이 존재합니다.';
        }

        // 사용자명 중복 확인
        if ($this->userModel->findByUsername($username)) {
            return '✅ 이미 해당 사용자명으로 등록된 계정이 존재합니다.';
        }

        // 계정 생성
        $user = new User([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
        ]);

        $this->provider->save($user);

        // 생성된 사용자 조회
        $userRow = $this->userModel->findByUsername($username);
        if (! $userRow || ! $userRow->id) {
            return '❌ 사용자 저장 실패: ID 조회 실패';
        }

        // 그룹 할당
        $user->id = $userRow->id;
        $user->addGroup('admin');

        return '✅ 관리자 계정이 성공적으로 생성되었습니다.';
    }
}
