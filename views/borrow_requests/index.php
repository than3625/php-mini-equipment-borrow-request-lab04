<?php $requests = $requests ?? []; ?>
<h1>Danh sách yêu cầu mượn thiết bị</h1>
<p><a class="btn primary" href="/borrow-requests/create">Tạo yêu cầu mới</a></p>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th>Thiết bị</th>
            <th>Ngày mượn</th>
            <th>Ngày trả</th>
            <th>Lý do</th>
            <th>Ngày tạo</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($requests as $request): ?>
        <tr>
            <td><?= h($request['id']) ?></td>
            <td><?= h($request['name']) ?></td>
            <td><?= h($request['email']) ?></td>
            <td><?= h($request['phone']) ?></td>
            <td><?= h($request['device']) ?></td>
            <td><?= h($request['borrow_date']) ?></td>
            <td><?= h($request['return_date']) ?></td>
            <td><?= nl2br(h($request['reason'])) ?></td>
            <td><?= h($request['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>