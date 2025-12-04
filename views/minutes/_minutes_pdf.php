<h1>Meeting: <?= $meeting->title ?></h1>
<p><strong>Date:</strong> <?= $meeting->start_time ?></p>
<p><strong>Location:</strong> <?= $meeting->location ?></p>

<h3>Minutes</h3>
<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>#</th>
            <th>Content</th>
            <th>Status</th>
            <th>Created By</th>
            <th>Approved By</th>
        </tr>
    </thead>
    <tbody>
        <?php $counter = 1; ?>
        <?php foreach ($minutes as $minute): ?>
        <tr>
            <td><?= $counter++ ?></td>
            <td><?= $minute->content ?></td>
            <td><?= $minute->status ?></td>
            <td><?= $minute->createdBy ? $minute->createdBy->username : '-' ?></td>
            <td><?= $minute->approvedBy ? $minute->approvedBy->username : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
