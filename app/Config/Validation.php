<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        \App\Validation\CustomRules::class, // 커스텀 룰셋
    ];

    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // =================================
    // 사용자 목록 - 활성 / 비활성 상태
    // =================================
    public array $toggleActiveParam = [
        'user_id' => ['label' => '회원 ID', 'rules' => 'required|is_natural_no_zero'],
    ];
    public array $toggleActiveParamMessages = [
        'user_id' => [
            'required'           => '회원 ID가 없습니다.',
            'is_natural_no_zero' => '잘못된 회원 ID입니다.',
        ],
    ];

    public array $toggleActiveBody = [
        'active_status' => ['label' => '활성 상태', 'rules' => 'required|in_list[0,1]'],
    ];
    public array $toggleActiveBodyMessages = [
        'active_status' => [
            'required' => '변경할 상태값이 없습니다.',
            'in_list'  => '활성 상태는 0 또는 1만 허용됩니다.',
        ],
    ];

    // ========================
    // 사용자 목록 - 검색 필터
    // ========================
    public array $userListFilterStatus = [
        'status' => [
            'label' => '회원 상태',
            // all | 0(비활성) | 1(활성)
            'rules' => 'permit_empty|in_list[all,0,1]',
        ],
    ];
    public array $userListFilterStatusMessages = [
        'status' => [
            'in_list' => '회원 상태는 all, 0(비활성), 1(활성)만 허용됩니다.',
        ],
    ];

    // ==================================
    // 사용자 목록 - 회원 상세 정보 모달
    // ==================================
    public array $userDetailParam = [
        'user_id' => [
            'label' => '회원 ID',
            'rules' => 'required|is_natural_no_zero',
        ],
    ];
    public array $userDetailParamMessages = [
        'user_id' => [
            'required'           => '회원 ID가 없습니다.',
            'is_natural_no_zero' => '잘못된 회원 ID입니다.',
        ],
    ];

    // =========================
    // 그룹: 대표자 상세정보
    // =========================
    public array $userDetailUpdate = [
        'mobile_number' => [
            'label' => '대표자 휴대폰',
            'rules' => 'permit_empty|phoneHyphenated',
        ],
        'email' => [
            'label' => '대표자 이메일',
            'rules' => 'permit_empty|valid_email|max_length[254]',
        ],
    ];

    public array $userDetailUpdateMessages = [
        'mobile_number' => [
            'phoneHyphenated' => '대표자 휴대폰은 010-1234-5678 형식이어야 합니다.',
        ],
        'email' => [
            'valid_email' => '이메일 형식이 올바르지 않습니다.',
            'max_length'  => '이메일은 최대 254자까지 입력 가능합니다.',
        ],
    ];

    // =========================
    // 그룹: 담당자 정보
    // =========================
    public array $userStaffUpdate = [
        'staff_name' => [
            'label' => '담당자명',
            'rules' => 'permit_empty|max_length[50]',
        ],
        'staff_mobile' => [
            'label' => '담당자 휴대폰',
            'rules' => 'permit_empty|phoneHyphenated',
        ],
        'staff_email' => [
            'label' => '담당자 이메일',
            'rules' => 'permit_empty|valid_email|max_length[254]',
        ],
    ];

    public array $userStaffUpdateMessages = [
        'staff_mobile' => [
            'phoneHyphenated' => '담당자 휴대폰은 010-1234-5678 형식이어야 합니다.',
        ],
        'staff_email' => [
            'valid_email' => '담당자 이메일 형식이 올바르지 않습니다.',
            'max_length'  => '담당자 이메일은 최대 254자까지 입력 가능합니다.',
        ],
    ];
}
