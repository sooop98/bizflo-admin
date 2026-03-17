<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Services\UserService;
use App\Models\UserModel;
use App\Models\UserStaffModel;
use Config\Validation as V;

class UserController extends BaseController
{
    protected $userService;
    protected $userModel;
    protected $userStaffModel;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->userModel = new UserModel();
        $this->userStaffModel = new UserStaffModel();
    }

    // 승인 대기 사용자 목록 페이지
    public function getWaitingList()
    {
        $perPage = LIMITS_PER_PAGE;
        $waiting_list = $this->userService->getWaitingList($perPage);

        return view('user/waiting_list', [
            'bodyClass' => 'page-user page-waiting-list',
            'waiting_list' => $waiting_list['users'],
            'pager' => $waiting_list['pager'],
        ]);
    }

    // 승인 대기 사용자 목록 - 승인 처리
    public function setUserApproval($userId)
    {
        $data  = ['user_id' => $userId];

        // Validation 체크
        $rules = ['user_id' => 'required|greater_than[0]|integer']; // user_id 필수, 0보다 큰 정수

        if (! $this->validateData($data, $rules)) {
            $validation_errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'error' => $validation_errors,
            ]);
        }

        $user_id = (int) $this->validator->getValidated()['user_id'];

        $resp = $this->userService->setUserApproval($user_id);

        return $this->response->setJSON($resp);
    }

    // 승인 대기 사용자 목록 - 거절 처리
    public function setUserRejection($userId)
    {
        $payload = (array) ($this->request->getJSON(true) ?? []);

        $data = [
            'user_id' => (int) $userId,
            'reason'  => (string) trim($payload['reason'] ?? ''),
        ];

        // 2) Validation 체크
        $rules = [
            'user_id' => 'required|integer|greater_than[0]',
            'reason'  => 'required|min_length[1]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '검증 실패',
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $resp = $this->userService->setUserRejection($data['user_id'], $data['reason']);

        return $this->response->setJSON($resp);
    }

    // 사용자 목록
    public function getUserList()
    {
        $status  = $this->request->getGet('status');
        $type    = $this->request->getGet('type');
        $keyword = $this->request->getGet('keyword');
        $perPage = LIMITS_PER_PAGE;

        $user_list = $this->userService->getUserList($status, $type, $keyword, $perPage);

        if ($this->request->isAJAX()) {
            return view('user/partials/user', [
                'user_list'   => $user_list['users'],
                'pager'   => $user_list['pager'],
                'filters' => ['status' => $status, 'type' => $type, 'keyword' => $keyword],
                'perPage' => $perPage,
            ]);
        }

        return view('user/user_list', [
            'bodyClass' => 'page-user page-user-list',
            'user_list'   => $user_list['users'],
            'pager'   => $user_list['pager'],
            'filters' => ['status' => $status, 'type' => $type, 'keyword' => $keyword],
            'perPage' => $perPage,
        ]);
    }

    // 사용자 목록 - 활성 / 비활성 토글
    public function setActiveStatus()
    {
        $in = $this->request->getJSON(true) ?: $this->request->getPost();

        // 1) user_id 검증
        if (! $this->validateData(
            ['user_id' => $in['user_id'] ?? null],
            config(V::class)->toggleActiveParam,
            config(V::class)->toggleActiveParamMessages
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '잘못된 요청입니다.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }
        $userId = (int) $this->validator->getValidated()['user_id'];

        // 2) active_status 검증
        if (! $this->validateData(
            ['active_status' => $in['active_status'] ?? null],
            config(V::class)->toggleActiveBody,
            config(V::class)->toggleActiveBodyMessages
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '입력 값을 확인해 주세요.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        $to = (string) $this->validator->getValidated()['active_status'];

        $resp = $this->userService->setActiveStatus($userId, $to);
        return $this->response->setJSON($resp);
    }
    /*
    // 사용자 목록 - 회원 상태 필터
    public function filterByStatus()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        // status만 POST에서 받음
        $status = $this->request->getPost('status');

        // 1차 검증: 상태값만
        if (! $this->validateData(
            ['status' => $status],
            config(V::class)->userListFilterStatus,
            config(V::class)->userListFilterStatusMessages
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '잘못된 상태 값입니다.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }

        // 정제값
        $status = (string)($this->validator->getValidated()['status'] ?? 'all');

        // 서비스 호출 (status만)
        $result = $this->userService->filterByStatus($status);

        return view('user/partials/user', [
            'users'   => $result['users'],
            'pager'   => $result['pager'],
            'filters' => ['status' => $status],
        ]);
    }
    */
    // 사용자 목록 - 회원 상세 정보 모달
    public function getUserDetail($userId)
    {
        // 1차 검증: 라우트 파라미터 (문자→숫자 캐스팅 전에 검증)
        $data     = ['user_id' => $userId];
        $rules    = config(V::class)->userDetailParam;
        $messages = config(V::class)->userDetailParamMessages;

        if (! $this->validateData($data, $rules, $messages)) {
            return '존재하지 않는 회원입니다.';
        }

        // 검증 통과한 필드만(getValidated) 가져와 명시 캐스팅 후 서비스로 전달
        $id = (int) $this->validator->getValidated()['user_id'];

        $user = $this->userService->getUserDetail($id);
        if (! $user) {
            return '존재하지 않는 회원입니다.';
        }

        return view('modal/user_detail_modal', ['user' => $user]);
    }

    // 사용자 목록 - 회원 상세 정보 수정
    public function setUserDetail()
    {
        // POST 수집
        $in = $this->request->getPost();

        // 1) user_id 검증
        if (! $this->validateData(
            ['user_id' => $in['user_id'] ?? null],
            config(V::class)->userDetailParam ?? [
                'user_id' => ['label' => '회원 ID', 'rules' => 'required|is_natural_no_zero']
            ],
            config(V::class)->userDetailParamMessages ?? [
                'user_id' => [
                    'required' => '회원 ID가 없습니다.',
                    'is_natural_no_zero' => '잘못된 회원 ID입니다.',
                ],
            ]
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '잘못된 요청입니다.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }
        $userId = (int) $this->validator->getValidated()['user_id'];

        // 2) 상세 정보 검증 (Validation.php: userDetailUpdate / Messages 사용)
        $detailInput = [
            'mobile_number' => $in['mobile_number'] ?? '',
            'email'         => $in['email'] ?? '',
        ];
        if (! $this->validateData(
            $detailInput,
            config(V::class)->userDetailUpdate,
            config(V::class)->userDetailUpdateMessages ?? []
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '상세 정보 입력 값을 확인해 주세요.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }
        $detailValidated = $this->validator->getValidated();

        // 3) 담당자 정보 검증 (Validation.php: userStaffUpdate / Messages 사용)
        $staffInput = [
            'staff_name'   => $in['staff_name']   ?? '',
            'staff_mobile' => $in['staff_mobile'] ?? '',
            'staff_email'  => $in['staff_email']  ?? '',
        ];
        if (! $this->validateData(
            $staffInput,
            config(V::class)->userStaffUpdate,
            config(V::class)->userStaffUpdateMessages ?? []
        )) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => '담당자 정보 입력 값을 확인해 주세요.',
                'errors'  => $this->validator->getErrors(),
            ]);
        }
        $staffValidated = $this->validator->getValidated();

        // 4) 정제/정규화: 서비스로 넘길 페이로드 구성
        $payload = [
            'user_id'             => $userId,
            'user_name'           => trim((string)($in['user_name'] ?? '')),
            'business_name'       => $in['business_name']       ?? null,
            'representative_name' => $in['representative_name'] ?? null,
            'mobile_number'       => normalize_phone($detailValidated['mobile_number'] ?? ''),
            'email'               => normalize_email($detailValidated['email'] ?? ''),
            'staff_name'          => $staffValidated['staff_name']   ?? '',
            'staff_mobile'        => normalize_phone($staffValidated['staff_mobile'] ?? ''),
            'staff_email'         => normalize_email($staffValidated['staff_email']  ?? ''),
        ];

        $result = $this->userService->setUserDetail($payload);
        return $this->response->setJSON($result);
    }
}
