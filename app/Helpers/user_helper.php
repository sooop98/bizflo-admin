<?php
// app/Helpers/user_helper.php

if (!function_exists('format_business_type')) {
    /**
     * 사업자 유형 코드 → 한글 텍스트 변환
     */
    function format_business_type(?string $code): string
    {
        return match ($code) {
            'P'     => '개인사업자',
            'C'     => '법인사업자',
            default => '-',
        };
    }
}

if (! function_exists('normalize_phone')) {
    /**
     * 입력 숫자에서 자동 하이푼 붙이기 (010 규칙만 대응)
     * ex) "01012345678" -> "010-1234-5678"
     */
    function normalize_phone(?string $raw): string
    {
        $d = preg_replace('/\D+/', '', (string) $raw);
        if ($d === '') return '';

        // 010, 011, 016 등 3자리 시작 번호 대응
        if (strlen($d) === 10) {
            return substr($d, 0, 3) . '-' . substr($d, 3, 3) . '-' . substr($d, 6, 4);
        }
        if (strlen($d) === 11) {
            return substr($d, 0, 3) . '-' . substr($d, 3, 4) . '-' . substr($d, 7, 4);
        }

        // 길이가 애매하면 숫자만 반환 (검증에서 걸리게)
        return $d;
    }
}

if (! function_exists('format_phone')) {
    /**
     * 출력용 포맷터 (숫자/섞인 문자열을 보기 좋게 하이푼 형태로)
     * 내부적으로 normalize_phone 사용
     */
    function format_phone(?string $raw): string
    {
        return normalize_phone($raw);
    }
}

if (! function_exists('normalize_email')) {
    /**
     * 입력 이메일 정규화
     * - 앞뒤 공백 제거
     * - 도메인만 소문자화 (로컬파트는 보존)
     */
    function normalize_email(?string $raw): string
    {
        $s = trim((string) $raw);
        if ($s === '') return '';
        $parts = explode('@', $s, 2);
        if (count($parts) !== 2) return $s; // 형식이 아니면 그대로 반환(검증 단계에서 걸림)
        [$local, $domain] = $parts;
        return $local . '@' . strtolower($domain);
    }
}
