<?php

namespace App\Models;

use CodeIgniter\Model;

class UserAggregateModel extends Model
{
    // 사용자 ID 기준으로 통합 사용자 정보 조회
    public function getUserById(int $userId): ?array
    {
        $user = $this->db->table('users')
            ->select("
            users.id, 
            users.username, 
            users.created_at, 
            users.updated_at,
            users.active,

            user_details.business_type,
            user_details.business_name,
            user_details.business_number,
            user_details.business_file,
            user_details.representative_name,
            user_details.mobile_number,
            user_details.email,
            user_details.approval_status,
            user_details.reject_reason,
            user_details.active_status,

            user_staff.staff_name,
            user_staff.staff_mobile,
            user_staff.staff_email
        ")
            ->join('user_details', 'user_details.user_id = users.id', 'left')
            ->join('user_staff', 'user_staff.user_id = users.id', 'left')
            ->where('users.id', $userId)
            ->get()
            ->getRowArray();

        return $user ?: null;
    }
}
