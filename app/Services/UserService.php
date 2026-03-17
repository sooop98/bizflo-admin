<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\UserAggregateModel;
use App\Models\UserStaffModel;
use Config\Database;

class UserService
{
    protected $userModel;
    protected $userStaffModel;
    protected $userAggregateModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userAggregateModel = new UserAggregateModel();
        $this->userStaffModel = new UserStaffModel();
    }

    // 승인 대기 사용자 목록
    public function getWaitingList(int $perPage = 10): array
    {
        $getWaitingList  = $this->userModel->getWaitingList($perPage);
        $pager     = $this->userModel->pager;

        // UserModel - waitingList 에서 받은 데이터 가공
        foreach ($getWaitingList as $key => $user_item) {
            $getWaitingList[$key]['user_id'] = esc($user_item['user_id']);
            $getWaitingList[$key]['username'] = esc($user_item['username']);
            $getWaitingList[$key]['business_type'] = esc(format_business_type($user_item['business_type']));
            $getWaitingList[$key]['business_name'] = esc($user_item['business_name']);
            $getWaitingList[$key]['representative_name'] = esc($user_item['representative_name']);
            $getWaitingList[$key]['mobile_number'] = esc($user_item['mobile_number']);
            $getWaitingList[$key]['created_at'] = esc($user_item['created_at']);
        }

        return [
            'users' => $getWaitingList,
            'pager' => $pager,
        ];
    }

    // 승인 대기 사용자 목록 - 승인 처리
    public function setUserApproval(int $userId): array
    {
        // 사용자 조회
        $user = $this->userAggregateModel->getUserById($userId);

        // --- 트랜잭션 start ---
        $db = $this->userModel->db ?? \Config\Database::connect();
        try {
            $db->transException(true)->transBegin();

            // 1) 승인 상태 업데이트
            $updated = $this->userModel->setUserApproval($userId);
            if (! $updated) {
                throw new \RuntimeException('이미 승인되었거나 상태 업데이트 실패');
            }

            // 2) 메일 구성 & 발송 (실패 시 롤백)
            $email = \Config\Services::email();
            $email->setTo($user['email']);
            $email->setSubject('[회원가입 승인 안내]');

            $message = view('emails/approval_email', [
                'username'     => esc($user['username'])      ?? '사용자',
            ]);
            $email->setMessage($message);

            if (! $email->send()) {
                // 실패 상세를 로그로 남기고 롤백
                log_message('error', 'setUserApproval: email send failed. userId={id}, dbg={dbg}', [
                    'id'  => $userId,
                    'dbg' => $email->printDebugger(['headers']),
                ]);
                throw new \RuntimeException('메일 발송 실패');
            }

            // 3) 커밋(최종 승인)
            $db->transCommit();
            return ['status' => 'success', 'message' => '사용자 승인 및 메일 발송 완료'];
        } catch (\Throwable $e) {
            if ($db->transStatus() !== false) {
                $db->transRollback(); // 실패하면 롤백
            }
            log_message('error', 'setUserApproval failed: {msg} (userId={id})', [
                'msg' => $e->getMessage(),
                'id'  => $userId,
            ]);
            return ['status' => 'error', 'message' => '승인 처리 실패'];
        }
    }

    // 승인 대기 사용자 목록 - 거절 처리
    public function setUserRejection(int $userId, string $reason): array
    {
        // 사용자 조회
        $user = $this->userAggregateModel->getUserById($userId);

        // --- 트랜잭션 start ---
        $db = $this->userModel->db ?? \Config\Database::connect();

        try {
            $db->transException(true)->transBegin();

            // 1) 거절 상태 업데이트
            $updated = $this->userModel->setUserRejection($userId, $reason);
            if (! $updated) {
                throw new \RuntimeException('이미 거절되었거나 상태 업데이트 실패');
            }

            // 2) 메일 전송 — 실패 시 롤백
            $email = \Config\Services::email();
            $email->setTo($user['email']);
            $email->setSubject('[회원가입 거절 안내]');

            $message = view('emails/reject_email', [
                'username'     => esc($user['username']) ?? '사용자',
                'reason'      => esc($reason),
            ]);
            $email->setMessage($message);

            if (! $email->send()) {
                log_message('error', 'setUserRejection: email send failed. userId={id}, dbg={dbg}', [
                    'id'  => $userId,
                    'dbg' => $email->printDebugger(['headers']),
                ]);
                throw new \RuntimeException('메일 발송 실패');
            }

            // 3) 커밋(최종 확정)
            $db->transCommit();
            return ['status' => 'success', 'message' => '거절 처리 및 메일 발송 완료'];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'setUserRejection failed: {msg} (userId={id})', [
                'msg' => $e->getMessage(),
                'id' => $userId
            ]);
            return ['status' => 'error', 'message' => '거절 처리 실패'];
        }
    }

    // 사용자 목록
    public function getUserList(?string $status, ?string $type, ?string $keyword, int $perPage = 10): array
    {
        $getUserList = $this->userModel->getUserList($perPage, $status, $type, $keyword);
        $pager    = $this->userModel->pager;

        // UserModel - userList 에서 받은 데이터 가공
        foreach ($getUserList as $key => $user_item) {
            $getUserList[$key]['user_id'] = esc($user_item['user_id']);
            $getUserList[$key]['username'] = esc($user_item['username']);
            $getUserList[$key]['business_type'] = esc(format_business_type($user_item['business_type']));
            $getUserList[$key]['business_name'] = esc($user_item['business_name']);
            $getUserList[$key]['representative_name'] = esc($user_item['representative_name']);
            $getUserList[$key]['mobile_number'] = esc($user_item['mobile_number']);
            $getUserList[$key]['active_status'] = esc($user_item['active_status']);
            $getUserList[$key]['approval_status'] = esc($user_item['approval_status']);
            $getUserList[$key]['usercreated_at_id'] = esc($user_item['created_at']);
        }

        return [
            'users' => $getUserList,
            'pager' => $pager,
        ];
    }

    // 사용자 목록 - 활성 / 비활성 토글
    public function setActiveStatus(int $userId, string $to): array
    {
        try {
            // 2차 데이터 검증: 존재 확인
            $user = $this->userModel->find($userId);
            if (! $user) {
                return ['status' => 'error', 'message' => 'User not found'];
            }

            // 이미 동일 상태면 DB 갱신/트랜잭션 없이 성공 반환
            $current = (string) ($user['active_status'] ?? '');
            if ($current === $to) {
                return [
                    'status'       => 'success',
                    'message'      => $to === '1' ? '이미 활성 상태입니다.' : '이미 비활성 상태입니다.',
                    'activeStatus' => $to, // 문자열 유지
                ];
            }

            // --- 트랜잭션 start ---
            $db = $this->userModel->db ?? \Config\Database::connect();
            $db->transException(true)->transBegin();

            $ok = $this->userModel->update($userId, ['active_status' => $to]);
            if (! $ok) {
                throw new \RuntimeException('상태 변경 중 오류가 발생했습니다.');
            }

            // 커밋(최종 승인)
            $db->transCommit();

            return [
                'status'       => 'success',
                'message'      => $to === '1' ? '활성화 완료' : '비활성화 완료',
                'activeStatus' => $to, // 문자열 '0' | '1'
            ];
        } catch (\Throwable $e) {
            if (isset($db) && $db->transStatus() !== false) {
                $db->transRollback();
            }
            log_message('error', 'updateActiveStatus failed: {msg} (userId={id}, to={to})', [
                'msg' => $e->getMessage(),
                'id' => $userId,
                'to' => $to,
            ]);
            return ['status' => 'error', 'message' => '상태 변경에 실패했습니다.'];
        }
    }
    /*
    // 사용자 목록 - 회원 상태 필터
    public function filterByStatus(?string $status): array
    {
        // 2차 매핑: 'all' -> null, '0'/'1' -> int
        $statusNorm = null;
        if ($status === '0' || $status === '1') {
            $statusNorm = (int) $status;
        }

        // userList() 재사용
        return $this->getUserList($statusNorm, null, null, 10);
    }
    */
    // // 사용자 목록 - 회원 상세 정보 모달
    public function getUserDetail(int $userId): ?array
    {
        try {
            // 컨트롤러에서 userId 유효성 보장
            $user = $this->userAggregateModel->getUserById($userId);
            if (! $user) {
                return null;
            }

            return [
                'id'             => (int)($user['id'] ?? 0),
                'loginId'        => $user['username'] ?? '-',
                'companyType'    => format_business_type($user['business_type'] ?? null),
                'companyName'    => $user['business_name'] ?? '',
                'ceoName'        => $user['representative_name'] ?? '',
                'phone'          => format_phone($user['mobile_number'] ?? ''),
                'email'          => $user['email'] ?? '',
                'businessNumber' => $user['business_number'] ?? '',
                'businessFile'   => $user['business_file'] ?? '',
                'createdAt'      => $user['created_at'] ?? '',
                'activeStatus'   => isset($user['active_status']) ? (string)$user['active_status'] : '0',
                'staffName'      => $user['staff_name'] ?? '',
                'staffMobile'    => format_phone($user['staff_mobile'] ?? ''),
                'staffEmail'     => $user['staff_email'] ?? '',
            ];
        } catch (\Throwable $e) {
            log_message('error', 'userDetail failed: {msg} (userId={id})', [
                'msg' => $e->getMessage(),
                'id'  => $userId,
            ]);
            return null;
        }
    }

    // 사용자 목록 - 회원 상세 정보 수정
    public function setUserDetail(array $post): array
    {
        try {
            $userId   = (int)($post['user_id'] ?? 0);
            $userName = trim((string)($post['user_name'] ?? ''));

            // 2차 데이터 검증: 존재 확인
            if ($userId <= 0) {
                return ['status' => 'error', 'message' => '회원 ID가 없습니다.'];
            }
            $exists = $this->userAggregateModel->getUserById($userId);
            if (! $exists) {
                return ['status' => 'error', 'message' => '존재하지 않는 회원입니다.'];
            }

            // 상세 정보 payload 구성 (null 제거)
            $detailData = [
                'business_name'       => $post['business_name']       ?? null,
                'representative_name' => $post['representative_name'] ?? null,
                'mobile_number'       => $post['mobile_number']       ?? null,
                'email'               => $post['email']               ?? null,
            ];
            $detailData = array_filter($detailData, static fn($v) => $v !== null);

            // 담당자 payload 구성
            $staffData = [
                'user_id'      => $userId,
                'staff_name'   => $post['staff_name']   ?? '',
                'staff_mobile' => $post['staff_mobile'] ?? '',
                'staff_email'  => $post['staff_email']  ?? '',
            ];

            // 변경할 게 하나도 없으면 바로 성공 처리
            if (empty($detailData) && empty($staffData['staff_name']) && empty($staffData['staff_mobile']) && empty($staffData['staff_email'])) {
                return ['status' => 'success', 'message' => '변경사항이 없습니다.'];
            }

            // --- 트랜잭션 start ---
            $db = $this->userModel->db ?? \Config\Database::connect();
            $db->transException(true)->transBegin();

            $detailsSaved = true;
            if (!empty($detailData)) {
                $detailsSaved = $this->userModel->setUserDetail($userId, $detailData);
                if (! $detailsSaved) {
                    throw new \RuntimeException('상세 정보 저장 실패');
                }
            }

            $staffSaved = true;
            if ($this->userStaffModel) {
                $staffSaved = $this->userStaffModel->setUserDetail($staffData);
                if (! $staffSaved) {
                    throw new \RuntimeException('담당자 정보 저장 실패');
                }
            } else {
                log_message(
                    'warning',
                    '담당자 모델이 설정되지 않아 저장을 건너뜁니다. userId={id}',
                    ['id' => $userId]
                );
            }

            // 커밋(최종 승인)
            $db->transCommit();

            return [
                'status'  => 'success',
                'message' => '사용자 "' . ($userName ?: '-') . '"의 정보가 저장되었습니다.',
            ];
        } catch (\Throwable $e) {
            if (isset($db) && $db->transStatus() !== false) {
                // 실패 시 롤백
                $db->transRollback();
            }
            log_message('error', 'updateUser exception: {msg}', ['msg' => $e->getMessage()]);
            return ['status' => 'error', 'message' => '수정 실패: ' . $e->getMessage()];
        }
    }
}
