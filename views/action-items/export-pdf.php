<h1><?= $meeting ? $meeting->title : "All Action Items" ?></h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Description</th><th>Status</th><th>Due Date</th><th>Assigned To</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($actionItems as $a): ?>
            <tr>
                <td><?= $a->id ?></td>
                <td><?= $a->description ?></td>
                <td><?= $a->status ?></td>
                <td><?= $a->due_date ?></td>
                <td><?= $a->assignedUser ? $a->assignedUser->username : 'Unassigned' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
