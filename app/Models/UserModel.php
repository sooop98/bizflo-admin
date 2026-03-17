<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user_details';
    protected $primaryKey = 'user_id';
    protected $allowedFields = [
        'user_id',
        'business_type',
        'business_name',
        'business_number',
        'business_file',
        'representative_name',
        'mobile_number',
        'email',
        'approval_status',
        'active_status',
    ];

    // 승인 대기 사용자 목록
    public function getWaitingList(int $perPage = 10)
    {
        return $this->select('
                user_details.user_id,
                user_details.business_type,
                user_details.business_name,
                user_details.business_file,
                user_details.representative_name,
                user_details.mobile_number,
                users.created_at,
                users.username
            ')
            ->join('users', 'users.id = user_details.user_id')
            ->join('auth_groups_users agu', 'agu.user_id = users.id')
            ->where('agu.group', 'user')
            ->where('user_details.approval_status', 0)
            ->orderBy('users.created_at', 'DESC')
            ->paginate($perPage, 'pendingUsers');
    }

    // 승인 대기 사용자 목록 - 승인
    public function setUserApproval(int $userId): bool
    {
        $this->db->table('user_details')
            ->where('user_id', $userId)
            ->where('approval_status', 0) // 대기 상태에서만 승인
            ->set([
                'approval_status' => 1,
                'approved_at'     => date('Y-m-d H:i:s'),
            ])
            ->update();

        return $this->db->affectedRows() > 0; // 1행 이상 변경되었을 때만 성공으로 간주
    }

    // 승인 대기 사용자 목록 - 거절
    public function setUserRejection(int $userId, string $reason): bool
    {
        $this->db->table('user_details')
            ->where('user_id', $userId)
            ->where('approval_status', 0) // 대기 상태에서만 거절
            ->set([
                'approval_status' => 2,
                'reject_reason'   => $reason,
            ])
            ->update();

        return $this->db->affectedRows() > 0; // 1행 이상 변경 시 성공
    }

    // 사용자 목록 조회
    public function getUserList(int $perPage = 10, $status = null, $type = null, $keyword = null)
    {
        $builder = $this->select([
            'user_details.user_id',
            'user_details.business_type',
            'user_details.business_name',
            'user_details.representative_name',
            'user_details.mobile_number',
            'user_details.active_status',
            'user_details.approval_status',
            'users.username',
            'users.created_at',
        ])
            ->join('users', 'users.id = user_details.user_id')
            ->join('auth_groups_users agu', 'agu.user_id = users.id')
            ->where('agu.group', 'user')
            ->where('user_details.approval_status', 1)
            ->orderBy('users.created_at', 'DESC');

        // 활성/비활성 필터
        if ($status !== null && $status !== '') {
            $builder->where('user_details.active_status', $status);
        }

        // 타입별 키워드 검색 (빈 문자열 방지)
        if ($type && $keyword !== null && $keyword !== '') {
            switch ($type) {
                case 'username':
                    $builder->like('users.username', $keyword);
                    break;
                case 'business_name':
                    $builder->like('user_details.business_name', $keyword);
                    break;
                case 'representative_name':
                    $builder->like('user_details.representative_name', $keyword);
                    break;
                case 'mobile_number':
                    $builder->like('user_details.mobile_number', $keyword);
                    break;
            }
        }

        return $builder->paginate($perPage, 'default');
    }

    // // 사용자 목록 - 활성 / 비활성 토글
    public function updateActiveStatus(int $userId, string $to): bool
    {
        return $this->update($userId, ['active_status' => $to]);
    }
    /*
    // 사용자 목록 - 검색 필터(드롭다운 메뉴)
    public function filterByStatus(?string $status, int $limit, int $offset)
    {
        $query = $this->select('
                        user_details.user_id,
                        user_details.business_type,
                        user_details.business_name,
                        user_details.business_number,
                        user_details.representative_name,
                        user_details.mobile_number,
                        users.username,
                        user_details.active_status
                    ')
            ->join('users', 'users.id = user_details.user_id')
            ->join('auth_groups_users agu', 'agu.user_id = users.id')
            ->where('agu.group', 'user')
            ->where('user_details.approval_status', 1) // ✅ 승인된 사용자만
            ->orderBy('users.created_at', 'DESC');

        if (in_array($status, ['0', '1'])) {
            $query->where('user_details.active_status', $status);
        }

        return $query->limit($limit, $offset)->get()->getResultArray();
    }
    */

    // 사용자 목록 - 회원 상세 정보 수정
    public function setUserDetail(int $userId, array $data): bool
    {
        return $this->update($userId, $data);
    }
}
