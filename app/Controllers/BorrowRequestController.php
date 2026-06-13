<?php

namespace App\Controllers;

use DateTime;

class BorrowRequestController
{
    private array $allowedDevices = ['laptop', 'projector', 'camera', 'microphone'];

    public function create(): void
    {
        $old = flash_get('old', []);
        $errors = flash_get('errors', []);

        view('borrow_requests/create', [
            'old' => $old,
            'errors' => $errors,
            'allowedDevices' => $this->allowedDevices,
        ]);
    }

    public function store(): void
    {
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'device' => $_POST['device'] ?? '',
            'borrow_date' => $_POST['borrow_date'] ?? '',
            'return_date' => $_POST['return_date'] ?? '',
            'reason' => $_POST['reason'] ?? '',
            'website' => $_POST['website'] ?? '' // honeypot field
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'device' => $data['device'],
                'borrow_date' => $data['borrow_date'],
                'return_date' => $data['return_date'],
                'reason' => $data['reason']
            ]);
            redirect('/borrow-requests/create');
        }

        $this->saveBorrowRequest($data);
        $_SESSION['last_borrow_request_submit_at'] = time();

        flash_set('success', 'Yêu cầu mượn thiết bị đã được gửi thành công!');
        redirect('/borrow-requests');
    }

    private function validate(array $data): array
    {
        $errors = [];

        if($data['website'] !== ''){
            $errors['_global'] = 'Yêu cầu bị từ chối do phát hiện hành vi giống bot.';
        }

        $lastSubmit = $_SESSION['last_borrow_request_submit_at'] ?? 0;
        if (time() - $lastSubmit < 30) { // không cho phép gửi yêu cầu mới trong vòng 30 giây kể từ lần gửi trước
            $errors['_global'] = 'Bạn đang gửi yêu cầu quá nhanh. Vui lòng đợi một chút trước khi thử lại.';
        }

        if ($data['name'] === '') {
            $errors['name'] = 'Tên không được để trống.';
        } elseif (mb_strlen($data['name']) < 2) {
            $errors['name'] = 'Tên phải có ít nhất 2 ký tự.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email không được để trống.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if ($data['phone'] === '') {
            $errors['phone'] = 'Số điện thoại không được để trống.';
        } elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại chỉ được chứa số, dấu +, dấu - và khoảng trắng, và phải có từ 9 đến 15 ký tự.';
        }

        if ($data['device'] === '') {
            $errors['device'] = 'Thiết bị không được để trống.';
        } elseif (!in_array($data['device'], $this->allowedDevices)) {
            $errors['device'] = 'Thiết bị không hợp lệ.';
        }

        if ($data['borrow_date'] === '') {
            $errors['borrow_date'] = 'Ngày mượn không được để trống.';
        } elseif (!$this->validateDate($data['borrow_date'])) {
            $errors['borrow_date'] = 'Ngày mượn không hợp lệ.';
        }

        if ($data['return_date'] === '') {
            $errors['return_date'] = 'Ngày trả không được để trống.';
        } elseif (!$this->validateDate($data['return_date'])) {
            $errors['return_date'] = 'Ngày trả không hợp lệ.';
        } elseif (strtotime($data['return_date']) < strtotime($data['borrow_date'])) {
            $errors['return_date'] = 'Ngày trả phải sau ngày mượn.';
        }

        if ($data['reason'] === '') {
            $errors['reason'] = 'Lý do mượn không được để trống.';
        } elseif (mb_strlen($data['reason']) < 10) {
            $errors['reason'] = 'Lý do mượn phải có ít nhất 10 ký tự.';
        }
        return $errors;
    }

    private function validateDate(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public function index(): void
    {
        view('borrow_requests/index',[
            'view' => 'borrow_requests/index',
            'requests' => $this->getAllBorrowRequests()
        ]);
    }

    private function storageFile(): string
    {
        return __DIR__ . '/../../storage/borrow_requests.json';
    }

    private function getAllBorrowRequests(): array
    {
        $json = file_get_contents($this->storageFile());
        return json_decode($json, true) ?: [];
    }

    private function saveBorrowRequest(array $data): void
    {
        $requests = $this->getAllBorrowRequests();
        $requests[] = [
            'id' => 'L' . str_pad((string) (count($requests) + 1), 3, '0', STR_PAD_LEFT),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'device' => $data['device'],
            'borrow_date' => $data['borrow_date'],
            'return_date' => $data['return_date'],
            'reason' => $data['reason'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        file_put_contents($this->storageFile(), json_encode($requests, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
    }
}