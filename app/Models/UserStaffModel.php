<?php

namespace App\Models;

use CodeIgniter\Model;

class UserStaffModel extends Model
{
    protected $table = 'user_staff';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'staff_name',
        'staff_mobile',
        'staff_email',
    ];

    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    // 사용자 목록 - 회원 상세 정보 수정
    public function setUserDetail(array $data): bool
    {
        // 1) user_id 검증
        $userId = (int)($data['user_id'] ?? 0);
        if ($userId <= 0) {
            log_message('error', 'UserStaffModel: payload에 잘못된 user_id가 있습니다: ' . json_encode($data, JSON_UNESCAPED_UNICODE));
            return false;
        }

        // 2) 허용 필드만 필터링(오타/불일치 방지) + user_id 보존
        $clean = array_intersect_key($data, array_flip($this->allowedFields));
        $clean['user_id'] = $userId;

        log_message('debug', 'UserStaffModel 정제된 페이로드: ' . json_encode($clean, JSON_UNESCAPED_UNICODE));

        // 3) 기존 레코드(withDeleted) 조회
        $existing = $this->withDeleted()->where('user_id', $userId)->first();
        log_message('debug', 'UserStaffModel 기존 레코드: ' . json_encode($existing ?? [], JSON_UNESCAPED_UNICODE));

        $ok = false;

        if ($existing) {
            // 3-1) soft-deleted면 복구
            if (!empty($existing['deleted_at'])) {
                $this->update($existing['id'], ['deleted_at' => null]);
            }

            // 3-2) 기존 id로 업데이트
            $ok = $this->update((int)$existing['id'], [
                'staff_name'   => $clean['staff_name']   ?? '',
                'staff_mobile' => $clean['staff_mobile'] ?? '',
                'staff_email'  => $clean['staff_email']  ?? '',
            ]);

            if (!$ok) {
                log_message('error', 'UserStaffModel 업데이트 실패: ' . json_encode($this->errors(), JSON_UNESCAPED_UNICODE));
                log_message('error', 'UserStaffModel 마지막 쿼리(업데이트): ' . (string)$this->db->getLastQuery());
            }
        } else {
            // 3-3) 신규 삽입
            $ok = ($this->insert($clean, false) !== false);
            if (!$ok) {
                log_message('error', 'UserStaffModel 삽입 실패: ' . json_encode($this->errors(), JSON_UNESCAPED_UNICODE));
                log_message('error', 'UserStaffModel 마지막 쿼리(삽입): ' . (string)$this->db->getLastQuery());
            }
        }

        return $ok;
    }
}
