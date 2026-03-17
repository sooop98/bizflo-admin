<?php

namespace App\Validation;

class CustomRules
{
    public function phoneHyphenated(string $str, string &$error = null, array $data = []): bool
    {
        if ($str === '') return true; // permit_empty 허용
        $ok = (bool) preg_match('/^\d{2,3}-\d{3,4}-\d{4}$/', $str);
        if (!$ok) {
            $error = '전화번호는 XXX-XXXX-XXXX 형식이어야 합니다.';
        }
        return $ok;
    }

    public function phoneDigits(string $str, string &$error = null, array $data = []): bool
    {
        if ($str === '') return true;
        // 11자리 숫자만 허용
        $ok = (bool) preg_match('/^\d{11}$/', $str);
        if (!$ok) {
            $error = '전화번호는 숫자만 11자리여야 합니다.';
        }
        return $ok;
    }
}
