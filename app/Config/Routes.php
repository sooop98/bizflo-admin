<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//  회원 관련 Shield 라우트(제외할 라우트 추가)
// service('auth')->routes($routes);
// service('auth')->routes($routes, ['except' => ['login', 'register']]);

$routes->get('/', 'HomeController::index');


// ----------------------------------------------------------------------------
// Shield 패키지중 필요한 것만 정의(나머지 사용안할때)
// ----------------------------------------------------------------------------

$routes->get('login', '\App\Controllers\Auth\LoginController::loginView');

$routes->post('login', '\App\Controllers\Auth\LoginController::loginAction');

$routes->get('register', '\App\Controllers\Auth\RegisterController::registerView');

$routes->post('register', '\App\Controllers\Auth\RegisterController::registerAction');

$routes->get('logout', '\App\Controllers\Auth\LoginController::logoutAction');

// 어드민 계정 생성 (도메인/admincreate)
$routes->get('admincreate', 'Auth\AdminSetupController::createAdmin');

// ----------------------------------------------------------------------------
// 어드민 / 사용자 관리
// ----------------------------------------------------------------------------

// 승인 대기 사용자 목록
$routes->get('user/waiting_list', 'User\UserController::getWaitingList');

// 대기 사용자 승인
$routes->post('user/approve/(:num)', 'User\UserController::setUserApproval/$1');

// 대기 사용자 거절
$routes->post('user/reject/(:num)', 'User\UserController::setUserRejection/$1');

// 사용자 목록
$routes->get('user/user_list', 'User\UserController::getUserList');

// 사용자 목록 - 회원 활성, 비활성
$routes->post('user/update-active-status', 'User\UserController::setActiveStatus');

// 사용자 목록 - 회원 상태 필터(모든 상태, 활성, 비활성)
$routes->post('user/filter-by-status', 'User\UserController::getUserList');

// 사용자 목록 - 회원 상세 정보 모달
$routes->get('user/detail/(:num)', 'User\UserController::getUserDetail/$1');

// 사용자 목록 - 회원 상세 정보 수정
$routes->post('user/update', 'User\UserController::setUserDetail');
// ----------------------------------------------------------------------------

// 404 페이지 설정
$routes->set404Override(function () {
    return view('errors/error_404');  // 404 페이지가 필요할 때 이 뷰를 사용
});
